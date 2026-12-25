<?php

use App\Livewire\Projects\Edit;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

beforeEach(function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());
});

function projectTexts(): array
{
    return [
        'summary' => ['lv' => 'Kopsavilkums', 'en' => 'Summary'],
        'industry' => ['lv' => 'Tūrisms', 'en' => 'Travel'],
        'deliverables' => ['lv' => 'Mājaslapa', 'en' => 'Website'],
        'solution' => ['lv' => 'Risinājums', 'en' => 'Solution'],
    ];
}

function newProjectForm(): Testable
{
    return Livewire::test(Edit::class)
        ->set('name', 'Jauns Projekts')
        ->set('url', 'https://jauns.lv')
        ->set('color', '#2f6787');
}

/**
 * Create a project whose images exist on the disk.
 */
function projectWithImages(array $attributes = []): Project
{
    $project = Project::factory()->create($attributes);

    foreach (['desktop', 'mobile', 'before'] as $variant) {
        Storage::disk('public')->put($project->getAttribute("{$variant}_image"), $variant);
    }

    return $project;
}

it('saves an unfinished project as a draft that only logged-in users can see', function () {
    newProjectForm()->call('save')->assertHasNoErrors();

    $project = Project::sole();

    expect($project)->is_published->toBeFalse()->slug->toBe('jauns-projekts');
    $this->get('/darbi/jauns-projekts')->assertOk()->assertSee('Jauns Projekts');
    $this->get('/en/work/jauns-projekts')->assertOk();

    auth()->logout();

    $this->get('/darbi/jauns-projekts')->assertNotFound();
    $this->get('/darbi')->assertDontSee('Jauns Projekts');
    $this->get('/sitemap.xml')->assertDontSee('jauns-projekts');
});

it('publishes a finished project after the others, with smaller WebP images', function () {
    Project::factory()->create(['position' => 4]);

    newProjectForm()
        ->set('texts', projectTexts())
        ->set('technologies', ['Laravel'])
        ->set('uploads.desktop', UploadedFile::fake()->image('desktop.png', 2000, 6000))
        ->set('uploads.mobile', UploadedFile::fake()->image('mobile.jpg', 1170, 3000))
        ->set('uploads.before', UploadedFile::fake()->image('before.png', 1440, 900))
        ->call('publish')
        ->assertHasNoErrors();

    $project = Project::firstWhere('slug', 'jauns-projekts');
    $size = fn (string $path): array => array_slice(getimagesize(Storage::disk('public')->path($path)), 0, 2);

    expect($project)
        ->is_published->toBeTrue()
        ->position->toBe(5)
        ->technologies->toBe(['Laravel'])
        ->summary->toBe(['lv' => 'Kopsavilkums', 'en' => 'Summary'])
        ->desktop_image->toEndWith('.webp')
        ->and($size($project->desktop_image))->toBe([1600, 4000])
        ->and($size($project->mobile_image))->toBe([780, 1688])
        ->and($size($project->before_image))->toBe([1440, 900]);

    auth()->logout();
    $this->get('/darbi/jauns-projekts')->assertOk()->assertSee($project->previewUrl(1600));
});

it('does not publish an unfinished project', function (string $missing) {
    $form = newProjectForm()
        ->set('texts', projectTexts())
        ->set('uploads.desktop', UploadedFile::fake()->image('desktop.png', 1600, 1000))
        ->set($missing, $missing === 'uploads.desktop' ? null : ' ')
        ->call('publish')
        ->assertHasErrors([$missing]);

    expect(Project::count())->toBe(0);

    if (str_starts_with($missing, 'texts.')) {
        $form->assertSet('language', str($missing)->afterLast('.')->toString());
    }
})->with([
    'texts.summary.lv', 'texts.summary.en', 'texts.industry.lv', 'texts.industry.en',
    'texts.deliverables.lv', 'texts.deliverables.en', 'texts.solution.lv', 'texts.solution.en',
    'uploads.desktop',
]);

it('keeps a published project complete', function () {
    $project = projectWithImages();

    Livewire::test(Edit::class, ['project' => $project])
        ->set('texts.summary.en', '')
        ->call('save')
        ->assertHasErrors(['texts.summary.en']);

    expect($project->refresh()->text('summary', 'en'))->not->toBeNull();
});

it('edits a project without touching what the form does not show', function () {
    $project = projectWithImages(['name' => 'Storex', 'slug' => 'storex', 'position' => 3]);
    $before = $project->only(['slug', 'position', 'challenge', 'outcome', 'desktop_image', 'mobile_image', 'before_image', 'is_published']);

    Livewire::test(Edit::class, ['project' => $project])
        ->assertSet('name', 'Storex')
        ->assertSet('url', $project->url)
        ->assertSet('texts.solution.lv', $project->solution['lv'])
        ->assertSet('technologies', ['Laravel', 'Tailwind CSS'])
        ->set('texts.solution.lv', 'Jauns teksts')
        ->call('save')
        ->assertHasNoErrors();

    expect($project->refresh()->solution['lv'])->toBe('Jauns teksts')
        ->and($project->only(array_keys($before)))->toBe($before);
});

