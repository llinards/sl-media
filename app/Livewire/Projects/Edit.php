<?php

namespace App\Livewire\Projects;

use App\Models\Project;
use App\Support\ProjectImage;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public const array LANGUAGES = ['lv' => 'Latvian', 'en' => 'English'];

    private const array TEXTS = [
        'summary' => 'summary',
        'industry' => 'industry',
        'deliverables' => 'project type',
        'solution' => 'text about what was done',
    ];

    private const array IMAGES = [
        'desktop' => 'computer screenshot',
        'mobile' => 'phone screenshot',
        'before' => 'old website',
    ];

    #[Locked]
    public ?Project $project = null;

    public string $name = '';

    public string $url = '';

    public string $color = '';

    public string $service = '';

    /** @var list<string> */
    public array $technologies = [];

    public string $newTechnology = '';

    /** @var array<string, array{lv: string, en: string}> */
    public array $texts = [];

    /** The language tab that is open. */
    public string $language = 'lv';

    /** @var array<string, ?TemporaryUploadedFile> */
    public array $uploads = ['desktop' => null, 'mobile' => null, 'before' => null];

    /**
     * The stored images the project keeps when it is saved.
     *
     * @var array<string, ?string>
     */
    #[Locked]
    public array $images = ['desktop' => null, 'mobile' => null, 'before' => null];

    /**
     * Fill the form with the project, or leave it empty for a new one.
     */
    public function mount(?Project $project = null): void
    {
        $this->texts = array_map(fn (): array => ['lv' => '', 'en' => ''], self::TEXTS);

        if (! $project?->exists) {
            $this->project = null;

            return;
        }

        $this->project = $project;
        $this->name = $project->name;
        $this->url = $project->url;
        $this->color = $project->color;
        $this->service = $project->service ?? '';
        $this->technologies = $project->technologies ?? [];

        foreach (array_keys(self::TEXTS) as $field) {
            foreach (array_keys(self::LANGUAGES) as $language) {
                $this->texts[$field][$language] = $project->text($field, $language) ?? '';
            }
        }

        foreach (array_keys(self::IMAGES) as $variant) {
            $this->images[$variant] = $project->getAttribute("{$variant}_image");
        }
    }

    /**
     * Stop showing a problem once its field has changed.
     */
    public function updated(string $property): void
    {
        $this->resetValidation($property);
    }

    /**
     * Check a chosen file right away, and let go of it when it cannot be used.
     */
    public function updatedUploads(mixed $file, string $variant): void
    {
        try {
            $this->validateOnly("uploads.{$variant}", $this->rules());
        } catch (ValidationException $exception) {
            $this->uploads[$variant] = null;

            throw $exception;
        }
    }

    public function addTechnology(): void
    {
        $technology = Str::squish($this->newTechnology);

        if ($technology !== '' && ! in_array($technology, $this->technologies, true)) {
            $this->technologies[] = $technology;
        }

        $this->newTechnology = '';
    }

    /**
     * Take an image out of the form. The stored file stays until the project is saved.
     */
    public function removeImage(string $variant): void
    {
        abort_unless(array_key_exists($variant, self::IMAGES), 404);

        if ($this->uploads[$variant] !== null) {
            $this->uploads[$variant] = null;
        } else {
            $this->images[$variant] = null;
        }
    }

    /**
     * Save the project as it is: a draft stays a draft, and a published project stays public.
     */
    public function save(): void
    {
        $this->store($this->project !== null && $this->project->is_published);
    }

    public function publish(): void
    {
        $this->store(true);
    }

    /**
     * Save the project and hide it from visitors.
     */
    public function unpublish(): void
    {
        $this->store(false);
    }

    /**
     * Remove the project together with its images.
     */
    public function delete(): void
    {
        abort_if($this->project === null, 404);

        $images = $this->storedImages($this->project);

        $this->project->delete();
        ProjectImage::delete($images);

        Flux::toast(variant: 'success', text: "{$this->project->name} is deleted.");

        $this->redirectRoute('dashboard', navigate: true);
    }

    public function render(): View
    {
        return view('livewire.projects.edit', [
            'services' => config('site.services'),
            'knownTechnologies' => Project::pluck('technologies')->flatten()->merge($this->technologies)->filter()->unique()->sort()->values(),
        ])->title($this->project === null ? 'New project' : $this->project->name);
    }

    private function store(bool $isPublished): void
    {
        $this->trimTexts();
        $this->validateProject($isPublished);

        $project = $this->project ?? new Project(['position' => (int) Project::max('position') + 1]);
        $oldImages = $project->exists ? $this->storedImages($project) : [];

        foreach (array_filter($this->uploads) as $variant => $file) {
            $this->images[$variant] = ProjectImage::store($file, $variant);
        }

        $project->fill([
            'name' => $this->name,
            'url' => $this->url,
            'color' => Str::lower($this->color),
            'service' => $this->service === '' ? null : $this->service,
            'technologies' => $this->technologies,
            'is_published' => $isPublished,
            ...$this->texts,
            ...array_combine(array_map(fn (string $variant): string => "{$variant}_image", array_keys($this->images)), $this->images),
        ]);

        // The address may be on Google or in someone's bookmarks once the project has been public.
        if (! $project->exists || $project->published_at === null) {
            $project->slug = $this->uniqueSlug();
            $project->published_at = $isPublished ? now() : null;
        }

        $project->save();

        ProjectImage::delete(array_values(array_diff($oldImages, $this->storedImages($project))));
        array_map(fn (TemporaryUploadedFile $file): bool => $file->delete(), array_filter($this->uploads));

        $isNew = $this->project === null;
        $this->project = $project;
        $this->reset('uploads');

        Flux::toast(variant: 'success', text: $isPublished ? 'Saved. Visitors can see this project.' : 'Saved as a draft. Only you can see it.');

        if ($isNew) {
            $this->redirectRoute('dashboard.projects.edit', $project, navigate: true);
        }
    }

    private function trimTexts(): void
    {
        $this->name = trim($this->name);
        $this->url = trim($this->url);
        $this->texts = array_map(fn (array $text): array => array_map(trim(...), $text), $this->texts);
    }

    /**
     * Validate the form, and point out what stopped it from being saved.
     */
    private function validateProject(bool $isPublished): void
    {
        try {
            $this->validate($this->rules($isPublished));
        } catch (ValidationException $exception) {
            $field = array_find(array_keys($exception->errors()), fn (string $field): bool => str_starts_with($field, 'texts.'));

            if ($field !== null) {
                $this->language = Str::afterLast($field, '.');
            }

            Flux::toast(variant: 'danger', text: 'Not saved. The list at the top shows what to check.');

            throw $exception;
        }
    }

    /**
     * A draft only needs a name, an address and a colour. A public project needs everything the site shows.
     *
     * @return array<string, list<mixed>>
     */
    protected function rules(bool $isPublished = false): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'url:http,https', 'max:255'],
            'color' => ['required', 'string', 'regex:/^#[0-9a-f]{6}$/i'],
            'service' => ['nullable', Rule::in(config('site.services'))],
            'technologies' => ['array', 'max:10'],
            'technologies.*' => ['string', 'max:50'],
        ];

        foreach (array_keys(self::TEXTS) as $field) {
            foreach (array_keys(self::LANGUAGES) as $language) {
                $rules["texts.{$field}.{$language}"] = [Rule::requiredIf($isPublished), 'nullable', 'string', 'max:2000'];
            }
        }

        foreach (array_keys(self::IMAGES) as $variant) {
            $rules["uploads.{$variant}"] = [
                Rule::requiredIf($isPublished && $variant === 'desktop' && $this->images['desktop'] === null),
                'nullable',
                'image',
                'mimes:png,jpg,jpeg,webp',
                'max:10240',
                'dimensions:max_width=4000,max_height=10000',
            ];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'required' => 'The :attribute is missing.',
            'url.url' => 'The website address must start with https://.',
            'color.regex' => 'The colour must look like #2f6787.',
            'uploads.*.dimensions' => 'The :attribute can be at most 4000 pixels wide and 10000 pixels tall.',
            'uploads.*.max' => 'The :attribute can be at most 10 MB.',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        $attributes = ['url' => 'website address', 'color' => 'colour'];

        foreach (self::TEXTS as $field => $label) {
            foreach (self::LANGUAGES as $language => $languageName) {
                $attributes["texts.{$field}.{$language}"] = "{$label} in {$languageName}";
            }
        }

        foreach (self::IMAGES as $variant => $label) {
            $attributes["uploads.{$variant}"] = $label;
        }

        return $attributes;
    }

    private function uniqueSlug(): string
    {
        $base = Str::slug($this->name) ?: 'projekts';
        $slug = $base;

        for ($number = 2; Project::where('slug', $slug)->whereKeyNot($this->project?->getKey())->exists(); $number++) {
            $slug = "{$base}-{$number}";
        }

        return $slug;
    }

    /**
     * @return list<string>
     */
    private function storedImages(Project $project): array
    {
        return array_values(array_filter([$project->desktop_image, $project->mobile_image, $project->before_image]));
    }
}
