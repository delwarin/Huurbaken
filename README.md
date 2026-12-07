# Huurbaken — Elementor WordPress Theme (v3.19.0)

Bespoke Elementor WordPress theme for **Huurbaken** (Build the complete website for Huurbaken — a fictional German company that buys rented homes and buildings directly from their owners.
Primary website goal: Property owners leave their details so Huurbaken can contact them).

## Required Free Plugins (WordPress.org)

1. **Elementor** (`elementor`) — Free page builder
2. **MetForm – Elementor Contact Form Builder** (`metform`) — Powers all forms across the site
3. **Elementor Header & Footer Builder (UAE Lite)** (`header-footer-elementor`) — Powers separate, visually editable Elementor Header & Footer templates

All three plugins are enforced via WordPress's `Requires Plugins` header and one-click install/activate buttons under **Appearance → Huurbaken Setup**.

## Included Features

- **Separate Elementor Header & Footer Templates (`elementor-hf`)**:
  - Automatically created by the one-click importer (`Huurbaken Global Header` & `Huurbaken Global Footer`) and assigned site-wide (`Entire Website`).
  - Supports custom inline SVG/PNG logos and editable Footer Social Media Icons inside **Appearance → Elementor Header & Footer Builder**.
- **Landing Page Sections (Elementor Widgets)**:
  - Warm Stone Split Hero (`hb_hero`) with German Altbau photo, luxury CTA buttons, and dark quote overlay card
  - Direct Sale vs. Broker Comparison Table (`hb_comparison`)
  - What We Buy (`hb_what_we_buy`) with architectural photo + 2×2 white cards (pre-selects MetForm property type)
  - Deep Forest How It Works 4-Step Strip (`hb_process_steps`) with decorative gold rings
  - **"Our latest properties."** (`hb_properties_grid`) — bento image gallery with a fullscreen **slider lightbox** (one image at a time, side prev/next arrows, swipe, ESC)
  - Confidential Assessment (`hb_form_section`) powered by **MetForm**
  - Common Questions FAQ Accordion (`hb_faq`)
  - Premium footer (`hb_site_footer`) with stacked layout on tablet/mobile
- **Zero-Reload EN ↔ NL Bilingual Switcher** (see below).

## Quick Setup

1. Zip the `huurbaken` folder and upload via **Appearance → Themes → Add New → Upload Theme**, then **Activate**.
2. Go to **Appearance → Huurbaken Setup**:
   - **Step 1:** Click Install / Activate for **Elementor**, **MetForm**, and **Elementor Header & Footer Builder**.
   - **Step 2:** Click **Import Huurbaken Starter Site**.
3. Edit the Home page with **Edit with Elementor**, Header & Footer under **Elementor Header & Footer Builder**, and Forms under **MetForm → Forms**.
4. **If the site previously used Customizer → Additional CSS for the Huurbaken design, empty it** after uploading this theme. Those rules now live in `assets/css/huurbaken-overrides.css`, so keeping both loads the same CSS twice.

## File Structure

| File | Purpose |
|---|---|
| `style.css` | Theme header and `:root` design tokens (colors, fonts, radius, container width). |
| `assets/css/huurbaken.css` | Base component styles (layout, sections, gallery, lightbox slider, form). |
| `assets/css/huurbaken-overrides.css` | Premium design layer loaded **after** `huurbaken.css`: global colors and buttons, header, nav, language switcher, type system, gallery, form, FAQ, footer, motion. Marker comments (`/* HB-… */ … /* /HB-… */`) separate each feature block. |
| `assets/js/huurbaken.js` | Menu drawer, accordions, gallery slider lightbox, and the EN ↔ NL translator (`NL_DICT`, `NL_PLACEHOLDERS`). |
| `functions.php` | Enqueues fonts, `style.css`, `huurbaken.css`, `huurbaken-overrides.css`, and the script. `HUURBAKEN_VERSION` is the cache-busting version. |
| `header.php` | Header template: brand, nav, language switcher, CTA, mobile drawer (with `.hb-mobile-lang-row`). |

Always bump `HUURBAKEN_VERSION` (and the `Version:` line in `style.css`) when you change CSS or JS, so browsers fetch the new files.

## Design System (single source)

- **Fonts:** headings — Cormorant Garamond (weight 500); body, buttons, menu, labels — Inter; logo wordmark — DM Serif Display.
- **Colors:** forest `#132B23`, gold `#A68A5B` / `#C7AD7F` / bright `#E7D1A7`, readable gold text `#6F5A30`, muted text `#4A5651`. Defined as CSS variables in `style.css` and the first block of `huurbaken-overrides.css`; reuse the variables instead of hard-coding colors.
- **Buttons:** one capsule system (`.hb-btn`, `.hb-btn-primary`, `.hb-btn-white`). Primary buttons are 52px high (header button 44px) with a gold arrow capsule.
- **Header:** full-width sticky bar with fixed height (no shrink on scroll), soft shadow appearing on scroll (CSS scroll-timeline), menu without numbering, gold underline on hover/focus.
- **Language switcher:** segmented `EN | NL` pill with a sliding forest thumb. It sits in the header before the CTA on desktop, and inside the mobile drawer above the CTA on tablet/mobile.
- **Motion:** pulse ring on primary buttons, floating hero quote card, drifting hero/process rings. All of it is disabled under `prefers-reduced-motion`.

## Bilingual EN ↔ NL Switcher

- Instant client-side switching with `?lang=nl` URL and `localStorage` (`hb_lang`) persistence; sets `<html lang="nl-NL">`.
- Translations live in `NL_DICT` in `assets/js/huurbaken.js`, keyed by the **exact English text** (whitespace-normalized). Input placeholders use `NL_PLACEHOLDERS`. To translate new copy, add the English text as the key. If a string is still English in NL mode, its key does not match the text on the page (typos and trailing spaces count). The dictionary also covers the Privacy Policy page (`// Privacy policy page` block) and form success/validation messages. When you edit a translated sentence in Elementor, update its key to match, or the sentence falls back to English in NL mode.
- MetForm content is translated after React renders via a `MutationObserver`.
- Dutch-specific CSS is scoped to `html[lang^="nl"]` in `huurbaken-overrides.css`: compact menu font on narrow desktops, an arrow-only header CTA up to 1330px (Dutch labels are longer), and a 2×2 property-type grid in the form.

## Responsive Behavior

Checked for horizontal overflow at 320, 360, 390, 430, 600, 768, 820, 1024, 1025, 1100, 1240, 1241, 1366, 1500 and 1920px, in English and Dutch (Dutch tested by clicking the NL button, because the header changes width after the text switches). Breakpoints that matter:

- **≤ 1024px:** hamburger drawer, language switcher inside the drawer, stacked footer.
- **1025–1240px:** compact desktop menu.
- **≥ 1241px:** full menu (15.5px EN, 14px NL).
- **≥ 1500px:** wider reading measure for hero and section text.

## Maintenance Notes

- Keep one definition per feature. Do not re-declare a rule in a later block; edit the existing block instead. The v3.19.0 cleanup removed the superseded scroll-shrink animations, the menu numbering counters, a duplicate `hbPulse` keyframe, and an old language-button rule.
- Theme rules in `huurbaken.css` use `!important` in places (MetForm pills, buttons). A new override on those elements needs the same selector specificity plus `!important`.
- Check CSS brace balance after editing `huurbaken-overrides.css`. A single stray `}` makes the browser skip the next rule (v3.19.0 fixed one that disabled the secondary `.hb-btn-white` button styles).
