# slmedia.lv redesign: step 1 of 3

Status: approved by Linards on 2026-12-23, including the animations

"Decided" marks what Linards chose. "Proposed" marks a call made while writing this, open to correction.

## Why

slmedia.lv should bring in customers from Latvia. Today it is one English page with a question and Yes/No buttons. It names no services, shows no work, and hides the contact form behind a click.

The best clients are local businesses that want a high-quality, custom-built website, usually to replace one they have outgrown. They choose S&L Media for knowledge, passion and quality of work. Every studio claims those, so this site has to show them through real projects.

## The three steps

1. **Redesign (this document):** new public site in Latvian and English, with projects read from the database.
2. **Project management:** a form in the existing dashboard to add, edit, order and publish projects.
3. **SEO:** search-term research, service pages, sitemap, structured data, Google Business Profile, speed work.

Steps 2 and 3 each get their own design. Step 1 must not need rework for either.

## Goals

- A visitor understands within seconds what S&L Media does and sees proof.
- Every page leads to one easy action: asking for a free website review.
- Latvian comes first, English is complete.
- Step 2 only adds a form. Step 3 only adds pages and content.

## Not in step 1

- The admin form (step 2).
- Service pages, sitemap, structured data, analytics, blog (step 3).
- Changes to login, dashboard or settings.

## What would make this a failure

- It looks like a template. The site is the first work sample a client judges.
- It claims anything that isn't true: invented results, numbers or quotes.
- It confuses customers about who they are hiring. S&L Media offers the complete solution.

## Look

Reference mockups, on Linards' machine only, in `.superpowers/brainstorm/22622-1798015836/content/`: `homepage-v3.html`, `project-skin-profile.html`, `project-hike-your-mind.html`, `site.css`, `motion.css`.

- Decided: the page opens with a before/after slider, whose handle is the "x" from the logo. Project sections in each client's colour follow.
- Decided: SIMPLE DESIGN is not mentioned anywhere on the site. Customers buy one solution from S&L Media, and a second name would confuse them. Project text says what was delivered and makes no claim about who drew the design.
- Decided: four animations. The opening slider reveals the new site once on load; hovering a project scrolls through that client's site; screenshots settle into place on scroll; a project's screenshot and name grow into its own page.
- Decided: text is never hidden waiting for an animation, and nothing moves for people who have reduced motion switched on.
- Proposed: S&L Media itself is black and white, like its logo, so colour comes only from clients' projects.
- Proposed: the typeface is Schibsted Grotesk, which covers all Latvian letters.

## Pages

| Page | Latvian | English |
|---|---|---|
| Home | `/` | `/en` |
| All projects | `/darbi` | `/en/work` |
| One project | `/darbi/{slug}` | `/en/work/{slug}` |
| About | `/par-mums` | `/en/about` |
| Privacy policy | `/privatuma-politika` | `/en/privacy-policy` |

- Proposed: Latvian on the main address, English under `/en`.
- The language switch opens the same page in the other language.
- The menu's "Pakalpojumi" goes to the services section of the homepage until step 3 adds service pages.
- Proposed: the About link and page stay hidden until Linards supplies the text.

### Home, top to bottom

1. **Header:** logo, Darbi, Pakalpojumi, Par mums, LV / EN, contact button.
2. **Opening:** "Jūsu uzņēmums ir izaudzis. Mājaslapa vēl ne." with one supporting sentence, the contact button and the before/after slider for the first project.
3. **Projects:** blocks in each client's colour. The second project is full width, the rest go in pairs, and an unpaired last one is full width. At most six projects appear on the homepage. A link to all projects shows when there are more.
4. **Services:** "Viss jūsu mājaslapai vienuviet". It lists business websites, online shops, bookings and sign-ups, and multilingual sites.
5. **Contact:** "Kāda ir jūsu mājaslapa tagad?" with the free review form and phone number.
6. **Footer:** company name, registration number, address, email, phone, privacy policy.

If the first project has no "before" image, the opening shows its screenshot without a slider.

### Project page, top to bottom

