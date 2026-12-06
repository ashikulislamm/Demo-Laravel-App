# Deployment — Woodpecker CI → VPS (1Panel)

How this app gets from GitHub to the live server.

```
git push (master) ──► GitHub ──webhook──► Woodpecker (on the VPS)
                                            1. assets             npm ci + vite build
                                            2. test               composer install + php artisan test + pint
                                            3. vendor-production  composer install --no-dev   (master only)
                                            4. deploy             rsync → 1Panel site folder   (master only)
                                                                  migrate + optimize inside the PHP container
                                                                  smoke test /up and /login
```

- **Pull requests** run steps 1–2 only (tests, no deploy).
- A failing test **stops the pipeline**; nothing is deployed.
- Files: [`.woodpecker.yml`](.woodpecker.yml), [`deploy/woodpecker/`](deploy/woodpecker/).

Placeholders used below — replace them with your own values:

| Placeholder | Meaning |
|---|---|
| `app.example.com` | Domain for the Laravel app |
| `ci.example.com` | Domain for the Woodpecker web UI |
| `SERVER_IP` | Public IP of the VPS |
| `php83` | Name of the 1Panel PHP runtime container (find it in Step 1.4) |

---

## Step 0 — Before you start

- [ ] VPS with **1Panel** installed (Docker comes with it)
- [ ] DNS **A records** for `app.example.com` and `ci.example.com` → `SERVER_IP`
- [ ] SSH access to the VPS as root (for the one-time setup)
- [ ] The code is on GitHub (`ashikulislamm/Demo-Laravel-App`, branch `master`)

---

## Step 1 — Prepare the app in 1Panel

### 1.1 PHP runtime
1Panel → **Websites → Runtime → PHP → Create**
- Version: **PHP 8.3**
- Extensions: use the extension template you made (at minimum `pdo_mysql, zip, opcache, bcmath, intl`)
- Wait until the status is **Running**.

### 1.2 Database
1Panel → **Databases → MySQL → Create database**
- Name: `demo_app` · Charset: `utf8mb4`
- User: `demo_app` · a strong password (save it — needed for `.env`)
- Note the **connection address** shown for the database (usually the MySQL container name, e.g. `1Panel-mysql-xxxx`, port `3306`). That is the `DB_HOST` the PHP container uses.

### 1.3 Website
1Panel → **Websites → Create website → Runtime**
- Domain: `app.example.com`
- Runtime: the PHP 8.3 runtime from 1.1
- After creating, open the site's **Settings**:
  - **Site directory → Running directory:** `/public`
  - **Rewrite:** choose the **laravel5** preset (or paste `location / { try_files $uri $uri/ /index.php?$query_string; }`)
  - **HTTPS:** apply a Let's Encrypt certificate and enable *force HTTPS*

### 1.4 Write down three values
On the server (SSH as root):

```bash
# a) Host path of the site folder (also shown in 1Panel → site Settings → Site directory)
ls -d /opt/1panel/www/sites/app.example.com/index 2>/dev/null \
  || ls -d /opt/1panel/apps/openresty/openresty/www/sites/app.example.com/index
#    → DEPLOY_PATH

# b) Name of the PHP runtime container
docker ps --format '{{.Names}}' | grep -i php
#    → PHP_CONTAINER   (e.g. php83)

# c) The same folder as seen INSIDE that container
docker exec php83 ls -d /www/sites/app.example.com/index
#    → APP_PATH        (normally /www/sites/app.example.com/index)
```

### 1.5 Production `.env` (one time, lives only on the server)
Generate an app key on your PC: `php artisan key:generate --show` (copy the `base64:…` value).

On the server, create `DEPLOY_PATH/.env`:

```dotenv
APP_NAME="Demo App"
APP_ENV=production
APP_KEY=base64:PASTE_THE_GENERATED_KEY
APP_DEBUG=false
APP_URL=https://app.example.com
APP_DISPLAY_TIMEZONE=Asia/Dhaka

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=1Panel-mysql-xxxx
DB_PORT=3306
DB_DATABASE=demo_app
DB_USERNAME=demo_app
DB_PASSWORD=THE_DB_PASSWORD

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_SECURE_COOKIE=true

CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local
```

