<?php

namespace App\Support;

use App\Models\SiteContent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Copies website content between databases through database/seeders/data/content.json.
 * Only content visitors can see is copied: never accounts, messages, inquiries or drafts.
 */
class ContentSnapshot
{
    /** Table => columns that identify a row. An empty list means a single-row table. */
    public const TABLES = [
        'abouts' => [],
        'who_we_are' => [],
        'contacts' => [],
        'sliders' => ['image'],
        'services' => ['title'],
        'projects' => ['slug'],
        'publications' => ['slug'],
        'blogs' => ['slug'],
        'teams' => ['name'],
        'testimonies' => ['name'],
        'clients' => ['name'],
        'core_values' => ['title'],
        'focus_areas' => ['title'],
        'vacancies' => ['slug'],
        'home_items' => ['type', 'title'],
        'ceo_messages' => ['message'],
        'related_links' => ['title'],
    ];

    /** Not shown on the website; left as they are in each database. */
    private const PRIVATE = ['teams' => ['email']];

    private const MARK = '_seeded:';

    public static function path(): string
    {
        return database_path('seeders/data/content.json');
    }

    public static function read(): array
    {
        return json_decode(file_get_contents(self::path()), true, flags: JSON_THROW_ON_ERROR);
    }

    public static function take(bool $publishedOnly = true): array
    {
        $content = ['texts' => SiteContent::query()->whereIn('key', array_keys(SiteContent::fields()))->orderBy('key')->pluck('value', 'key')->all()];

        foreach (self::TABLES as $table => $key) {
            $query = DB::table($table)->orderBy('id');
            if ($publishedOnly && Schema::hasColumn($table, 'status')) {
                $query->whereIn('status', ['published', 'active']);
            }
            if ($key === []) {
                $query->limit(1);
            }
            if ($table === 'ceo_messages' && $publishedOnly) {
                $query->where('is_active', true);
            }
            $hidden = array_flip(['id', ...(self::PRIVATE[$table] ?? [])]);
            $content[$table] = $query->get()->map(fn ($row) => array_diff_key((array) $row, $hidden))->all();
            if ($table === 'ceo_messages') {
                $names = DB::table('teams')->pluck('name', 'id');
                $content[$table] = array_map(fn ($row) => array_diff_key($row, ['team_id' => 1]) + ['team_name' => $names[$row['team_id']] ?? null], $content[$table]);
            }
        }

        return $content;
    }

    /** Adds new texts every time, and the starting rows of each empty table once. Changes nothing else. */
    public static function fill(): array
    {
        $content = self::read();
        $added = ['texts' => 0];

        foreach (SiteContent::fields() as $key => [, , $default]) {
            $row = SiteContent::firstOrCreate(['key' => $key], ['value' => $content['texts'][$key] ?? $default]);
            $added['texts'] += (int) $row->wasRecentlyCreated;
        }

        foreach (self::TABLES as $table => $key) {
            $mark = self::MARK.$table;
            if (SiteContent::where('key', $mark)->exists()) {
                continue;
            }
            DB::transaction(function () use ($table, $mark, $content, &$added) {
                if (DB::table($table)->doesntExist()) {
                    foreach ($content[$table] ?? [] as $row) {
                        self::insert($table, $row);
                    }
                    $added[$table] = count($content[$table] ?? []);
                }
                SiteContent::create(['key' => $mark, 'value' => now()->toDateTimeString()]);
            });
        }
        app()->forgetInstance('site-content.values');

        return array_filter($added);
    }

    /** Makes texts and matching rows equal to the snapshot, and adds missing rows. Deletes nothing. */
    public static function overwrite(): array
    {
        $content = self::read();
        $changed = [];

        DB::transaction(function () use ($content, &$changed) {
            SiteContent::put($content['texts']);
            $changed['texts'] = count($content['texts']);

            foreach (self::TABLES as $table => $key) {
                foreach ($content[$table] ?? [] as $row) {
                    $row = self::known($table, $row);
                    $query = DB::table($table);
                    foreach ($key as $column) {
                        $query->where($column, $row[$column] ?? null);
                    }
                    if ($id = $query->orderBy('id')->value('id')) {
                        DB::table($table)->where('id', $id)->update($row);
                    } else {
                        self::insert($table, $row);
                    }
                    $changed[$table] = ($changed[$table] ?? 0) + 1;
                }
                SiteContent::firstOrCreate(['key' => self::MARK.$table], ['value' => now()->toDateTimeString()]);
            }
        });
        app()->forgetInstance('site-content.values');

        return $changed;
    }

    private static function insert(string $table, array $row): void
    {
        $private = array_fill_keys(self::PRIVATE[$table] ?? [], '');
        DB::table($table)->insert(self::known($table, $row) + $private);
    }

    /** Ignores columns this database does not have. */
    private static function known(string $table, array $row): array
    {
        if ($table === 'ceo_messages' && isset($row['team_name'])) {
            $row['team_id'] = DB::table('teams')->where('name', $row['team_name'])->value('id');
        }

        return array_intersect_key($row, array_flip(Schema::getColumnListing($table)));
    }
}
