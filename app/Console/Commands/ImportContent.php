<?php

namespace App\Console\Commands;

use App\Support\ContentSnapshot;
use Illuminate\Console\Command;
use Illuminate\Console\ConfirmableTrait;
use Illuminate\Support\Facades\File;

class ImportContent extends Command
{
    use ConfirmableTrait;

    protected $signature = 'content:import {--force : Do not ask for confirmation}';

    protected $description = 'Make the website content equal to content.json, replacing admin edits (a backup is saved first)';

    public function handle(): int
    {
        if (! $this->confirmToProceed('This replaces admin edits with content.json.', fn () => true)) {
            return self::FAILURE;
        }

        $backup = storage_path('app/content-backups/'.now()->format('Y-m-d-His').'.json');
        File::ensureDirectoryExists(dirname($backup));
        File::put($backup, json_encode(ContentSnapshot::take(publishedOnly: false), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
        $this->info("Backup: $backup");

        $this->table(['Content', 'Items'], collect(ContentSnapshot::overwrite())->map(fn ($count, $name) => [$name, $count])->values()->all());

        return self::SUCCESS;
    }
}