Make it readable only by PHP:

```bash
docker exec php83 sh -c 'chown www-data:www-data /www/sites/app.example.com/index/.env && chmod 640 /www/sites/app.example.com/index/.env'
```

> Never commit this file. `.env` is already in `.gitignore`, and the pipeline never overwrites it.

---

## Step 2 — Deploy user and SSH key

The pipeline logs in over SSH to copy files and run `docker exec`.

### 2.1 Create the user (on the server, as root)
```bash
adduser --disabled-password --gecos "" deploy
usermod -aG docker deploy                       # needed for `docker exec`
chown -R deploy:deploy /opt/1panel/www/sites/app.example.com/index   # use your DEPLOY_PATH
```
**AlmaLinux / Rocky / RHEL** (no Debian-style `adduser` flags; log in as a sudo user):
```bash
sudo useradd -m -s /bin/bash deploy
sudo usermod -aG docker deploy
sudo chown -R deploy:deploy /opt/1panel/www/sites/app.example.com/index   # use your DEPLOY_PATH
```
If SSH later says `Permission denied (publickey)` although the key is correct, fix the SELinux labels: `sudo restorecon -Rv /home/deploy/.ssh`.

> Membership of the `docker` group is effectively root access. Keep this key only in Woodpecker secrets.

### 2.2 Create a key pair (on your PC)
```bash
ssh-keygen -t ed25519 -C "woodpecker-deploy" -f woodpecker_deploy -N ""
```
- `woodpecker_deploy` (private) → Woodpecker secret `ssh_key` (Step 4.3)
- `woodpecker_deploy.pub` (public) → the server:

```bash
# on the server, as root
mkdir -p /home/deploy/.ssh
cat >> /home/deploy/.ssh/authorized_keys   # paste the .pub line, then Ctrl+D
chown -R deploy:deploy /home/deploy/.ssh && chmod 700 /home/deploy/.ssh && chmod 600 /home/deploy/.ssh/authorized_keys
```

### 2.3 Server fingerprint (on your PC)
```bash
ssh-keyscan -p 22 SERVER_IP
```
Copy the whole output → Woodpecker secret `ssh_known_hosts`. This stops the pipeline talking to an impostor server.

### 2.4 Test it
```bash
ssh -i woodpecker_deploy deploy@SERVER_IP "docker ps --format '{{.Names}}'"
```
You should see the PHP container in the list. Then delete the private key from your PC once it is stored in Woodpecker.

---

## Step 3 — Install Woodpecker on the VPS

### 3.1 GitHub OAuth app
GitHub → **Settings → Developer settings → OAuth Apps → New OAuth App**
- Application name: `Woodpecker CI`
- Homepage URL: `https://ci.example.com`
- Authorization callback URL: `https://ci.example.com/authorize`

Create it, then **Generate a new client secret**. Keep the Client ID and Secret.

### 3.2 Start Woodpecker (on the server, as root)
```bash
mkdir -p /opt/woodpecker && cd /opt/woodpecker
# copy deploy/woodpecker/docker-compose.yml and deploy/woodpecker/woodpecker.env.example here
cp woodpecker.env.example woodpecker.env
openssl rand -hex 32          # → WOODPECKER_AGENT_SECRET
nano woodpecker.env           # fill in host, admin (your GitHub username), client id/secret, agent secret
chmod 600 woodpecker.env
docker compose --env-file woodpecker.env up -d
docker compose --env-file woodpecker.env ps     # both containers should be "running"
```
The UI listens on `127.0.0.1:8010` only — not exposed to the internet directly.

