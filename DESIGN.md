# DESIGN.md — Simple Design System

A clean, white-themed UI with **yellow** as the accent and **black** for text and strong contrast. Minimal, flat, and easy to implement with plain CSS or Tailwind.

## 1. Principles
- **White first**: white backgrounds, generous spacing.
- **Yellow = action**: primary buttons, highlights, focus rings.
- **Black = content**: text, headings, navbar, secondary buttons.
- **Simple**: one font, few shadows, small radius, no gradients.

## 2. Colour Palette

| Token | Hex | Usage |
|---|---|---|
| `--color-bg` | `#FFFFFF` | Page background, cards |
| `--color-surface` | `#F7F7F5` | Subtle sections, input background, page body (optional) |
| `--color-border` | `#E5E5E0` | Borders, dividers |
| `--color-text` | `#111111` | Primary text, headings |
| `--color-text-muted` | `#6B6B66` | Helper text, labels, placeholders |
| `--color-primary` | `#FACC15` | Primary buttons, accents, focus ring |
| `--color-primary-hover` | `#EAB308` | Primary hover/active |
| `--color-black` | `#000000` | Navbar, secondary buttons |
| `--color-error` | `#DC2626` | Validation errors |
| `--color-success` | `#16A34A` | Success messages |

**Contrast rule**: text on yellow must always be black (`#111111`). Never use white text on yellow.

## 3. Typography
- **Font**: `Inter`, fallback `system-ui, -apple-system, "Segoe UI", sans-serif`
- **Sizes**: Heading 1 `2rem`/700 · Heading 2 `1.5rem`/600 · Body `1rem`/400 · Small `0.875rem`
- **Line height**: 1.5 for body, 1.25 for headings

## 4. Spacing & Shape
- Spacing scale: `4, 8, 12, 16, 24, 32, 48` px
- Border radius: `8px` (inputs, buttons), `12px` (cards)
- Border: `1px solid var(--color-border)`
- Shadow (cards only): `0 1px 3px rgba(0,0,0,0.08)`

## 5. Layout
- Max content width: `1100px`, centred
- Auth card width: `420px`, centred vertically and horizontally on a `--color-surface` page
- Profile card width: `560px`
- Mobile first; single column, comfortable at 360px and up

## 6. Components

### Navbar
- Black background, white text, yellow brand mark/logo text
- Left: app name. Right: links (Guest: Login, Register · Auth: Profile, Logout)
- Link hover: yellow text

### Buttons
| Type | Background | Text | Hover |
|---|---|---|---|
| Primary | `#FACC15` | `#111111` | `#EAB308` |
| Secondary | `#000000` | `#FFFFFF` | `#222222` |
| Link | transparent | `#111111`, underlined | yellow underline |
- Height 44px, padding `0 20px`, font-weight 600, full-width inside auth cards
- Disabled: 50% opacity. Loading state uses Livewire `wire:loading` to show "Please wait…"

### Form fields
- Label above the input, `0.875rem`, weight 500
- Input: white background, 1px border, radius 8px, height 44px, padding `0 12px`
- Focus: border `#FACC15` + `0 0 0 3px rgba(250,204,21,0.35)` ring
- Error: border `#DC2626`, message in red `0.875rem` below the field

### Card
- White background, 1px border, radius 12px, padding 32px, subtle shadow
- Title at top, optional muted subtitle

### Alerts
- Error: light red background `#FEF2F2`, red text, left red border
- Success: light green background `#F0FDF4`, green text, left green border

### Profile view
- Avatar circle with the user's initial: yellow background, black bold letter, 72px
- Name (H2), email (muted), then a definition list: Name, Email, Joined date
- Logout button (secondary) at the bottom

## 6. Page Sketches

```
Login / Register              Profile
+------------------------+    +------------------------+
| NAVBAR (black)         |    | NAVBAR (black)         |
+------------------------+    +------------------------+
|   +----------------+   |    |   +----------------+   |
|   | Welcome back   |   |    |   |   (A)  avatar  |   |
|   | [ Email      ] |   |    |   |   Name         |   |
|   | [ Password   ] |   |    |   |   email        |   |
|   | [ Log in  ]    |   |    |   |   Joined: ...  |   |
|   | No account?    |   |    |   |   [ Logout ]   |   |
|   +----------------+   |    |   +----------------+   |
+------------------------+    +------------------------+
```

## 7. Implementation Notes
- Define the colours as CSS variables in `resources/css/app.css` (or as the Tailwind theme extension).
- Build reusable Blade components: `<x-button>`, `<x-input>`, `<x-card>`, `<x-alert>`.
- Keep all styling in one place so the theme can be changed by editing the tokens only.
