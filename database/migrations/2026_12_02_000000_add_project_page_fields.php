<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /** Table => new column => type. */
    private const COLUMNS = [
        'home_items' => ['slug' => 'string', 'location' => 'string', 'period' => 'string', 'challenge' => 'text', 'approach' => 'text', 'results' => 'text', 'details' => 'longText'],
        'projects' => ['client' => 'string', 'location' => 'string', 'challenge' => 'text', 'approach' => 'text', 'results' => 'text'],
        'gallery_photos' => ['home_item_id' => 'unsignedBigInteger'],
    ];

    public function up(): void
    {
        foreach (self::COLUMNS as $name => $columns) {
            $missing = array_filter($columns, fn (string $column) => ! Schema::hasColumn($name, $column), ARRAY_FILTER_USE_KEY);
            if ($missing) {
                Schema::table($name, function (Blueprint $table) use ($missing) {
                    foreach ($missing as $column => $type) {
                        $table->{$type}($column)->nullable();
                    }
                });
            }
        }

        // A gallery photo can belong to an archive project, a highlighted project, or neither.
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE gallery_photos ALTER COLUMN project_id DROP NOT NULL');
        } elseif (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            $type = DB::selectOne("SHOW COLUMNS FROM gallery_photos WHERE Field = 'project_id'")->Type;
            DB::statement("ALTER TABLE gallery_photos MODIFY project_id $type NULL");
        }

        foreach (DB::table('home_items')->where('type', 'project')->whereNull('slug')->orderBy('id')->get() as $item) {
            $slug = $base = Str::slug($item->title) ?: 'project';
            for ($n = 2; DB::table('home_items')->where('slug', $slug)->exists(); $n++) {
                $slug = $base.'-'.$n;
            }
            DB::table('home_items')->where('id', $item->id)->update(['slug' => $slug]);
        }
    }

    public function down(): void
    {
        foreach (self::COLUMNS as $name => $columns) {
            Schema::table($name, fn (Blueprint $table) => $table->dropColumn(array_keys($columns)));
        }
    }
};
