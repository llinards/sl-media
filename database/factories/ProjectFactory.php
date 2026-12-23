<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company();
        $slug = Str::slug($name);

        return [
            'slug' => $slug,
            'name' => $name,
            'url' => "https://{$slug}.lv",
            'color' => fake()->randomElement(['#63382a', '#9c5524', '#2f6787', '#2c3a22']),
            'service' => null,
            'position' => 0,
            'is_published' => true,
            'published_at' => now(),
            'summary' => $this->translated(),
            'industry' => $this->translated(),
            'deliverables' => $this->translated(),
            'solution' => $this->translated(),
            'challenge' => $this->translated(),
            'outcome' => $this->translated(),
            'technologies' => ['Laravel', 'Tailwind CSS'],
            'desktop_image' => "projects/{$slug}/desktop.webp",
            'mobile_image' => "projects/{$slug}/mobile.webp",
            'before_image' => "projects/{$slug}/before.webp",
        ];
    }

    public function unpublished(): static
    {
        return $this->state(['is_published' => false, 'published_at' => null]);
    }

    public function withoutOptionalContent(): static
    {
        return $this->state([
            'challenge' => null,
            'outcome' => null,
            'technologies' => null,
            'mobile_image' => null,
            'before_image' => null,
        ]);
    }

    /**
     * @return array{lv: string, en: string}
     */
    private function translated(): array
    {
        return ['lv' => fake()->sentence(), 'en' => fake()->sentence()];
    }
}
