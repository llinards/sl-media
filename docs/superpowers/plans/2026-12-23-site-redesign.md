# slmedia.lv Redesign (Step 1) Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace the one-page English site with a Latvian and English portfolio site whose projects come from the database and whose main action is a free website review.

**Architecture:** Server-rendered Blade pages under two route groups (Latvian at `/`, English at `/en`), each setting the locale through middleware. A `Project` model holds both languages in JSON columns, so step 2 only adds a form. Livewire is used for the review form alone; the before/after slider is a small plain-JS enhancement.

**Tech Stack:** PHP 8.5, Laravel 13.49, Livewire 4.4, Tailwind 4, laravel-vite-plugin 3.2 (self-hosted fonts), Pest 5, SQLite locally.

**Spec:** `docs/superpowers/specs/2026-12-23-site-redesign-design.md`

**Visual reference:** `.superpowers/brainstorm/22622-1798015836/content/` holds `homepage-v3.html`, `project-skin-profile.html`, `project-hike-your-mind.html`, `site.css` and `motion.css` (local only). Match their layout, sizes and Latvian copy, using Tailwind utilities instead of `site.css`. The animations in `motion.css` are approved as they are: move them to `resources/css/motion.css`, imported by `app.css`. Ignore the dashed "Jūsu teksts" boxes.

## Global Constraints

- Work on branch `redesign`. Never push to or merge into `main`: that deploys to production.
- No new Composer or npm packages.
- SIMPLE DESIGN is never mentioned. Project text says what was delivered, not who drew the design.
- Never publish invented results, numbers or quotes, and never show placeholder text.
- Every visible string exists in both `lang/lv/site.php` and `lang/en/site.php`. Latvian uses the polite "jūs".
- S&L Media itself is black and white: ink `#111314`, soft text `#565e63`, line `#d9dddf`, mist `#f1f3f4`. Other colour comes only from a project's `color`.
- Typeface on public pages: Schibsted Grotesk 400, 500, 700, 800. Login, dashboard and settings keep their current look.
- Animations use CSS only, apart from the slider, and sit inside `prefers-reduced-motion: no-preference`. No text starts hidden.
- Works from 360px wide, by keyboard, with reduced motion, and without JavaScript.
- Follow `AGENTS.md`: `php artisan make:*` for new files, curly braces, typed signatures, `search-docs` before using framework APIs, Pint before each commit.
- `Model::unguard()` and `Model::shouldBeStrict()` are on globally.

## Review Focus

1. An owner types `jusulapa.lv` without `https://`: accepted and stored as typed (Task 6).
2. Phone numbers as people write them, including stray spaces, such as ` 28324128 ` and `(+371) 28 324 128`: accepted (Task 6).
3. A mistyped address: a 404 in Latvian, or in English under `/en`, never a stock error page (Task 1).
4. The site goes live before the projects are loaded: the homepage still works with zero projects (Task 5).
5. Only one project is published: no "next project" link pointing to itself (Task 4).

## File Map

| File | Responsibility |
|---|---|
| `config/site.php` | company details, `about_published` switch |
| `app/Http/Middleware/SetLocale.php` | sets the page language |
| `app/Support/LocalizedUrl.php` | links in the current language, and the same page in the other one |
| `lang/{lv,en}/site.php` | all public copy |
| `resources/views/components/layouts/main.blade.php` | public page shell and head tags (replaces the current one) |
| `resources/views/components/site/*.blade.php` | header, footer, slider, project blocks, contact section |
| `resources/views/site/*.blade.php` | one view per page |
| `app/Models/Project.php` | project data and language lookup |
| `app/Console/Commands/ImportProjects.php`, `database/data/` | loads the first six projects |
| `app/Http/Controllers/{Home,Project}Controller.php` | page data |
| `app/Livewire/ReviewRequestForm.php`, `app/Rules/EmailOrPhone.php` | the review form |
| `resources/js/before-after.js` | slider behaviour |

`resources/views/partials/head.blade.php` stays as it is, because login and dashboard use it.

