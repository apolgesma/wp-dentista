# Reusable prompts: industry WordPress theme + static Netlify preview

These are the prompts that produced **Dentista** (a dental practice concept), compiled into one reusable prompt for other industries: lawn mowers, landscaping, roofing, plumbing, salons, and so on.

There are three parts:

1. **Master prompt.** One prompt covering the whole process. Fill in the fields and paste it.
2. **Step-by-step version.** The same process as separate prompts. This is how Dentista was actually built, and it gives better results because you review each stage before the next.
3. **Original prompts.** What was typed for Dentista, verbatim, for reference.

> **Tip:** even with the master prompt, keep the two stops it asks for (choosing the art direction, then reviewing the signature experience). Skipping review is how the first Dentista build ended up looking "AI generic".

---

## 1. Master prompt

Replace every `{{…}}` field, then paste everything between the lines.

````markdown
# Industry WordPress website demo

Act as an award-winning creative director, senior WordPress developer, UI/UX designer,
conversion-focused web designer and frontend engineer.

## Project
- INDUSTRY: {{INDUSTRY, e.g. Lawn mower sales & repair}}
- BUSINESS NAME: {{BUSINESS NAME}} (fictional)
- LOCATION / TARGET MARKET: {{CITY, STATE}}, United States
- PRIMARY CONVERSION: {{e.g. Book a service / Get a quote / Reserve a first visit}}
- CALCULATOR IDEA (if relevant): {{e.g. lawn size → mowing cost, mower size by yard}}

Goal: a realistic, polished homepage that shows what I can build for businesses in this
industry. It must look like a real business's website, never a generic AI-generated
WordPress theme or a portfolio template.

Save this brief as PLAN.md first.

## Phase 1: Art direction (no code)
Analyse the industry and propose three radically different art directions. For each:
visual identity, typography, colour palette, hero composition, a signature scroll-driven
experience, interactive elements and conversion strategy. Use TimBrik-style scroll
storytelling as inspiration for the narrative, not as a visual template.
Recommend one and explain why. **Stop and wait for my choice.**

## Phase 2: Signature scroll experience (build this first)
Implement the chosen direction's signature experience before any other section.
It is the most important part of the site.
- GSAP ScrollTrigger (plus SplitText if useful); pin the scene; text and visuals change in
  sync through several distinct states, with animated transitions between them.
- Visuals: designed SVG illustrations, layered images or Three.js. Never stock-looking
  vectors, and never ordinary fade-ins standing in for a real experience.
- It must be the hero: exactly one h1, with the opening composition designed for desktop
  and mobile separately.
- Snapping goes to the nearest state (no velocity inertia, so fast flicks don't skip
  states). Derive the current state from the timeline's own progress so text, rail and
  visual never fall out of sync. Include a rail to jump between states, and keyboard access.
- Responsive. With reduced motion, show a static, readable sequence of the states. Without
  JavaScript, everything is still readable.
- Texture/grain overlays must not scale with zoom transforms (counter-scale them).
- Test the whole scroll in a real browser (desktop, laptop, mobile): every state, fast
  flicks, reverse scrolling, scrolling past the end, no overflow, no console errors.
  Show me screenshots. **Stop for my review.**

## Phase 3: Brutally honest review
Act as a brutally honest creative director reviewing the real implementation. Look for:
generic layouts, repetitive sections, weak typography, poor hierarchy, unnecessary
gradients, unconvincing imagery, weak animation timing, unnecessary scroll effects,
inconsistent spacing and poor mobile behaviour. Prioritise the five biggest problems, then
fix them in code. Don't just describe them.

## Phase 4: Remaining homepage sections, in the same style
Adapt these to the industry: navigation, services, about/founder, why choose us,
projects/gallery (or before/after), testimonials, pricing/packages, FAQ,
contact + location, footer, and a sticky contact CTA.
- Every section gets its own layout: index lists, letters, ruled lists, compare sliders,
  single large quotes, price lists with dotted leaders, sticky-heading FAQs. No repeated
  card grids, and not the same "small label + giant heading" opener on every section.
  Optionally continue the story's numbering (02, 03, …).
- One accent colour, reserved for the main conversion action.
- Interactions: animated nav, smooth anchors, expandable service rows, counters, hover
  states, a calculator if relevant, a validated request form, mobile menu, sticky CTA.
  Motion is subtle and plays once; nothing when reduced motion is on.
- Form: client-side validation with accessible errors; in WordPress it sends with
  wp_mail() (nonce, honeypot, server-side validation, whitelisted checkbox values).
  Contact fields first; fold optional preferences behind a disclosure.