### 3.3 Put it behind HTTPS in 1Panel
1Panel → **Websites → Create website → Reverse proxy**
- Domain: `ci.example.com`
- Proxy address: `http://127.0.0.1:8010`
- Enable **HTTPS** (Let's Encrypt).

Open `https://ci.example.com` → **Login** with GitHub → authorise.

---

## Step 4 — Connect the repository

### 4.1 Enable the repo
Woodpecker → **Add repository** → enable **Demo-Laravel-App**. Woodpecker adds the webhook to GitHub automatically.

### 4.2 Pipeline file
`.woodpecker.yml` is already in the repo root — nothing to change.

### 4.3 Secrets
Woodpecker → repo → **Settings → Secrets → Add secret** (one per row, lower-case names exactly as below):

| Secret | Value |
|---|---|
| `ssh_host` | `SERVER_IP` (same address used in `ssh-keyscan`) |
| `ssh_port` | `22` (or your custom SSH port) |
| `ssh_user` | `deploy` |
| `ssh_key` | contents of `woodpecker_deploy` (the **private** key, including the BEGIN/END lines) |
| `ssh_known_hosts` | output of `ssh-keyscan` from Step 2.3 |
| `deploy_path` | DEPLOY_PATH from Step 1.4 (host path) |
| `app_path` | APP_PATH from Step 1.4 (path inside the container) |
| `php_container` | PHP_CONTAINER from Step 1.4 |
| `app_url` | `https://app.example.com` |

Tick events **push** and **manual** only (secrets are not needed for pull requests).

---

## Step 5 — First deployment

1. Commit and push the CI files:
   ```bash
   git add .woodpecker.yml deploy/ DEPLOYMENT.md .gitignore
   git commit -m "Add Woodpecker CI pipeline and deployment guide"
   git push origin master
   ```
2. Watch it in Woodpecker. Expect: `assets` ✔ → `test` ✔ → `vendor-production` ✔ → `deploy` ✔, ending with
   `GET /up → 200` and `GET /login → 200`.
3. Open `https://app.example.com` → you should land on **Login**. Register an account and check the profile page.

From now on: **push to master = test + deploy**. Nothing else to do.

---

## Troubleshooting

| Symptom | Fix |
|---|---|
| `test` fails | Same tests as `php artisan test` locally — run them, fix, push again. Nothing was deployed. |
| `Permission denied (publickey)` | Public key not in `/home/deploy/.ssh/authorized_keys`, or wrong `ssh_user` / `ssh_key`. Test with Step 2.4. |
| `Host key verification failed` | `ssh_known_hosts` missing or made for a different address than `ssh_host`. Re-run Step 2.3 with the exact same host. |
| `rsync: … Permission denied` | `deploy` can't write to the site folder → re-run the `chown -R deploy:deploy DEPLOY_PATH` from Step 2.1. |
| `permission denied … docker.sock` | `deploy` not in the `docker` group → `usermod -aG docker deploy`. |
| `No such container` | Wrong `php_container` — check `docker ps`. |
| `SQLSTATE[HY000] [2002]` during migrate | Wrong `DB_HOST` in the server `.env` — use the connection address from 1Panel → Databases. |
| 500 error, log says `storage … Permission denied` | PHP-FPM may not run as `www-data` in your runtime. Check: `docker exec php83 grep -E '^(user|group)' /usr/local/etc/php-fpm.d/www.conf` and change `www-data` in the deploy step of `.woodpecker.yml` to that user. |
| `open_basedir restriction in effect` | 1Panel → site Settings → turn off **Anti cross-site attack** (Laravel needs the folder above `/public`). |
| New code not visible after a green deploy | OPcache isn't re-checking files. Restart the runtime: `docker restart php83` (or add that line at the end of the deploy step). |
| Login page loads without styling | `assets` step didn't run or `public/build` was excluded — check the pipeline log for `vite build`. |
| Webhook not firing | GitHub → repo → Settings → Webhooks → check recent deliveries; `ci.example.com` must be reachable over HTTPS. |

Server logs: `DEPLOY_PATH/storage/logs/laravel.log`.

---

## Rolling back

The quickest safe rollback is a revert commit — the pipeline tests and deploys it like any other change:

```bash
git revert <bad-commit-sha>
git push origin master
```

If the bad commit included a migration, roll it back first on the server:

```bash
docker exec -u www-data -w /www/sites/app.example.com/index php83 php artisan migrate:rollback --step=1
```

Back up the database before risky releases: 1Panel → Databases → **Backup**.
