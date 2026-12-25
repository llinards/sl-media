<?php

use App\Livewire\Projects\Edit;
use App\Models\Project;
use App\Models\User;
use App\Support\ProjectImage;
use Aws\CommandInterface;
use Aws\Result;
use Aws\S3\Exception\S3Exception;
use GuzzleHttp\Promise\Create;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Utils;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Livewire;

beforeEach(fn () => Storage::fake('public'));

/**
 * @return list<string>
 */
function smallerVersions(string $path): array
{
    return array_map(fn (int $width): string => str_replace('.webp', "-{$width}.webp", $path), [800, 1200, 1600]);
}

it('makes smaller versions of the top of a computer screenshot', function () {
    $path = ProjectImage::store(UploadedFile::fake()->image('desktop.png', 2000, 6000), 'desktop');

    $sizes = array_map(fn (string $path): array => array_slice(getimagesize(Storage::disk('public')->path($path)), 0, 2), smallerVersions($path));

    expect($sizes)->toBe([[800, 500], [1200, 750], [1600, 1000]]);
});

it('makes them for the screenshots that are already stored', function () {
    Storage::disk('public')->putFileAs('projects/storex', UploadedFile::fake()->image('desktop.webp', 1600, 4000), 'desktop.webp');
    Project::factory()->create(['desktop_image' => 'projects/storex/desktop.webp']);
    Project::factory()->create(['desktop_image' => 'projects/missing.webp']);
    Project::factory()->unpublished()->create(['desktop_image' => null]);

    (require database_path('migrations/2026_12_23_221006_make_smaller_versions_of_project_images.php'))->up();

    Storage::disk('public')->assertExists(smallerVersions('projects/storex/desktop.webp'));
});

it('removes them together with the screenshot', function (string $action) {
    $path = ProjectImage::store(UploadedFile::fake()->image('desktop.png', 1600, 1000), 'desktop');
    $project = Project::factory()->withoutOptionalContent()->create(['desktop_image' => $path]);
    Storage::disk('public')->assertExists(smallerVersions($path));
    $form = Livewire::actingAs(User::factory()->create())->test(Edit::class, ['project' => $project]);

    match ($action) {
        'delete the project' => $form->call('delete'),
        'replace the screenshot' => $form->set('uploads.desktop', UploadedFile::fake()->image('new.png', 1600, 1000))->call('save')->assertHasNoErrors(),
    };

    Storage::disk('public')->assertMissing([$path, ...smallerVersions($path)]);
})->with(['delete the project', 'replace the screenshot']);

it('shows visitors the smaller versions', function (string $address) {
    Project::factory()->create(['slug' => 'storex', 'desktop_image' => 'projects/storex.webp']);

    $this->get($address)->assertOk()
        ->assertSee(url('/storage/projects/storex-800.webp').' 800w', false)
        ->assertSee(url('/storage/projects/storex-1200.webp').' 1200w', false);
})->with(['/', '/darbi', '/darbi/storex']);

it('stores images in a bucket that refuses files with their own visibility, like the ones on Laravel Cloud', function () {
    $files = [];
    Storage::forgetDisk('public');
    config(['filesystems.disks.public' => [
        'driver' => 's3', 'key' => 'key', 'secret' => 'secret', 'region' => 'auto', 'bucket' => 'images', 'retries' => 0,
        'handler' => function (CommandInterface $command) use (&$files): PromiseInterface {
            if ($command['ACL'] === 'public-read') {
                return Create::rejectionFor(new S3Exception('Not implemented', $command, ['code' => 'NotImplemented']));
            }

            if ($command->getName() === 'PutObject') {
                $files[$command['Key']] = (string) $command['Body'];
            }

            return Create::promiseFor(new Result(['Body' => Utils::streamFor($files[$command['Key']])]));
        },
    ]]);

    $path = ProjectImage::store(UploadedFile::fake()->image('desktop.png', 1600, 1000), 'desktop');

    expect(array_keys($files))->toBe([$path, ...smallerVersions($path)]);
});

it('reads an uploaded screenshot from the bucket, where Laravel Cloud keeps it until the project is saved', function () {
    config(['filesystems.disks.uploads' => [
        'driver' => 's3', 'key' => 'key', 'secret' => 'secret', 'region' => 'auto', 'bucket' => 'uploads', 'retries' => 0,
        'handler' => fn (CommandInterface $command): PromiseInterface => Create::promiseFor(new Result([
            'Body' => Utils::streamFor(UploadedFile::fake()->image('desktop.png', 1600, 1000)->getContent()),
        ])),
    ]]);

    $path = ProjectImage::store(new TemporaryUploadedFile('desktop.png', 'uploads'), 'desktop');

    Storage::disk('public')->assertExists([$path, ...smallerVersions($path)]);
});

it('shows visitors the images from the bucket when there is one', function () {
    config(['filesystems.disks.public.url' => 'https://images.example.com']);
    Storage::forgetDisk('public');
    Project::factory()->create([
        'slug' => 'storex', 'desktop_image' => 'projects/desktop.webp', 'mobile_image' => 'projects/mobile.webp', 'before_image' => 'projects/before.webp',
    ]);

    $this->get('/darbi/storex')->assertOk()
        ->assertSee('https://images.example.com/projects/desktop-800.webp 800w', false)
        ->assertSee('https://images.example.com/projects/mobile.webp')
        ->assertSee('https://images.example.com/projects/before.webp')
        ->assertDontSee('/storage/projects');
});

it('keeps the images on the address the visitor uses when there is no bucket', function () {
    Storage::forgetDisk('public');
    Project::factory()->create(['slug' => 'storex', 'desktop_image' => 'projects/desktop.webp']);

    $this->get('https://www.slmedia.lv/darbi/storex')->assertOk()
        ->assertSee('https://www.slmedia.lv/storage/projects/desktop-800.webp 800w', false);
});