---

### Task 1: Two languages, page shell and 404

**Files:**
- Create: `config/site.php`, `app/Http/Middleware/SetLocale.php`, `app/Support/LocalizedUrl.php`, `lang/lv/site.php`, `lang/en/site.php`, `resources/views/components/site/{header,footer}.blade.php`, `resources/views/site/home.blade.php`, `resources/views/errors/404.blade.php`, `public/logo-mark.png`
- Modify: `routes/web.php`, `resources/views/components/layouts/main.blade.php`, `vite.config.js`, `resources/css/app.css`
- Delete: `resources/views/welcome.blade.php`, `resources/views/partials/footer.blade.php`
- Test: `tests/Feature/Site/LocalizationTest.php`

**Interfaces:**
- Produces: `LocalizedUrl::to(string $name, mixed $parameters = [], ?string $locale = null): string` and `LocalizedUrl::alternate(string $locale): string`
- Produces: `<x-layouts.main :title :description :indexable="true">`; route names `home`, `en.home`; later routes use the same `name` / `en.name` pairs
- Produces: `config('site.name|registration_number|address|email|phone|about_published')`

- [ ] **Step 1: Prepare the branch.** `git switch -c redesign`. Commit the existing dependency and skill updates on their own as `chore: update dependencies` (Linards approved this with the plan; `@fonts` needs laravel-vite-plugin 3, which is only in those changes). Then add `/.superpowers` to `.gitignore` and commit it with `docs/superpowers` as `docs: add redesign design and plan`. Run `php artisan storage:link --force`, because the current link points to a folder that no longer exists.

- [ ] **Step 2: Write the failing tests**

```php
it('serves each language with its own language links', function (string $url, string $lang) {
    $this->get($url)
        ->assertOk()
        ->assertSee('<html lang="'.$lang.'"', false)
        ->assertSee('<link rel="canonical" href="'.url($url).'"', false)
        ->assertSee('<link rel="alternate" hreflang="lv" href="'.url('/').'"', false)
        ->assertSee('<link rel="alternate" hreflang="en" href="'.url('/en').'"', false)
        ->assertSee('<link rel="alternate" hreflang="x-default" href="'.url('/').'"', false);
})->with([['/', 'lv'], ['/en', 'en']]);

it('shows the not found page in the language of the address', function (string $url, string $text) {
    $this->get($url)->assertNotFound()->assertSee($text)->assertSee('noindex');
})->with([['/nav-tadas-lapas', 'Šādas lapas nav'], ['/en/no-such-page', 'This page does not exist']]);

it('has the same text keys in both languages', function () {
    $keys = fn (string $locale): array => array_keys(Arr::dot(require lang_path("{$locale}/site.php")));

    expect($keys('en'))->toEqualCanonicalizing($keys('lv'));
});

it('hides the about link until the page is published', function () {
    $this->get('/')->assertDontSee('Par mums');
});
```

- [ ] **Step 3: Run** `php artisan test --compact --filter=LocalizationTest`. Expected: FAIL.

- [ ] **Step 4: Implement `SetLocale::handle(Request $request, Closure $next, string $locale): Response`** and register it as `locale` in `bootstrap/app.php`. In `routes/web.php`, add one group with `locale:lv`, and one with `locale:en`, prefix `en`, name `en.`. End each group with a catch-all that aborts 404 inside the group, so error pages know their language. Login, dashboard and settings routes stay outside both groups and stay in English.

- [ ] **Step 5: Implement `LocalizedUrl`.** `to()` uses `en.{$name}` for English and `{$name}` otherwise. `alternate()` maps the current route's name and parameters to the other language, and returns that language's homepage when the current route has no counterpart.

