<?php

namespace App\Console\Commands;

use App\Support\Photo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ResizePhotos extends Command
{
    protected $signature = 'photos:resize';

    protected $description = 'Create web-sized copies of uploaded photos';

    public function handle(): int
    {
        $done = collect(Storage::disk('public')->allFiles())
            ->reject(fn (string $path) => str_starts_with($path, 'resized/'))
            ->filter(fn (string $path) => preg_match('/\.(jpe?g|png|webp)$/i', $path))
            ->filter(fn (string $path) => Photo::resize($path))
            ->count();

        $this->info("Resized {$done} photos.");

        return self::SUCCESS;
    }
}
