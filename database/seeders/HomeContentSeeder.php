<?php

namespace Database\Seeders;

use App\Models\HomeItem;
use App\Models\Publication;
use App\Models\SiteContent;
use App\Support\Photo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/** Fills the home page once. Safe to run again: it never overwrites admin edits. */
class HomeContentSeeder extends Seeder
{
    public function run(): void
    {
        $data = require database_path('seeders/data/home.php');

        foreach (SiteContent::fields() as $key => [, , $default]) {
            SiteContent::firstOrCreate(['key' => $key], ['value' => $default]);
        }

        $this->items('principle', $data['principles']);
        $this->items('offering', $data['offerings']);
        $this->items('project', array_map(fn (array $project) => [
            'title' => $project['name'],
            'image_caption' => 'Illustrative photo',
        ] + array_diff_key($project, ['name' => 1]), $data['projects']));

        foreach ($data['publications'] as $slug => $details) {
            $publication = Publication::where('slug', $slug)->first();
            foreach (['organization' => 'organization', 'year' => 'year', 'type' => 'type', 'description' => 'summary'] as $from => $column) {
                if ($publication && blank($publication->{$column})) {
                    $publication->{$column} = $details[$from];
                }
            }
            $publication?->save();
        }
    }

    private function items(string $type, array $rows): void
    {
        if (HomeItem::where('type', $type)->exists()) {
            return;
        }

        foreach (array_values($rows) as $i => $row) {
            $row['image'] = $this->copyPhoto($row['image'] ?? null, $type.'-'.($i + 1));
            HomeItem::create($row + ['type' => $type, 'sort_order' => $i + 1, 'status' => 'published']);
        }
    }

    /** Copies the photo so replacing one later never removes another page's upload. */
    private function copyPhoto(?string $source, string $name): ?string
    {
        $disk = Storage::disk('public');
        if (blank($source) || ! $disk->exists($source)) {
            return null;
        }

        $target = 'home/'.$name.'.'.pathinfo($source, PATHINFO_EXTENSION);
        $disk->put($target, $disk->get($source));
        Photo::resize($target);

        return $target;
    }
}
