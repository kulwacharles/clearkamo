<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Roles with permissions, and access details for every admin user. Safe to run again. */
    public function up(): void
    {
        if (! Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->string('description', 500)->nullable();
                $table->json('permissions')->nullable();
                $table->boolean('is_system')->default(false); // Administrator: every permission, cannot be removed.
                $table->timestamps();
            });
        }

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'role_id')) {
                $table->foreignId('role_id')->nullable()->after('email')->constrained('roles')->nullOnDelete();
            }
            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role_id');
            }
            if (! Schema::hasColumn('users', 'must_change_password')) {
                $table->boolean('must_change_password')->default(false)->after('is_active');
            }
            if (! Schema::hasColumn('users', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable()->after('must_change_password');
            }
        });

        // Everyone who could sign in before keeps full access.
        $admin = DB::table('roles')->where('is_system', true)->value('id') ?? DB::table('roles')->insertGetId([
            'name' => 'Administrator',
            'description' => 'Full access to every part of the admin, including users and roles.',
            'permissions' => json_encode([]),
            'is_system' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('users')->whereNull('role_id')->update(['role_id' => $admin]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role_id')) {
                $table->dropConstrainedForeignId('role_id');
            }
            $table->dropColumn(array_values(array_filter(['is_active', 'must_change_password', 'last_login_at'], fn ($column) => Schema::hasColumn('users', $column))));
        });
        Schema::dropIfExists('roles');
    }
};
