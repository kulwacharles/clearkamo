<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Client request: remove "Program Focus Area" from the program inquiry / RFP form.
 * An empty focus list hides the field. Only the original list is cleared, so a
 * list the admin later types in again is kept. Safe to run again.
 */
return new class extends Migration
{
    private const OLD = "Water, Sanitation & Hygiene (WASH)\nPublic Health & Pandemic Risk Communication\nClimate Adaptation & Agriculture\nFinancial Inclusion & Governance\nEmbedded Secretariat & Staff Augmentation";

    public function up(): void
    {
        if (! Schema::hasTable('site_contents')) {
            return;
        }

        $row = DB::table('site_contents')->where('key', 'inquiry_focus')->first();
        if ($row && trim(str_replace("\r\n", "\n", (string) $row->value)) === self::OLD) {
            DB::table('site_contents')->where('key', 'inquiry_focus')->update(['value' => '', 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        // Nothing to undo: the admin can type the list back in.
    }
};
