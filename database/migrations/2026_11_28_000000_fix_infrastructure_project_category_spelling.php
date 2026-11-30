<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('projects')
            ->where('category', 'Infrustructure Development')
            ->update(['category' => 'Infrastructure Development']);
    }

    public function down(): void
    {
        DB::table('projects')
            ->where('category', 'Infrastructure Development')
            ->update(['category' => 'Infrustructure Development']);
    }
};