it('gives a replaced image a new address and removes the old file', function () {
    $project = projectWithImages();
    $old = $project->desktop_image;

    Livewire::test(Edit::class, ['project' => $project])
        ->set('uploads.desktop', UploadedFile::fake()->image('new.png', 1600, 1000))
        ->call('save')
        ->assertHasNoErrors();

    expect($project->refresh()->desktop_image)->not->toBe($old);
    Storage::disk('public')->assertExists([$project->desktop_image, $project->mobile_image, $project->before_image])->assertMissing($old);
});

it('deletes the uploaded original once the project is saved', function () {
    $form = newProjectForm()->set('uploads.desktop', UploadedFile::fake()->image('desktop.png', 1600, 1000));
    $upload = $form->get('uploads.desktop');

    $form->set('name', '')->call('save')->assertHasErrors(['name']);
    expect($upload->exists())->toBeTrue();

    $form->set('name', 'Jauns Projekts')->call('save')->assertHasNoErrors();
    expect($upload->exists())->toBeFalse();
    Storage::disk('public')->assertExists(Project::sole()->desktop_image);
});

it('removes an optional image only when the project is saved', function () {
    $project = projectWithImages();
    $old = $project->before_image;

    $form = Livewire::test(Edit::class, ['project' => $project])->call('removeImage', 'before');
    Storage::disk('public')->assertExists($old);

    $form->call('save')->assertHasNoErrors();

    expect($project->refresh()->before_image)->toBeNull();
    Storage::disk('public')->assertMissing($old);
});

it('rejects values that would break the site', function (string $field, mixed $value) {
    newProjectForm()->set($field, $value)->call('save')->assertHasErrors([$field]);

    expect(Project::count())->toBe(0);
})->with([
    'no name' => ['name', ' '],
    'a script as the address' => ['url', 'javascript:alert(1)'],
    'an address without https' => ['url', 'jauns.lv'],
    'an invalid colour' => ['color', 'red; background: url(x)'],
    'an unknown service' => ['service', 'seo'],
]);

it('rejects files that are not usable images', function (UploadedFile $file) {
    newProjectForm()
        ->set('uploads.desktop', $file)
        ->assertHasErrors(['uploads.desktop'])
        ->assertSet('uploads.desktop', null);
})->with([
    'a document' => fn () => UploadedFile::fake()->create('desktop.pdf', 10, 'application/pdf'),
    'a drawing that can hold scripts' => fn () => UploadedFile::fake()->createWithContent('desktop.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>'),
    'a file over 10 MB' => fn () => UploadedFile::fake()->image('desktop.png')->size(10241),
    'an image too wide to process' => fn () => UploadedFile::fake()->image('desktop.png', 4001, 10),
]);

it('takes the page address from the name until the project is published', function () {
    $draft = Project::factory()->unpublished()->create(['name' => 'Darba nosaukums', 'slug' => 'darba-nosaukums']);

    Livewire::test(Edit::class, ['project' => $draft])->set('name', 'Īstais Nosaukums')->call('save');

    expect($draft->refresh()->slug)->toBe('istais-nosaukums');
});

it('keeps the page address after publishing, even when the project is hidden again', function () {
    $project = Project::factory()->create(['name' => 'Storex', 'slug' => 'storex']);

    Livewire::test(Edit::class, ['project' => $project])
        ->call('unpublish')
        ->set('name', 'Storex Noliktavas')
        ->call('save')
        ->assertHasNoErrors();

    expect($project->refresh())->slug->toBe('storex')->is_published->toBeFalse()->name->toBe('Storex Noliktavas');
});

it('gives projects with the same name different addresses', function () {
    Project::factory()->create(['slug' => 'jauns-projekts']);

    newProjectForm()->call('save');

    expect(Project::latest('id')->first()->slug)->toBe('jauns-projekts-2');
});

it('shows the project on the chosen service page', function () {
    $project = Project::factory()->create(['service' => null]);

    Livewire::test(Edit::class, ['project' => $project])->set('service', 'shopify')->call('save')->assertHasNoErrors();

    $this->get('/shopify-veikalu-izstrade')->assertSee("data-project=\"{$project->slug}\"", false);
    $this->get('/rezervaciju-sistemu-izstrade')->assertDontSee("data-project=\"{$project->slug}\"", false);
});

it('adds a new technology once', function () {
    newProjectForm()
        ->set('newTechnology', ' Vue ')->call('addTechnology')
        ->set('newTechnology', 'Vue')->call('addTechnology')
        ->assertSet('technologies', ['Vue'])
        ->assertSet('newTechnology', '');
});

it('deletes a project with its images and leaves the others', function () {
    $kept = projectWithImages();
    $project = projectWithImages();

    Livewire::test(Edit::class, ['project' => $project])->call('delete')->assertRedirect('/dashboard');

    expect(Project::pluck('id')->all())->toBe([$kept->id]);
    Storage::disk('public')->assertMissing([$project->desktop_image, $project->mobile_image, $project->before_image])->assertExists($kept->desktop_image);
});