- [ ] **Step 6: Build the shell.** The layout outputs title (`{title} | S&L Media`), description, canonical, `lv`/`en`/`x-default` alternates, Open Graph tags with `images/og-image.jpg` (created in Task 7), favicons, `@fonts` and `@vite`. When `indexable` is false it outputs `noindex` and no canonical. Font: `bunny('Schibsted Grotesk', { alias: 'site', weights: [400, 500, 700, 800], subsets: ['latin', 'latin-ext'] })`. Add the four greys to `@theme`.

  `logo-mark.png` is the S×L part of `public/logo-black.png` without "MEDIA": crop x 1134–3366, y 1148–2975 of the 4500px original and save it 480px wide. The header has Darbi, Pakalpojumi, Par mums (only when `about_published`), the language switch and "Sazināties", linking to `#contact`. Below 860px the links move into a `<details>` menu, which works without JavaScript. The mockup has no phone menu; this fills that gap.

- [ ] **Step 7: Run** `npm run build && php artisan test --compact`. Expected: all pass, including the 28 existing tests.

- [ ] **Step 8: Commit** `feat: add Latvian and English site shell`

---

### Task 2: Project data and the first six projects

**Files:**
- Create: `app/Models/Project.php`, its migration and factory, `app/Console/Commands/ImportProjects.php`, `database/data/projects.php`, `database/data/project-images/{slug}/{desktop,mobile,before}.webp`
- Test: `tests/Feature/Site/ProjectTest.php`, `tests/Feature/Console/ImportProjectsTest.php`

**Interfaces:**
- Produces: `Project::published(): Builder` (scope: published only, ordered by `position`, then `id`)
- Produces: `text(string $field, ?string $locale = null): ?string` (null when blank), `imageUrl(string $variant): ?string` with `desktop|mobile|before`, `host(): string` (no `www.`), `next(): ?Project` (next published by position, wrapping round; null when there is no other)
- Produces: factory states `unpublished()`, `withoutOptionalContent()`
- Produces: `php artisan projects:import`

**Columns:** `slug` (unique, also the route key), `name`, `url`, `color` (7 characters), `position` (unsigned integer, default 0), `is_published` (default false, indexed with `position`); JSON `summary`, `industry`, `deliverables`, `solution`; nullable JSON `challenge`, `outcome`; `desktop_image`; nullable `mobile_image`, `before_image`. JSON shape: `{"lv": "...", "en": "..."}`.

- [ ] **Step 1: Write the failing tests**

```php
it('lists published projects in order', function () {
    Project::factory()->create(['name' => 'Second', 'position' => 2]);
    Project::factory()->create(['name' => 'First', 'position' => 1]);
    Project::factory()->unpublished()->create(['position' => 0]);

    expect(Project::published()->pluck('name')->all())->toBe(['First', 'Second']);
});

it('returns text in the page language and null when it is blank', function () {
    $project = Project::factory()->create(['summary' => ['lv' => 'Latviski', 'en' => 'English'], 'outcome' => ['lv' => '', 'en' => null]]);

    app()->setLocale('lv');

    expect($project->text('summary'))->toBe('Latviski')
        ->and($project->text('summary', 'en'))->toBe('English')
        ->and($project->text('outcome'))->toBeNull();
});
```

```php
it('loads the six projects with their images', function () {
    Storage::fake('public');

    $this->artisan('projects:import')->assertSuccessful();

    expect(Project::published()->pluck('slug')->all())->toBe([
        'skin-profile', 'hike-your-mind', 'vingrosanas-studija', 'siguldas-skati', 'modern-house', 'storex',
    ]);
    Project::all()->each(function (Project $project) {
        Storage::disk('public')->assertExists(array_filter([$project->desktop_image, $project->mobile_image, $project->before_image]));
        foreach (['summary', 'industry', 'deliverables', 'solution'] as $field) {
            expect($project->text($field, 'lv'))->not->toBeNull()->and($project->text($field, 'en'))->not->toBeNull();
        }
    });
});

it('keeps edits and adds no duplicates when run again', function () {
    Storage::fake('public');
    $this->artisan('projects:import');
    Project::firstWhere('slug', 'storex')->update(['name' => 'Edited']);

    $this->artisan('projects:import')->assertSuccessful();

    expect(Project::count())->toBe(6)->and(Project::firstWhere('slug', 'storex')->name)->toBe('Edited');
});
```

