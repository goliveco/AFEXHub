# AFEX Hub — Website

Static marketing site for **AFEX Hub**, Kenya's university admissions & SAT
strategy firm.

## Home page

`index.html` implements the **AFEX Lead SAT** design (home / lead page),
imported from the Claude Design project and rendered as standalone static
HTML for SEO (OpenGraph + JSON-LD in `<head>`).

Sections, top to bottom:

1. **Shared nav** — brand, primary links, "Book a Consultation" CTA, mobile menu.
2. **Hero** — cinematic photo background, headline, dual CTA (book + watch story), proven-results stats.
3. **University marquee** — auto-scrolling row of destination universities (pauses on hover).
4. **Outcomes band** — headline stats ($32M+, 300+, 95%, 300+).
5. **Three services** — SAT Performance, Admissions Strategy, Consultation (alternating media/text rows).
6. **How it works** — 4-step process.
7. **Student stories** — 3 outcome testimonials.
8. **News & articles** — 3 latest posts.
9. **Final CTA** + **shared footer**.

Interactivity (video modal, mobile nav toggle, marquee pause) is vanilla JS —
no build step or framework. Open `index.html` directly in a browser.

## Design source

`AFEX Lead SAT.dc.html` is the original Claude Design component (`.dc.html`
format with `<x-dc>` / `sc-for` / `sc-if` template bindings and a `DCLogic`
class). It is kept for reference; `index.html` is the resolved, deployable output.

## Assets

- `uploads/` — site logo (`logo.jpg`).
- `logos/` — university logo art (`<slug>.webp`). Until those files are added,
  the marquee renders university names as styled wordmarks.

Photographic imagery currently loads from `afexhub.co.ke`; swap to local copies
under `uploads/` before going fully self-hosted.

## Elementor templates

`elementor/` contains native-widget Elementor page templates converted from the
static HTML, plus import instructions — see `elementor/README.md`.

## Claude Code on the web — required network allowlist

Claude Code cloud sessions run behind a security proxy that only permits hosts on
the environment's **egress allowlist**. To let a session reach the live site or
WordPress (fetch pages, run the WordPress MCP server, etc.), the environment must
allow these domains. Without them, requests fail with `403 / Host not in allowlist`.

Add via the web UI: **environment (cloud icon) → settings → Network access →
Custom → Allowed domains**, then check *"Also include default list of common
package managers"* so `npx`/`npm` still work:

```
golive.co.ke
afexhub.co.ke
*.afexhub.co.ke
```

Changing allowed hosts rebuilds the environment, so start a fresh session for it
to take effect. (This is an environment setting — it cannot be changed from
inside a running session.)
