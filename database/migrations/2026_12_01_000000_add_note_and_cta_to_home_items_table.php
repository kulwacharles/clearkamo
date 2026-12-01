<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_items', function (Blueprint $table) {
            $table->string('note')->nullable();
            $table->string('cta_label')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('home_items', fn (Blueprint $table) => $table->dropColumn(['note', 'cta_label']));
    }
};