- [ ] **Step 2: Run** `php artisan test --compact --filter='ProjectTest|ImportProjectsTest'`. Expected: FAIL.

- [ ] **Step 3: Implement the model, migration and factory.** `imageUrl()` uses `asset('storage/...')`, not `Storage::url()`, because `APP_URL` is `localhost:8000` while the local site runs on `sl-media.test`.

- [ ] **Step 4: Capture the images.** Use headless Chrome at 2x scale, hide cookie banners, and wait until lazy images have loaded (Hike Your Mind needs about 9 seconds). Desktop is 1440 wide and up to 3600 tall, saved 1600px wide, because hovering scrolls through it; the first 900px must look right on their own. Mobile is 390×844, saved 780px wide; "before" is 1440×900, saved 1600px wide. Convert with `cwebp -q 80`, and keep desktop under 600 KB and the others under 200 KB. Modern House scrolls inside its own container, so capture its screens one by one with real wheel events and stack them. Every project gets desktop and mobile. Look at each image before using it.

  "Before" images: Skin Profile from `https://web.archive.org/web/20251115if_/https://skinprofile.lv/`, Hike Your Mind from `https://2cf0ce-3.myshopify.com/`. The other four have none.

- [ ] **Step 5: Write `database/data/projects.php`** with these values, plus a faithful English version of each text. Leave `challenge` and `outcome` null; Linards supplies them later.

| slug / name / url / color | summary | industry | deliverables | solution |
|---|---|---|---|---|
| `skin-profile` / Skin Profile / https://skinprofile.lv / `#63382a` | Dermatoloģijas un estētiskās medicīnas centrs Siguldā. Pakalpojumi un interneta veikals vienā lapā. | Estētiskā medicīna | Mājaslapa un Shopify veikals | Pakalpojumi, komanda un interneta veikals tagad ir vienā lapā, latviešu un angļu valodā. Veikals darbojas uz Shopify ar individuāli izstrādātu dizaina tēmu. |
| `hike-your-mind` / Hike Your Mind / https://hikeyourmind.com / `#9c5524` | Pārgājieni Latvijā, Itālijā un Portugālē. Maršruti un veikals latviešu un angļu valodā. | Tūrisms | Mājaslapa un Shopify veikals | Maršruti, stāsts, atsauksmes un pārgājienu veikals vienā lapā, latviešu un angļu valodā. Shopify tēma izstrādāta tieši šim zīmolam. |
| `vingrosanas-studija` / Vingrošanas Studija / https://vingrosanasstudija.lv / `#2f6787` | Grupu un individuālās nodarbības Siguldā ar pieteikšanos tiešsaistē. | Sports un veselība | Mājaslapa ar pieteikšanos | Nodarbības, cenas un treneri ir pārskatāmi vienuviet, un klienti nodarbībām piesakās paši. |
| `siguldas-skati` / Siguldas Skati / https://siguldasskati.lv / `#2c3a22` | Dizaina brīvdienu mājas Siguldā ar rezervāciju. | Naktsmītnes | Mājaslapa ar rezervāciju | Katrai brīvdienu mājai, saunai un džakuzi ir sava vieta lapā ar galeriju un rezervāciju. Lapa ir latviešu un angļu valodā. |
| `modern-house` / Modern House / https://modern-house.lv / `#24507f` | Moduļu un koka karkasa māju ražotājs. Lapa četrās valodās. | Būvniecība | Mājaslapa ar katalogiem | Māju, moduļu un mēbeļu katalogi ar konsultācijas pieteikumu, latviešu, angļu, zviedru un norvēģu valodā. |
| `storex` / Storex / https://storex.lv / `#b81c24` | Tenta angāri uzņēmumiem. Produktu katalogs četrās valodās. | Ražošana un tirdzniecība | Mājaslapa ar produktu katalogu | Produktu katalogs, cenrādis un biežāk uzdotie jautājumi latviešu, angļu, čehu un slovāku valodā. |

