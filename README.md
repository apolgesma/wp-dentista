# Dentista: WordPress theme + static Netlify preview

A website concept for a calm, modern US dental practice. The design direction is **"Unhurried"**: hospitality rather than clinic. The homepage opens with a pinned, scroll-driven story of a first visit, minute by minute, followed by eight chapters that continue its numbering.

| Folder | What it is |
| --- | --- |
| `theme/dentista/` | The custom WordPress theme (PHP, HTML, CSS, JavaScript with GSAP) |
| `static-preview/` | Static HTML rendered **from the theme's own templates**, so it cannot drift from the theme |
| `scripts/` | Static renderer, build, local server, browser tests, screenshots, WordPress check |
| `screenshots/` | Overview, per-chapter and per-story-state screenshots |
| `netlify.toml` | Netlify build and headers config |

> **Demo disclaimer.** "Dentista", Dr. Leah Navarro, the reviews, prices, statistics, case illustrations, address and phone number are **fictional samples**. Nothing here is a real practice, real patient feedback, or a clinical or financial claim. Replace them before using this for a real business.

## The homepage

| # | Chapter | What it does |
| --- | --- | --- |
| 01 | **Your first visit, minute by minute** (`#visit`) | Opens as an editorial cover: the headline, one line of text and a booking sentence on the left ("I'd like *a checkup and clean*, *whenever suits*." with a **Find a time** button that carries both answers into the request form; "help, something hurts" swaps the button for a call). On the right, the tea cup of the arrival scene shows through an arched window cut into the bone cover. Scrolling opens the arch out to the full screen and pulls back into an illustrated treatment room, which stays pinned through five moments: Arrive (00:00), Comfort (05:00), Scan (15:00), Clean (25:00) and Plan (50:00). Text, clock and illustration change together; scrolling snaps to the nearest moment, and a rail lets you jump between them (on mobile the current step names itself, e.g. "03 Scan"). On phones the arch sits above the words. |
| 02 | **The care menu** (`#care`) | Services as a ruled list with type, duration and typical price. Rows open for details; "Ask about this" pre-selects the service in the request form. |
| 03 | **A note from the founder** | An illustrated portrait of the founder, a short letter with a signature that draws itself, and the practice's numbers in the margin. The numbers are always the real figures; they rise into place once and never count up from 0. |
| – | **The practice, room by room** (`#place`) | An unnumbered interlude: three illustrated rooms (the lounge, a treatment room, the scan) drawn in the same style as the story, labelled as illustrations of the concept practice. |
| 04 | **Six promises** | The loudest section: six written commitments printed on the "back of a treatment plan" card, lying on a dark band. |
| 05 | **Case notes** | Before/after line drawings of front teeth (whitening, veneers, aligners) that you drag to compare. A shade-guide strip underneath marks the before and after shades. On phones the tabs become one swipeable row. Clearly labelled as illustrations. |
| 06 | **In their words** | One large review at a time, with previous/next controls. No auto-play. |
| 07 | **What it costs** (`#prices`) | Price list, a cost estimator styled like a written treatment plan, and the Smile Plan membership. |
| 08 | **Questions** (`#faq`) | A quiet single centred column; questions open one at a time. |
| 09 | **Reserve** (`#contact`) | Contact details, an illustrated map (cropped square around the pin on phones), and a short request form: name, phone and email first, then reason and preferred time. Comfort preferences and a note fold away under "Add comfort preferences". |

Also on every page: a fixed header with the booking button, a full-screen mobile menu, and a reserve bar that appears after the opening. It stays out of the way during the story, at the form and over the footer, which closes with "Come and have tea first." and its own reserve link.

**Typography and colour.** Typefaces: Newsreader (serif) and Hanken Grotesk (sans), self-hosted. Colours: bone, travertine and graphite, with clay used **only** for booking actions.

**Motion.** Built with GSAP ScrollTrigger and SplitText:
- The pinned story is scrubbed to the scroll position.
- Chapter headings rise line by line, once each.

With *reduced motion* turned on in the visitor's system settings:
- The story becomes a normal page of five illustrated moments.
- No reveals or sweeps play, and every figure is shown at once.

Without JavaScript, all content is still readable.

