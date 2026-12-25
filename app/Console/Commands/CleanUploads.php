<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Livewire\Features\SupportFileUploads\FileUploadConfiguration;

#[Signature('uploads:clean')]
#[Description('Delete temporary uploads that are older than a day')]
class CleanUploads extends Command
{
    /**
     * Execute the console command.
     *
     * Livewire only does this itself when the uploads are on the server's own disk, not in a bucket.
     */
    public function handle(): int
    {
        $disk = FileUploadConfiguration::storage();
        $yesterday = now()->subDay()->timestamp;

        $oldUploads = array_filter(
            $disk->files(FileUploadConfiguration::path()),
            fn (string $path): bool => $disk->lastModified($path) < $yesterday,
        );

        $disk->delete($oldUploads);

        $this->components->info(count($oldUploads).' temporary uploads deleted.');

        return self::SUCCESS;
    }
}