- [ ] **Step 6: Implement `projects:import`.** For each entry whose slug is not in the database, copy its images to `projects/{slug}/` on the `public` disk, then create it as published with `position` set by file order. Existing slugs are skipped untouched. Print one line per project.

- [ ] **Step 7: Run** the same tests (expected: PASS), then `php artisan migrate && php artisan projects:import` (expected: six projects imported).

- [ ] **Step 8: Commit** `feat: add projects and import the first six`

---

### Task 3: Project blocks and the "Darbi" page

**Files:**
- Create: `app/Http/Controllers/ProjectController.php`, `resources/views/components/site/{project-block,project-blocks}.blade.php`, `resources/views/site/projects/index.blade.php`
- Modify: `routes/web.php`, `lang/{lv,en}/site.php`
- Test: `tests/Feature/Site/ProjectIndexTest.php`

**Interfaces:**
- Consumes: `Project::published()`, `text()`, `imageUrl()`, `LocalizedUrl::to()`
- Produces: routes `projects.index` (`/darbi`, `/en/work`) and `projects.show` (`/darbi/{project}`, `/en/work/{project}`, page built in Task 4)
- Produces: `<x-site.project-blocks :projects="$projects" />`. Each block carries `data-project="{slug}"`, plus `data-wide` when full width.

- [ ] **Step 1: Write the failing tests**

```php
it('shows published projects and hides unpublished ones', function () {
    Project::factory()->create(['name' => 'Redzams']);
    Project::factory()->unpublished()->create(['name' => 'Melnraksts']);

    $this->get('/darbi')->assertOk()->assertSee('Redzams')->assertDontSee('Melnraksts');
});

it('leaves no gap in the grid', function (int $projects, int $wide) {
    Project::factory()->count($projects)->create();

    expect(substr_count($this->get('/en/work')->assertOk()->getContent(), 'data-wide'))->toBe($wide);
})->with([[1, 1], [2, 2], [3, 1], [4, 2], [5, 1]]);
```

- [ ] **Step 2: Run** `php artisan test --compact --filter=ProjectIndexTest`. Expected: FAIL.
- [ ] **Step 3: Implement `ProjectController::index(): View`** and the two components. The first block is full width, the rest pair up, and the last is full width when it has no partner. The colour goes in an inline `--project` custom property that the Tailwind classes read. Screenshots sit in a 1440:900 `.frame`, load lazily, and get the settle and hover-scroll animations. Each block's frame and name carry `view-transition-name: shot-{slug}` and `name-{slug}`.
- [ ] **Step 4: Run** the same tests. Expected: PASS.
- [ ] **Step 5: Commit** `feat: add project listing`

---

### Task 4: Project page and before/after slider

**Files:**
- Create: `resources/views/components/site/before-after.blade.php`, `resources/views/site/projects/show.blade.php`, `resources/js/before-after.js`
- Modify: `app/Http/Controllers/ProjectController.php`, `resources/js/app.js`, `lang/{lv,en}/site.php`
- Test: `tests/Feature/Site/ProjectPageTest.php`

**Interfaces:**
- Consumes: `Project::next()`, `host()`, `text()`, `imageUrl()`
- Produces: `<x-site.before-after :project="$project" />`, whose root element has `data-before-after`

- [ ] **Step 1: Write the failing tests**