## Project structure

```
dentista-project/
├── theme/dentista/
│   ├── style.css                theme header
│   ├── functions.php            setup, supports, menus, enqueue (from inc/assets.php)
│   ├── header.php footer.php    site chrome
│   ├── front-page.php           homepage: template-parts/home/{visit,care,practice,place,promises,cases,voices,prices,faq,contact}.php
│   ├── index.php page.php single.php archive.php search.php 404.php searchform.php comments.php
│   ├── inc/
│   │   ├── assets.php           single list of CSS/JS, shared by WordPress and the static renderer
│   │   ├── defaults.php         all demo content (story steps, services, prices, FAQs…)
│   │   ├── customizer.php       Practice details panel
│   │   ├── post-types.php       Services and Testimonials
│   │   ├── forms.php            request form handler (email)
│   │   └── template-tags.php icons.php
│   ├── template-parts/          home/*.php, content*.php, sticky-cta.php
│   └── assets/
│       ├── css/                 base.css (every page) · visit.css + home.css (front page only)
│       ├── js/                  main.js (every page) · visit.js + home.js (front page only)
│       ├── vendor/gsap/         gsap, ScrollTrigger, SplitText (committed)
│       ├── fonts/               Newsreader + Hanken Grotesk woff2 and their licences
│       └── img/favicon.svg
├── static-preview/              index.html, 404.html, robots.txt (generated)
├── scripts/                     render-static.php build.mjs serve.mjs vendor.mjs
│                                qa-story.mjs qa.mjs screenshots.mjs wpcheck.php
└── netlify.toml  package.json  README.md  PLAN.md
```

All illustrations are inline SVG written for this project, so there are no image files to manage. Fonts and GSAP are committed, so neither WordPress nor Netlify needs `npm install`.

## Installing the theme (WordPress)

Requirements: WordPress 6.0+, PHP 7.4+.

1. Run `npm run package`, then upload `downloads/dentista-2.0.1.zip` under **Appearance → Themes → Add New Theme → Upload Theme**. Alternatively, copy `theme/dentista/` to `wp-content/themes/dentista/`.
2. Activate **Dentista** under **Appearance → Themes**.
3. Visit the home page. `front-page.php` shows the full homepage with the bundled demo content, whatever **Settings → Reading** says.
4. **Appearance → Customize → Practice details**: phone, email, street address, city/state/ZIP, the three hours lines, the booking button label, the opening headline (use `<em>` for the italic word) and text, and the email address that receives requests.
5. **Appearance → Customize → Site Identity**: the site title is used as the wordmark, or upload a logo.
6. **Appearance → Menus**: assign menus to *Primary menu* and, optionally, *Footer menu*. Until you do, built-in anchor links are shown. For custom links, use `/#visit`, `/#care`, `/#prices`, `/#faq` and `/#contact`.
7. Optional: add **Services** and **Testimonials** in the admin sidebar. When at least one exists, it replaces the demo entries.
   - **Services:** the title is the row name and the excerpt is the short description. Each line of the content becomes a bullet. The custom fields `dentista_type`, `dentista_duration` and `dentista_from` fill the row's columns.
   - **Testimonials:** the content is the quote, the title is the name and the excerpt is the detail line.

**Editable in WordPress:**
- Practice details and opening copy
- Logo and menus
- Services and testimonials
- Normal Pages and Posts (with featured images)

**Edited in code**, in `inc/defaults.php` and the chapter templates:
- The five story steps, and the scene illustration in `template-parts/home/visit.php`
- The founder's letter, promises, case notes, statistics and price list
- The Smile Plan, estimator prices and coverage, FAQs and comfort options

### What needs a plugin or a backend

