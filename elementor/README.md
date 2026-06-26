# Elementor templates (converted from the static HTML)

Native-widget Elementor templates generated from the static `*.html` landing pages.
"Native" means the content is built from real Elementor widgets (Heading, Text Editor,
Button, Icon List) inside the classic Section → Column → Widget model — **not** Custom HTML
blocks — so everything is editable from the Elementor panel after import.

## Files

| File | Source page | Status |
| --- | --- | --- |
| `afex-home.json` | `index.html` | Proof-of-concept (first page) |

## How to import

1. WordPress admin → **Templates → Saved Templates** (Elementor).
2. Click **Import Templates** and upload `afex-home.json`.
3. Edit the page where you want it → in Elementor, open the **folder icon** (Add Template)
   → **My Templates** → **Insert** "AFEX Hub — Home".
4. Set the page layout to **Elementor Canvas** (no theme header/footer) or **Full Width**,
   matching the original full-bleed design (`page_settings` already requests Canvas).

## Known limitations (the ~10% to refine after import)

These are inherent to converting a hand-tuned HTML/CSS page into native Elementor widgets:

- **Logo marquee** is rendered as a static centered row. The infinite horizontal scroll
  used custom CSS keyframes; re-add it with an Elementor "Marquee"/loop widget or a small
  Custom CSS snippet if you want the motion back.
- **Video modal** ("Watch our Story") is not reproduced — Elementor's native Video widget
  with a lightbox is the equivalent; wire it to `https://www.youtube.com/watch?v=uLk1oB5Q06w`.
- **Nav + footer** are emitted inline for fidelity, but on a real WP site they belong in
  global **Header** and **Footer** templates (Elementor Theme Builder / Pro) so they're
  shared across every page instead of duplicated per page.
- **Background images** point at the live `afexhub.co.ke` URLs. For best performance import
  them into the Media Library and reselect, so Elementor can attach image IDs / srcset.
- Fine spacing, responsive breakpoints, and the lime check-circle styling may need small
  tweaks in the editor — the structure and content are all in place.

## Regenerating

Templates are produced by a small Node generator (no dependencies) so IDs stay unique and
the mapping is reusable for the other pages:

```bash
node elementor/generators/afex-home.js elementor/afex-home.json
```