```php
it('shows the project in both languages', function () {
    $project = Project::factory()->create(['slug' => 'piemers', 'summary' => ['lv' => 'Kopsavilkums', 'en' => 'Summary']]);

    $this->get('/darbi/piemers')->assertOk()->assertSee('Kopsavilkums')->assertSee(url('/en/work/piemers'));
    $this->get('/en/work/piemers')->assertOk()->assertSee('Summary')->assertSee(url('/darbi/piemers'));
});

it('returns 404 for an unpublished project', function () {
    Project::factory()->unpublished()->create(['slug' => 'melnraksts']);

    $this->get('/darbi/melnraksts')->assertNotFound();
});

it('leaves out sections that have no content', function () {
    Project::factory()->withoutOptionalContent()->create(['slug' => 'iss']);

    $this->get('/darbi/iss')->assertOk()
        ->assertDontSee('Kas bija jārisina')->assertDontSee('Kas mainījās')
        ->assertDontSee('data-before-after', false)->assertDontSee('Tikpat ērta telefonā');
});

it('links to the next project only when there is another one', function () {
    $project = Project::factory()->create(['position' => 1]);
    $this->get("/darbi/{$project->slug}")->assertDontSee('Nākamais projekts');

    Project::factory()->create(['position' => 2]);
    $this->get("/darbi/{$project->slug}")->assertSee('Nākamais projekts');
});
```

- [ ] **Step 2: Run** `php artisan test --compact --filter=ProjectPageTest`. Expected: FAIL.
- [ ] **Step 3: Implement `ProjectController::show(Project $project): View`** (404 unless published) and the page, in the mockup's section order. Facts are industry and deliverables only.
- [ ] **Step 4: Implement the slider.** It is a native range input laid over two images, with a translated label and a handle showing the logo's "x" (crop x 1928–2385, y 2317–2888 of the original into `public/logo-x.png`, 120px wide). Without JavaScript only the new image shows. `before-after.js` marks each root `data-ready`, which reveals the old image, handle and Pirms/Pēc labels, and keeps `--split` in step with the input. On the homepage only, an `intro` prop plays the one-time reveal, which stops for good as soon as the visitor touches the slider. The page's main screenshot and heading carry the same `shot-{slug}` and `name-{slug}` transition names as the blocks.
- [ ] **Step 5: Run** `npm run build` and the same tests. Expected: PASS.
- [ ] **Step 6: Commit** `feat: add project pages with before and after slider`

---

### Task 5: Homepage

**Files:**
- Create: `app/Http/Controllers/HomeController.php`
- Modify: `resources/views/site/home.blade.php`, `routes/web.php`, `lang/{lv,en}/site.php`
- Test: `tests/Feature/Site/HomePageTest.php`

**Interfaces:**
- Consumes: `<x-site.before-after>`, `<x-site.project-blocks>`, `Project::published()`
- Produces: sections with ids `work` and `services`

- [ ] **Step 1: Write the failing tests**

```php
it('opens with the first project and lists the next five', function () {
    Project::factory()->count(7)->sequence(fn ($sequence) => ['position' => $sequence->index, 'name' => "Projekts {$sequence->index}"])->create();

    $this->get('/')->assertOk()
        ->assertSee('data-before-after', false)
        ->assertSeeInOrder(['Projekts 0', 'Projekts 1', 'Projekts 5'])
        ->assertDontSee('Projekts 6')
        ->assertSee('Visi darbi');
});

it('opens with a plain screenshot when the first project has no old version', function () {
    $project = Project::factory()->create(['before_image' => null]);

    $this->get('/')->assertOk()->assertDontSee('data-before-after', false)->assertSee($project->imageUrl('desktop'));
});

it('works before any project is loaded', function () {
    $this->get('/')->assertOk()->assertSee('Jūsu uzņēmums ir izaudzis')->assertDontSee('Uzņēmumi, kuru lapas jau ir jaunas');
});
```

- [ ] **Step 2: Run** `php artisan test --compact --filter=HomePageTest`. Expected: FAIL.
- [ ] **Step 3: Implement `HomeController::__invoke(): View`** and the page. Six projects at most: the first opens the page, the rest go to the blocks. "Visi darbi" shows only when more than six are published. Services heading: "Viss jūsu mājaslapai vienuviet".
- [ ] **Step 4: Run** the same tests. Expected: PASS.
- [ ] **Step 5: Commit** `feat: add new homepage`

---

### Task 6: Free website review form

