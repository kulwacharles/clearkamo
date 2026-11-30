<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Audit 2.5 / C1: remove the unedited draft bracket from the Shahidi wa Maji testimonial.
 * Minimal clean only: the speaker's own words are kept.
 */
return new class extends Migration
{
    private string $draft = 'invite them [Project CLEAR<strong>;</strong> they';
    private string $clean = 'invite Project CLEAR; they';

    public function up(): void
    {
        $this->swap($this->draft, $this->clean);
    }

    public function down(): void
    {
        $this->swap($this->clean, $this->draft);
    }

    private function swap(string $from, string $to): void
    {
        DB::table('testimonies')
            ->where('description', 'like', '%'.$from.'%')
            ->get(['id', 'description'])
            ->each(fn ($row) => DB::table('testimonies')
                ->where('id', $row->id)
                ->update(['description' => str_replace($from, $to, $row->description)]));
    }
};
