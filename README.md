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