**Files:**
- Create: `app/Livewire/ReviewRequestForm.php`, `resources/views/livewire/review-request-form.blade.php`, `app/Rules/EmailOrPhone.php`, `resources/views/components/site/contact.blade.php`, migration `add_website_to_contact_us_messages_table`
- Modify: `app/Mail/ContactUsMessageSent.php`, `resources/views/mail/contact-us-message-sent.blade.php`, `resources/views/components/layouts/main.blade.php`, `lang/{lv,en}/site.php`
- Delete: `app/Livewire/{ContactUs,Introduction}.php`, `resources/views/livewire/{contact-us,introduction}.blade.php`, `resources/views/components/{success,error}-message.blade.php`
- Test: `tests/Feature/Site/ReviewRequestFormTest.php`

**Interfaces:**
- Produces: `<x-site.contact />` (id `contact`), rendered by the layout above the footer on every public page

**Migration:** add nullable `website`; make `customer_name`, `company_name`, `email`, `phone` and `question` nullable, keeping their types. `down()` drops `website` only, since rows with nulls can't go back.

- [ ] **Step 1: Write the failing tests.** `beforeEach` runs `Mail::fake()` and turns the honeypot off through its config.

```php
it('saves and emails a request', function (string $contact, ?string $email, ?string $phone) {
    Livewire::test(ReviewRequestForm::class)
        ->set('website', 'jusulapa.lv')->set('contact', $contact)->set('message', 'Gribu jaunu lapu')->set('terms', true)
        ->call('submit')
        ->assertHasNoErrors()->assertSet('sent', true);

    $this->assertDatabaseHas('contact_us_messages', [
        'website' => 'jusulapa.lv', 'email' => $email, 'phone' => $phone, 'question' => 'Gribu jaunu lapu', 'terms' => true,
    ]);
    Mail::assertSent(ContactUsMessageSent::class, 'linards@slmedia.lv');
})->with([
    ['anna@example.lv', 'anna@example.lv', null],
    ['28324128', null, '28324128'],
    [' +371 28 324 128 ', null, '+371 28 324 128'],
    ['(+371) 28324128', null, '(+371) 28324128'],
]);

it('rejects something that is neither an email nor a phone number', function (string $contact) {
    Livewire::test(ReviewRequestForm::class)->set('contact', $contact)->set('terms', true)->call('submit')->assertHasErrors('contact');

    $this->assertDatabaseEmpty('contact_us_messages');
    Mail::assertNothingSent();
})->with(['', 'anna@', 'Anna', '123']);

it('requires consent', function () {
    Livewire::test(ReviewRequestForm::class)->set('contact', '28324128')->call('submit')->assertHasErrors('terms');
});

it('accepts a request without a website or message', function () {
    Livewire::test(ReviewRequestForm::class)->set('contact', '28324128')->set('terms', true)->call('submit')->assertSet('sent', true);
});

it('still reports success when the email cannot be sent', function () {
    Exceptions::fake();
    Mail::shouldReceive('to->send')->andThrow(new RuntimeException('Mail server down'));

    Livewire::test(ReviewRequestForm::class)->set('contact', '28324128')->set('terms', true)->call('submit')->assertSet('sent', true);

    $this->assertDatabaseCount('contact_us_messages', 1);
    Exceptions::assertReported(RuntimeException::class);
});

it('shows errors in the language of the page', function () {
    app()->setLocale('lv');

    Livewire::test(ReviewRequestForm::class)->call('submit')->assertSee('Norādiet e-pastu vai tālruni');
});

it('lets Linards reply straight to the customer', function () {
    Livewire::test(ReviewRequestForm::class)->set('contact', 'anna@example.lv')->set('terms', true)->call('submit');

    Mail::assertSent(ContactUsMessageSent::class, fn (ContactUsMessageSent $mail) => $mail->hasReplyTo('anna@example.lv'));
});
```