| Feature | Status |
| --- | --- |
| Request form | Emails the practice with `wp_mail()`: name, phone, email, service, preferred time, comfort preferences and message. Protected by a nonce, a honeypot field and server-side validation. **It does not store submissions or create bookings.** Delivery depends on your host's mail setup, so install an SMTP plugin (for example WP Mail SMTP) for reliability. |
| Online booking / scheduling | **Not included.** Use a booking plugin or a dental scheduling service and point the booking buttons at it. |
| Insurance checks, patient portal, payments | **Not included.** |
| Cost estimator | Simple arithmetic in the browser using the sample figures in `inc/defaults.php`. It is a rough guide, not a quote, and says so. |
| Map | An illustration. Embed a real map in `template-parts/home/contact.php` if needed (this adds a third-party request and may need cookie consent). |
| Spam protection | Honeypot only. Add Cloudflare Turnstile or reCAPTCHA for busy sites. |
| Photography | None bundled. The design uses original illustrations. Licensed photography of a real practice can replace the founder portrait and the three rooms in the place band (same 4:5 ratio); keep the case notes as drawings unless you have consented patient photos. |

## Static preview

`static-preview/*.html` is produced by running the theme's real templates with small stand-ins for WordPress functions:

```bash
npm run render     # php scripts/render-static.php: regenerate static-preview/*.html
npm run build      # node scripts/build.mjs: build dist/ (copies files, minifies CSS, verifies links, assets, anchors and IDs)
npm start          # node scripts/serve.mjs: preview dist/ at http://localhost:4173
```

CSS, JavaScript, fonts and GSAP are shared directly from `theme/dentista/assets/`, so the theme and the preview look and behave identically.

**What the static preview does not do.** The request form checks what you type, then shows a notice that it is a demo: **nothing is sent or stored and no booking system is connected**. The estimator works because it runs entirely in the browser.

Netlify deploys the committed `static-preview/` HTML, so **PHP is not needed on Netlify**. After changing theme templates, run `npm run render` locally and commit the result.

## GitHub setup

```bash
cd dentista-project
git init
git add .
git commit -m "Dentista theme and static preview"
git branch -M main
# create an empty repository on github.com first, then:
git remote add origin https://github.com/<your-user>/dentista.git
git push -u origin main
```

`node_modules/` and `dist/` are git-ignored.

## Netlify deployment

**Option A: connect the Git repository (recommended)**

1. Push the repository to GitHub (above).
2. Netlify → **Add new site → Import an existing project** → choose the repository.
3. Netlify reads `netlify.toml`: build command `node scripts/build.mjs`, publish directory `dist`. No other settings are needed, and the build has no npm dependencies.
4. Deploy. Every push to `main` redeploys.

**Option B: CLI or drag-and-drop**

```bash
npm run build
npx netlify-cli deploy --dir=dist --prod     # or drag dist/ onto app.netlify.com/drop
```

`netlify.toml` also sets:
- Security headers
- Long-term caching for `/assets/*`
- The 404 page