Client name, summary and link to the live site; large screenshot; facts (industry, what was built); what needed solving; what we built; before/after slider; what changed; phone view; next project; contact.

"What needed solving", "what changed", the slider and the phone view each disappear when empty. No placeholder text is ever public.

## Project data

This is the part step 2 builds on. One record per project:

| Field | Notes |
|---|---|
| Client name | the same in both languages |
| Slug | unique, the same in both languages |
| Live site address | |
| Colour | hex; white text on it must reach 4.5:1 contrast |
| Position | sets the order; the first one opens the homepage |
| Published | unpublished projects return 404 and appear nowhere |
| Summary, industry, what was built, solution | Latvian and English, required to publish |
| What needed solving, what changed | Latvian and English, optional |
| Images | tall desktop screenshot required, for the hover scroll; phone and "before" optional |

Decided: Latvian and English text sit in the same record as JSON, with no translation package. Image files go on the server's public disk, not in the database.

### The first six, in order

| Project | Colour | Before image |
|---|---|---|
| Skin Profile | `#63382a` | November 2025 archive (confirmed) |
| Hike Your Mind | `#9c5524` | the old store, still online at `2cf0ce-3.myshopify.com` |
| Vingrošanas Studija | `#2f6787` | none |
| Siguldas Skati | `#2c3a22` | none |
| Modern House | `#24507f` | none |
| Storex | `#b81c24` | none; the archived copy lacks its main banner |

They are loaded by a repeatable command that is safe to run on the live server and never overwrites a project that already exists. Text describes only what can be seen on the live sites.

## Contact form

- Decided: offer a free website review.
- Proposed fields: website address (optional, as some people have none), "email or phone" (required, one field), message (optional), and the consent checkbox the current form has, now linked to the privacy policy.
- An entry containing "@" must be a valid email; anything else must look like a phone number.
- Enquiries are saved to the existing table and emailed to linards@slmedia.lv, as today. Existing enquiries are kept, and the table changes to allow the new, shorter form.
- If the email fails after the enquiry is saved, the visitor still sees success and the error is reported. Today they are told it failed.
- The existing spam protection stays. The newsletter checkbox goes; the stored data stays.
- All messages appear in the visitor's language.

## Basics every page has from day one

- Its own title and description, a canonical address, links between the two language versions, and the correct page language.
- A working preview image for shared links. The current one is missing.
- Works from 360px wide, by keyboard, and with reduced motion.
- Content and links work without JavaScript; the slider then shows the new site.

## Constraints

- Laravel 13, Livewire, Flux Pro and Tailwind 4, as installed. No new packages.
- Pushing to `main` deploys to the live site through Forge, so all work happens on a separate branch.
- The working tree has uncommitted dependency updates. The redesign needs one of them (the newer Vite plugin, for hosting the font ourselves), so they are committed first, on their own, on the redesign branch.
- Proposed: stop loading `animate.css` and remove the old Introduction component, since nothing will use them.

## Approaches considered

1. **Database, with a form in the existing dashboard (chosen).** Uses the login and Flux Pro already in place, and step 2 needs no rework. We maintain the form ourselves, and images and database need backups.
2. **Projects as files in the code.** Quickest to build, but every text fix is a deployment.
3. **Database with Filament.** Ready-made admin screens, but a new dependency and a second admin interface beside Flux.

## Tests

- Every page loads in both languages, with the right language, canonical and alternate links.
- Published projects appear in order; unpublished ones return 404 and are not listed.
- Optional project sections are absent when empty.
- The form accepts an email or a phone number, rejects anything else, saves, sends the email, and still reports success if sending fails.
- Loading the six projects twice creates no duplicates and keeps edits.

## Needed from Linards before launch

None of these block building. Linards will supply them later.

1. For each project, two or three sentences on what needed solving and what changed.
2. A short About text, ideally with a photo.
3. Read and approve the privacy policy draft.
4. Read all Latvian text as a native speaker.

## Left to the builder

File structure, component names, column types, how images are sized and compressed, how fonts are loaded, spacing between the sizes shown in the mockups, and the English wording.
