<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Table => [column, direction] it was sorted by until now. */
    private const TABLES = [
        'sliders' => ['id', 'asc'], 'clients' => ['id', 'asc'], 'publications' => ['id', 'asc'], 'projects' => ['id', 'asc'],
        'services' => ['created_at', 'asc'], 'testimonies' => ['created_at', 'desc'],
    ];

    public function up(): void
    {
        foreach (self::TABLES as $name => [$column, $direction]) {
            Schema::table($name, fn (Blueprint $table) => $table->unsignedSmallInteger('sort_order')->default(0));
            foreach (DB::table($name)->orderBy($column, $direction)->pluck('id') as $i => $id) {
                DB::table($name)->where('id', $id)->update(['sort_order' => $i + 1]);
            }
        }
    }

    public function down(): void
    {
        foreach (array_keys(self::TABLES) as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->dropColumn('sort_order'));
        }
    }
};
