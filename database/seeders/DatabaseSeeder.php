<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run on every deployment: php artisan migrate --force --seed
     * Adds only what is missing; never changes or restores content managed in the admin.
     */
    public function run(): void
    {
        $this->call(MaintenanceRoutesSeeder::class);
        $this->call(ContentSeeder::class);
        $this->call(RolesSeeder::class);
    }
}