- Rhythm: give sections loud / medium / quiet volumes (one dark showpiece with extra air,
  one quiet single centred column), visibly different backgrounds next to each other, and
  varied vertical padding. Headlines: avoid the "statement, *italic tail*" formula
  everywhere; keep italics for one moment.
- Imagery without photography: extend the story's illustration system (founder portrait,
  a room-by-room band, line drawings plus a reference strip such as a shade guide), and
  label it as illustration. Keep the same people/names in every drawing and caption.
- Figures: render the real numbers in the markup and never count up from 0. A half-run
  count is a false claim on screen.
- Mobile is designed, not squeezed: a compact story header with the step named on the
  rail, tab rows that swipe instead of wrapping (use `scroll-padding` with scroll snap), a
  square map crop with bigger labels, and the hero helper as a bottom sheet. A closed fixed
  sheet must be `pointer-events: none`, or it blocks taps underneath. Never put
  `overflow` on a `<fieldset>` (it clips the legend): scroll an inner row instead.

## Technical requirements
- Custom WordPress theme: PHP, HTML5, CSS3, JavaScript (GSAP allowed; vendor it, no CDN).
  Follow WordPress coding standards and the template hierarchy; reusable template parts;
  theme supports for logo, menus, featured images; Customizer for business details and
  hero copy; CPTs where useful (e.g. services, testimonials) with demo fallbacks.
- Self-host fonts (include their licences). One asset manifest used by both the theme's
  enqueue and the static renderer; load front-page-only CSS/JS only on the front page.
- The static Netlify preview is rendered from the theme's own templates (a PHP script that
  stubs WordPress functions), so the two cannot drift. The Netlify build needs no PHP and
  no npm install.
- Prefix or scope component classes. WordPress adds classes like `page`, `home`, `single`
  and `search` to <body>, so never style a bare `.page` etc.

## Honesty
- The business, people, reviews, prices, statistics and case images are fictional. Label
  them on the page ("sample", "illustration") and in a footer disclaimer.
- Never claim the static preview's forms or booking are connected to real services: the
  demo form must say nothing is sent or stored. robots.txt: disallow (demo).

## Quality assurance (show results, don't just claim them)
- `php -l` on every PHP file; production build that verifies links, assets, anchors and
  duplicate IDs.
- Playwright browser tests at desktop and mobile: every interaction, calculator maths,
  form validation and demo message, reduced motion, no-JS, no horizontal overflow, no
  console errors.
- Render the theme through a real local WordPress (front page, search, 404) and check for
  PHP warnings.
- Take screenshots and actually look at them: fix what looks wrong, not just what fails.

## Deliverables
Theme source, static preview, Netlify config (build, headers, 404), README (features,
structure, install, GitHub, Netlify, what needs a plugin/backend, QA results, what was
not verified, screenshots, licences), screenshots, and the theme's screenshot.png.
````

---

## 2. Step-by-step version

Send these one at a time and review between each. Dentista used exactly this sequence.

