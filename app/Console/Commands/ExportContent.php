<?php

namespace App\Console\Commands;

use App\Support\ContentSnapshot;
use Illuminate\Console\Command;

class ExportContent extends Command
{
    protected $signature = 'content:export';

    protected $description = 'Save the published website content to database/seeders/data/content.json';

    public function handle(): int
    {
        $content = ContentSnapshot::take();
        file_put_contents(ContentSnapshot::path(), json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)."\n");
        $this->table(['Content', 'Items'], collect($content)->map(fn ($rows, $name) => [$name, count($rows)])->values()->all());

        return self::SUCCESS;
    }
}
