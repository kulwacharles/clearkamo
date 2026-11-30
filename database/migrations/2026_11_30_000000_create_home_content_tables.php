<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_contents', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->longText('value')->nullable();
            $table->timestamps();
        });

        Schema::create('home_items', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->index();
            $table->string('title');
            $table->string('tag')->nullable();
            $table->string('icon', 30)->nullable();
            $table->string('client')->nullable();
            $table->string('category', 100)->nullable();
            $table->string('metric', 50)->nullable();
            $table->string('metric_label')->nullable();
            $table->text('summary')->nullable();
            $table->text('bullets')->nullable();
            $table->text('impact')->nullable();
            $table->text('quote')->nullable();
            $table->string('quote_author')->nullable();
            $table->string('image')->nullable();
            $table->string('image_caption')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('status', 20)->default('published');
            $table->timestamps();
        });

        Schema::table('publications', function (Blueprint $table) {
            $table->string('organization')->nullable();
            $table->string('year', 20)->nullable();
            $table->string('type', 100)->nullable();
            $table->text('summary')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('publications', fn (Blueprint $table) => $table->dropColumn(['organization', 'year', 'type', 'summary']));
        Schema::dropIfExists('home_items');
        Schema::dropIfExists('site_contents');
    }
};
