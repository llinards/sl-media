<?php

use Livewire\Features\SupportFileUploads\FileUploadConfiguration;

it('deletes temporary uploads after a day and nothing else in the bucket', function () {
    $disk = FileUploadConfiguration::storage();
    $disk->put('livewire-tmp/abandoned.png', 'abandoned');
    $disk->put('projects/storex.webp', 'project image');
    $this->travel(23)->hours();
    $disk->put('livewire-tmp/recent.png', 'recent');
    touch($disk->path('livewire-tmp/recent.png'), now()->timestamp);

    $this->artisan('uploads:clean')->assertSuccessful();
    $disk->assertExists(['livewire-tmp/abandoned.png', 'livewire-tmp/recent.png']);

    $this->travel(2)->hours();
    $this->artisan('uploads:clean')->assertSuccessful();

    $disk->assertMissing('livewire-tmp/abandoned.png')->assertExists(['livewire-tmp/recent.png', 'projects/storex.webp']);
});