- [ ] **Step 2: Run** `php artisan test --compact --filter=ReviewRequestFormTest`. Expected: FAIL.
- [ ] **Step 3: Implement the migration and `EmailOrPhone`.** With "@", the value must be a valid email. Otherwise it may contain only digits, spaces, `+`, `-` and brackets, with 8 to 15 digits.
- [ ] **Step 4: Implement `ReviewRequestForm::submit(): void`** with public properties `string $website`, `$contact`, `$message`, `bool $terms`, `$sent` and `HoneypotData $extraFields`. Trim text first and store blanks as null. Limits: `website` 255, `message` 1000. Only the sending is wrapped in try/catch, with `report()`. On success the thank-you text replaces the form. Every field has a visible label.
- [ ] **Step 5: Update the email.** List only the filled fields, with Latvian labels, and escape every value.
- [ ] **Step 6: Run** `php artisan test --compact`. Expected: PASS.
- [ ] **Step 7: Commit** `feat: replace contact form with free website review`

---

### Task 7: Remaining pages, share image and final check

**Files:**
- Create: `resources/views/site/about.blade.php`, `resources/views/site/privacy/{lv,en}.blade.php`, `public/images/og-image.jpg`
- Modify: `routes/web.php`, `resources/js/app.js`, `lang/{lv,en}/site.php`
- Test: `tests/Feature/Site/StaticPagesTest.php`

- [ ] **Step 1: Write the failing tests**

```php
it('shows the privacy policy in both languages', function () {
    $this->get('/privatuma-politika')->assertOk()->assertSee('Privātuma politika');
    $this->get('/en/privacy-policy')->assertOk()->assertSee('Privacy policy');
});

it('keeps the about page hidden until it is published', function () {
    $this->get('/par-mums')->assertNotFound();

    config(['site.about_published' => true]);

    $this->get('/par-mums')->assertOk();
    $this->get('/en/about')->assertOk();
    $this->get('/')->assertSee('Par mums');
});

it('never mentions the design partner', function (string $url) {
    Storage::fake('public');
    $this->artisan('projects:import');

    $this->get($url)->assertOk()->assertDontSee('simple design', false)->assertDontSee('SIMPLE DESIGN', false);
})->with(['/', '/en', '/darbi', '/darbi/skin-profile', '/en/work/hike-your-mind']);
```

- [ ] **Step 2: Run** `php artisan test --compact --filter=StaticPagesTest`. Expected: FAIL.
- [ ] **Step 3: Implement the pages.** The about page has a title only, until Linards sends the text. The privacy draft covers: who runs the site (from `config/site.php`), what the form collects, that it is used only to answer the enquiry, that it is stored on the site's server and sent by email, which cookies the site sets (check the actual response), how to ask for deletion, and the right to complain to Datu valsts inspekcija. Where a fact isn't known, such as how long enquiries are kept, leave a Blade comment and list it for Linards; don't guess.
- [ ] **Step 4: Make `og-image.jpg`,** 1200×630: the logo and "Jūsu uzņēmums ir izaudzis. Mājaslapa vēl nē." in black on white.
- [ ] **Step 5: Clean up.** Remove the `animate.css` import from `app.js`. Leave the package in `package.json`, and tell Linards it can be uninstalled.
- [ ] **Step 6: Run** `vendor/bin/pint --dirty --format agent && npm run build && php artisan test --compact`. Expected: all pass.
- [ ] **Step 7: Check in a real browser** on `https://sl-media.test`, for the homepage, Darbi, one project and the 404, in both languages, at 360, 768 and 1440px. Look for sideways scrolling, clipped text and wrong Latvian letters. Check Safari and Firefox too, if they are installed. Use the slider and form with the keyboard only, then repeat with reduced motion and with JavaScript off. Send one real test enquiry. Compare with the mockups and fix differences.
- [ ] **Step 8: Commit** `feat: add privacy and about pages, share image`

---

## Launch checklist (only after Linards says so)

1. Linards reads the Latvian text and approves the privacy policy.
2. Back up the production database.
3. Merge `redesign` into `main`; Forge deploys. Confirm the deploy ran the migrations.
4. On the server, run `php artisan storage:link` and `php artisan projects:import` once.
5. Check both homepages, one project page and one real enquiry on slmedia.lv.
