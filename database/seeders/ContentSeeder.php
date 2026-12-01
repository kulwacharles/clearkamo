<?php

namespace Database\Seeders;

use App\Support\ContentSnapshot;
use Illuminate\Database\Seeder;

/** Safe on every deployment: adds what is missing, never changes or restores admin content. */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        ContentSnapshot::fill();
    }
}