`robots.txt` allows crawling (Lighthouse's SEO audit requires it). To keep the demo out of search results, change it back to `Disallow: /`. In WordPress, indexing is governed by Settings → Reading → "Discourage search engines".

## Development

Development needs Node 18+ and PHP 8 for the scripts. Run `npm install` for the dev dependencies (GSAP, the font packages, `playwright-core`).

```bash
npm run vendor        # copy GSAP and fonts from node_modules into the theme (after upgrading them)
npm run qa            # both browser suites (story, then chapters 02–09)
npm run qa:story      # chapter 01 only
npm run qa:home       # chapters 02–09 only
npm run screenshots   # overview screenshots and the theme thumbnail
npm run wpcheck       # real WordPress check (needs the local site + MySQL)
npm run package       # render + build, then write the zips to downloads/
```

`npm run package` creates (git-ignored) `downloads/`:

| File | Use |
| --- | --- |
| `dentista-<version>.zip` | WordPress upload. Contains a single `dentista/` folder, about 1 MB, so it fits the usual 2 MB upload limit. |
| `dentista-static-preview.zip` | The built static site. Unzip it and drag the folder onto app.netlify.com/drop, or upload it to any static host. |

The zips always use forward-slash paths, so they extract correctly on Linux hosts. Zips made with Windows' built-in "Compressed folder" may not.

The browser tests use a local Chromium through `playwright-core`. If it isn't found automatically, set `CHROME_PATH`. The tests run against `dist/`, so build first.

## Quality assurance

Results from the last run:

- **PHP:** all 36 `.php` files pass `php -l` (PHP 8.3).
- **Build:** succeeds; every local link, asset and in-page anchor resolves, with no duplicate IDs.
- **`qa:story`, 125/125 checks.**
  - Viewports: desktop 1440×900, laptop 1280×720 and mobile 390×844.
  - Opening: covers the screen, with exactly one `h1`. GSAP is only prefetched at load, and the opening looks the same before and after the scene is built.
  - The pin lasts six screens.
  - Clock, text, illustration layers and rail agree at every moment.
  - Scrolling: a fast flick settles on the nearest moment, the rail jumps work, and scrolling backwards works.
  - The story releases into chapter 02 at the end.
  - Reduced-motion and no-JavaScript layouts work.
  - No horizontal overflow and no console errors.
- **`qa:home`, 92/92 checks**, at desktop and mobile widths:
  - **Care menu:** rows open, close and stay out of keyboard reach while closed; "Ask about this" pre-selects the service.
  - **Opening:** the sentence and button are fully on screen; words and arch do not overlap and the scene shows through the arch; "help, something hurts" offers a call; Find a time carries the reason and time into the form and focuses the name; the opening leaves once the story starts.
  - **Founder's note:** the figures hold their real values before and after they are reached.
  - **Case notes:** tabs work by mouse and arrow keys and sit on one line; the comparison drags and settles after its intro sweep.
  - **Reviews:** previous and next wrap around; the arrows come before the note.
  - **Estimator:** seven treatment and coverage combinations give the expected figures; "Ask for an exact quote" fills in the message and unfolds it.
  - **Questions:** one open at a time.
  - **Request form:** contact details first, comfort options folded away; three errors on an empty submit with focus on the first; phone formatting; a bad email is blocked; the time and comfort options work; a valid submit shows the "nothing was sent" demo notice and resets the form.
  - **Reserve bar:** hides at the form.
  - No overflow and no console errors.
  - Reduced motion: no line reveals, no figure reveal and no sweep.
  - Without JavaScript, every service, review and case is readable.
- **`wpcheck`, 37/37 markup checks.** With the theme active in a real local WordPress, the home page, a search and a 404 page render through WordPress's own template loader. The checks cover every chapter, the quick start, the place band, the shade guide, the promise card, the folded comfort field, the footer sign-off, the form nonce and all enqueued assets, with no PHP warnings.

- **Lighthouse 13.9** (local `dist/`, compressed):
  - Desktop: 100 in every category.
  - Mobile: Accessibility, Best Practices and SEO 100, Performance 96–98 (varies with machine load; the remaining cost is the first layout).
  - Agentic Browsing 2/2 on both.
- **Performance notes:**
  - GSAP loads on the first scroll, key, pointer or touch; until then a CSS still of the opening is shown.
  - Chapters use `content-visibility: auto`.
  - Fonts use `font-display: optional` with metric-matched fallbacks. On a slow first visit the fallback fonts may stay for that page view.

**Not verified:**
- Real email delivery from the WordPress form
- The live Netlify deploy (config checked locally only)
- Using the Customizer and the Services/Testimonials screens in the admin UI
- A screen-reader audit
- Browsers other than Chromium, and real touch devices (mobile was tested by viewport size only)

## Screenshots

| Folder | Contents | Made by |
| --- | --- | --- |
| `screenshots/` | `desktop-hero.png`, `mobile-hero.png`, `laptop-hero.png`, `desktop-opening.png`, `mobile-menu.png`, `404.png`; also `theme/dentista/screenshot.png` (the theme thumbnail) | `npm run screenshots` |
| `screenshots/story/` | Every story moment and the transitions between them, at three viewport sizes, plus the reduced-motion and no-JavaScript layouts | `npm run qa:story` |
| `screenshots/home/` | Chapters 02–09 and the place band at desktop and mobile widths, plus the open care row, the aligner case and the filled-in form | `npm run qa:home` |

## Credits and licensing

- **Theme code:** GPL-2.0-or-later (WordPress-compatible).
- **Illustrations:** original SVG written for this project.
- **Fonts:** Newsreader and Hanken Grotesk, SIL Open Font License 1.1 (licences in `assets/fonts/`).
- **GSAP, ScrollTrigger and SplitText:** GreenSock's standard "no charge" licence, free for commercial use. See https://gsap.com/standard-license.