**Step 1: Brief.** Paste the *Project*, *Technical requirements*, *Honesty* and *Deliverables* parts of the master prompt (or a PLAN.md like this project's) and say:

```
Write this into PLAN.md. Don't build yet.
```

**Step 2: Art direction**

```
Before writing any code, act as an award-winning creative director.
Analyse the business industry and propose three radically different website art directions.
For each direction, explain: visual identity, typography, colour palette, hero composition,
signature scroll-driven experience, interactive elements and conversion strategy.
Use the TimBrik reference as inspiration for scroll-driven storytelling, not as a visual
template. Show me which direction you recommend and why. Do not write code yet.
```

**Step 3: Signature experience**

```
Go with {{A/B/C}}. Now implement the signature scroll-driven storytelling experience.
This is the most important part of the website. Build the complete interactive experience
before creating the remaining homepage sections.
- Use GSAP ScrollTrigger. Pin the visual scene where appropriate.
- Synchronise text and visual changes. Create multiple visual states and animate the
  transitions between them.
- Responsive, with reduced-motion support. Impressive without excessive effects.
- Use designed SVG illustrations, layered images or Three.js where appropriate. Do not
  substitute ordinary fade-in animations for the signature experience.
- Snap to the nearest state with no inertia, keep text/rail/visual in sync even on fast
  scrolls, and keep any grain or texture from scaling with zoom transforms.
Test the complete scrolling experience in the browser before proceeding.
```

**Step 4: Brutal review**

```
Act as a brutally honest creative director reviewing this website. It must not look like
a generic AI-generated WordPress theme. Review the actual implementation and identify:
generic layouts, repetitive sections, weak typography, poor visual hierarchy, unnecessary
gradients, unconvincing imagery, weak animation timing, unnecessary scroll effects,
inconsistent spacing and poor mobile behaviour. Prioritise the five biggest visual problems,
then redesign and improve them. Do not just describe improvements; implement them in code.
```

**Step 5: Remaining sections**

```
Now build the remaining homepage sections in this style. Adapt them to the industry: services,
about/founder, why choose us, projects or before/after, testimonials, pricing, FAQ,
contact + location with a validated request form, footer and sticky CTA. Give each section
its own layout (no repeated card grids or identical headers), keep the one accent colour for
the main conversion action, and label sample content honestly. Test every interaction in the
browser, at desktop and mobile, with reduced motion and without JavaScript.
```

**Step 6: Polish.** Look at the screenshots yourself and ask for specific fixes, for example:

```
Is there a way to update the grainy image, especially at the top?
```

**Step 7: Documentation**

```
Now update the README for the new design, with verified QA results and fresh screenshots.
```

---

## Adapting to another industry

The structure carries over. What changes is the **story** at the top and the **calculator**. Pick a story with a clear sequence of states that the visitor would actually care about:

| Industry | Signature story idea | Calculator idea |
| --- | --- | --- |
| Dentist (done) | "Your first visit, minute by minute": arrive, comfort, scan, clean, plan | Treatment cost after insurance / membership plan |
| Lawn mower sales & repair | "A mower's season": drop-off, diagnosis, blade sharpening, tune-up, first cut with fresh stripes | Recommended deck size and model by yard size and slope |
| Lawn care / mowing service | "Your lawn, week by week": overgrown, first cut, edging, feeding, the striped finish | Price per visit by lot size and frequency |
| Roofing | "A storm-to-sound roof in five days": inspection, tear-off, underlayment, shingles, final walk-through | Replacement estimate by roof area and material |
| Plumbing | "Behind the wall": the call, finding the leak, the repair, pressure test, clean-up | Water-heater size by household, or job estimate |
| Salon / spa | "Your appointment, hour by hour" | Package builder |

Before Phase 1, also decide:
- **What the accent colour means.** Dentista uses it only for booking; for a mower shop it might be "Book a service".
- **Which content is fictional.** Prices, reviews and statistics, all labelled as samples.
- **The comfort or preference options in the form, if any.** Dentista asks about headphones and a weighted blanket; a mower shop might ask "pick-up needed?" and the mower's make and model.

---

## 3. Original prompts (Dentista, verbatim)

1. **Plan.** "so here's my plan and write this into PLAN.md" + the brief now in [PLAN.md](PLAN.md). That brief covers: senior WordPress developer and UI/UX roles; the industry, business name and market; the technical requirements 1–10; the homepage sections; the interactive features; the design requirements; the deliverables; QA; and "Do not claim that static preview forms or booking systems are connected to real business services."
2. "Now build it following PLAN.md"
3. "the design was just ai generic... now lets redesign again step by step..." + *Before writing any code, act as an award-winning creative director. Analyze the business industry and propose three radically different website art directions. For each direction, explain: 1. Visual identity. 2. Typography. 3. Color palette. 4. Hero composition. 5. Signature scroll-driven experience. 6. Interactive elements. 7. Conversion strategy. Use the TimBrik reference as inspiration for scroll-driven storytelling, not as a visual template. Show me which direction you recommend and why. Do not write code yet.*
4. "go with A" + *Now implement the signature scroll-driven storytelling experience. This is the most important part of the website. Build the complete interactive experience before creating the remaining homepage sections. Requirements: Use GSAP ScrollTrigger. Pin the visual scene where appropriate. Synchronize text and visual changes. Create multiple visual states. Animate the transitions between states. Make the experience responsive. Support reduced motion. Ensure the visual remains impressive without relying on excessive effects. Use actual designed SVG illustrations, layered images or Three.js where appropriate. Do not substitute the signature experience with ordinary fade-in animations. Test the complete scrolling experience in the browser before proceeding.*
5. *Act as a brutally honest creative director reviewing this website. The website must not look like a generic AI-generated WordPress theme. Review the actual implementation and identify: Generic layouts. Repetitive sections. Weak typography. Poor visual hierarchy. Unnecessary gradients. Unconvincing imagery. Weak animation timing. Unnecessary scroll effects. Inconsistent spacing. Poor mobile behavior. Prioritize the five biggest visual problems. Then redesign and improve them. Do not just describe improvements. Implement them in the actual code.*
6. "now build the remaining homepage sections in this style"
7. "is there a way to update the grainy image specially at the top?"
8. "now update the README for the new design"

**What changed between the original plan and the final result.** The first build followed PLAN.md literally and came out generic. It improved only once the art-direction, signature-experience and brutal-review steps were added, which is why the master prompt puts them first. Note too that PLAN.md asked for "professional commercial photography". No licensed photos were available, so the final design uses original SVG illustration. If you have real photos of the business, say so in the brief.
