<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\SiteContent;
use App\Models\User;
use App\Support\Access;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Safe on every deployment. Keeps the Administrator role, and adds two example roles once.
 * Roles changed or removed in the admin are never put back.
 */
class RolesSeeder extends Seeder
{
    private const MARK = '_seeded:roles';

    public function run(): void
    {
        $admin = Role::administrator();
        User::whereNull('role_id')->update(['role_id' => $admin->id]);

        if (SiteContent::where('key', self::MARK)->exists()) {
            return;
        }

        DB::transaction(function () {
            $content = array_values(array_filter(Access::permissions(), fn ($permission) => str_starts_with($permission, 'content.')));
            $starter = [
                'Content Editor' => ['Updates the website: home page, pages, projects, news, photos and texts.', [...$content, 'admin.who-we-are', 'admin.about', 'admin.settings']],
                'Communications' => ['Answers the public: contact details, business inquiries and live chat.', ['admin.dashboard', 'admin.contacts', 'admin.business-inquiries', 'admin.chat', 'content.blogs', 'content.vacancies']],
            ];
            foreach ($starter as $name => [$description, $permissions]) {
                Role::firstOrCreate(['name' => $name], ['description' => $description, 'permissions' => array_values(array_intersect(Access::permissions(), $permissions))]);
            }
            SiteContent::firstOrCreate(['key' => self::MARK], ['value' => now()->toDateTimeString()]);
        });
    }
}
