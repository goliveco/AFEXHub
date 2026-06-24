# AFEX Hub — WordPress theme

Custom theme implementing the **AFEX Lead SAT** landing design as the site's
front page, with a shared nav and footer.

## Files

| File | Purpose |
|------|---------|
| `style.css` | Theme header + all styles |
| `functions.php` | Setup, asset enqueue, nav menus, front-page title |
| `header.php` | `<head>` (SEO meta + JSON-LD on the front page) + shared nav |
| `footer.php` | Shared footer + closing tags |
| `front-page.php` | The landing design (hero, marquee, services, stories, news, CTA) |
| `index.php` | Blog/archive fallback (card grid) |
| `page.php` / `single.php` | Page & post templates |
| `js/afex.js` | Video modal, mobile nav toggle, marquee hover-pause |

## Install

1. **Zip the theme folder.** Compress the `afexhub/` directory (the folder that
   contains `style.css`) into `afexhub.zip`. The zip must contain
   `afexhub/style.css`, not `style.css` at the root.
2. In WordPress: **Appearance → Themes → Add New → Upload Theme**, choose
   `afexhub.zip`, install, and **Activate**.
3. **Make the design the home page:** create a Page (e.g. "Home"), then
   **Settings → Reading → Your homepage displays → A static page → Homepage = Home**.
   `front-page.php` then renders the landing design automatically.
4. **Nav menu (optional):** **Appearance → Menus**, create a menu, assign it to
   the **Primary Menu** location. Without one, the theme falls back to default
   links (Students / Parents / About / Apply / Contact).
5. **Logo / Site Icon:** the nav, footer, and OpenGraph image point at
   `https://afexhub.co.ke/uploads/logo.jpg`. Keep that file in place, or set
   **Appearance → Customize → Site Identity** and adjust as needed.

## Notes

- **SEO meta** (description, canonical, OpenGraph, Twitter, JSON-LD) is printed
  on the front page from `header.php`. If you use Yoast / Rank Math, remove that
  block in `header.php` to avoid duplicate tags.
- **Consultation CTA** points to `/consultation/`. Filter it without editing
  templates:
  ```php
  add_filter( 'afexhub_consultation_url', fn() => 'https://calendly.com/your-link' );
  ```
- **News section** shows your 3 most recent posts when any exist; otherwise it
  shows the designed placeholder articles.
- **University marquee** renders names as wordmarks. Add logo art under a
  `logos/` folder and swap the loop in `front-page.php` to use `<slug>.webp`.
- Photographic imagery loads from `afexhub.co.ke`. Move copies into the Media
  Library and update the URLs to fully self-host.
- Canonical domain is **afexhub.co.ke** (note: distinct from afex.co.ke).
