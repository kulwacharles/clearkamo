<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', fn (Blueprint $table) => $table->date('published_on')->nullable());
        DB::table('blogs')->update(['published_on' => DB::raw('DATE(created_at)')]);
    }

    public function down(): void
    {
        Schema::table('blogs', fn (Blueprint $table) => $table->dropColumn('published_on'));
    }
};
