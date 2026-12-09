<?php

namespace Tests\Feature;

use App\Livewire\Admin\ChangePassword;
use App\Livewire\Admin\ContentItems;
use App\Livewire\Admin\Roles;
use App\Livewire\Admin\ScreenTexts;
use App\Livewire\Admin\Users;
use App\Livewire\Auth\Login;
use App\Models\Role;
use App\Models\User;
use App\Support\Access;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class UserAccessTest extends TestCase
{
    use DatabaseTransactions;

    private function user(?Role $role = null, array $extra = []): User
    {
        return User::factory()->create(['role_id' => ($role ?? Role::administrator())->id, 'password' => Hash::make('secret-pass-1')] + $extra);
    }

    private function role(array $permissions, string $name = 'Editor'): Role
    {
        return Role::create(['name' => $name.' '.uniqid(), 'permissions' => $permissions]);
    }

    public function test_every_admin_screen_has_a_permission_and_every_texts_panel_maps_to_one(): void
    {
        $permissions = Access::permissions();
        $this->assertContains('admin.users', $permissions);
        $this->assertContains('admin.roles', $permissions);
        $this->assertContains('content.projects', $permissions);

        foreach (array_keys(config('clearkamo.content')) as $screen) {
            $this->assertContains(Access::screenPermission($screen), $permissions, "Texts of “{$screen}” have no permission.");
        }
    }

    public function test_a_role_opens_only_its_screens_and_the_menu_shows_only_those(): void
    {
        $editor = $this->user($this->role(['content.projects', 'admin.about']));
        $this->actingAs($editor);

        $this->get(route('admin.content', 'projects'))->assertOk();
        $this->get(route('admin.about'))->assertOk()->assertDontSee(route('admin.users'), false);
        $this->get(route('admin.content', 'blogs'))->assertForbidden();
        $this->get(route('admin.users'))->assertForbidden();
        $this->get(route('admin.roles'))->assertForbidden();
        $this->get(route('admin.settings'))->assertForbidden();
        $this->get(route('admin.chat.realtime'))->assertForbidden();
        $this->get(route('admin.change-password'))->assertOk();
        // Without the dashboard they land on their first screen.
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.about'));

        $menu = collect(Access::menu($editor))->collapse()->keys()->all();
        $this->assertSame(['About Us', 'Projects'], $menu);

        // Livewire actions are checked too, not only the page.
        Livewire::test(ContentItems::class, ['type' => 'projects'])->assertOk();
        Livewire::test(ContentItems::class, ['type' => 'blogs'])->assertForbidden();
    }

    public function test_texts_panel_of_a_screen_needs_that_screen(): void
    {
        $this->actingAs($this->user($this->role(['content.projects'])));
        Livewire::test(ScreenTexts::class, ['screen' => 'projects'])->assertOk();
        Livewire::test(ScreenTexts::class, ['screen' => 'settings'])->assertForbidden();
    }

    public function test_admin_adds_a_user_who_must_choose_a_password_at_first_sign_in(): void
    {
        $admin = $this->user();
        $role = $this->role(['admin.contacts']);
        $this->actingAs($admin);

        Livewire::test(Users::class)->call('create')
            ->set('form.name', 'New Person')->set('form.email', 'New.Person@Example.org')->set('form.role_id', (string) $role->id)
            ->set('form.password', 'short')->set('form.password_confirmation', 'short')->call('save')->assertHasErrors('form.password')
            ->call('generate')->call('save')->assertHasNoErrors();

        $user = User::where('email', 'new.person@example.org')->firstOrFail();
        $this->assertSame($role->id, $user->role_id);
        $this->assertTrue($user->must_change_password);
        $this->assertTrue($user->is_active);

        // First sign-in goes to Change password; nothing else opens until it is done.
        auth()->logout();
        $this->actingAs($user);
        $this->get(route('admin.contacts'))->assertRedirect(route('admin.change-password'));
        $user->forceFill(['password' => Hash::make('given-pass-1')])->save();
        Livewire::test(ChangePassword::class)
            ->set('current_password', 'given-pass-1')->set('password', 'my-own-pass-1')->set('password_confirmation', 'my-own-pass-1')
            ->call('updatePassword')->assertHasNoErrors()->assertRedirect(route('admin.contacts'));
        $this->assertFalse($user->fresh()->must_change_password);
        $this->get(route('admin.contacts'))->assertOk();
    }

    public function test_admin_resets_a_password_disables_and_deletes_a_user(): void
    {
        $admin = $this->user();
        $other = $this->user($this->role(['admin.contacts']));
        $this->actingAs($admin);

        Livewire::test(Users::class)->call('resetPassword', $other->id)
            ->set('form.password', 'brand-new-pass')->set('form.password_confirmation', 'brand-new-pass')->call('savePassword')->assertHasNoErrors();
        $this->assertTrue(Hash::check('brand-new-pass', $other->fresh()->password));
        $this->assertTrue($other->fresh()->must_change_password);

        Notification::fake();
        Livewire::test(Users::class)->call('sendResetLink', $other->id)->assertDispatched('toast');
        Notification::assertSentTo($other, \Illuminate\Auth\Notifications\ResetPassword::class);

        Livewire::test(Users::class)->call('toggleActive', $other->id);
        $this->assertFalse($other->fresh()->is_active);

        // A disabled user cannot sign in, and is signed out of an open session.
        auth()->logout();
        Livewire::test(Login::class)->set('email', $other->email)->set('password', 'brand-new-pass')->call('login')->assertHasErrors('email');
        $this->assertGuest();
        $this->actingAs($other->fresh());
        $this->get(route('admin.contacts'))->assertRedirect(route('login'));
        $this->assertGuest();

        $this->actingAs($admin);
        Livewire::test(Users::class)->call('delete', $other->id);
        $this->assertNull(User::find($other->id));
    }

    public function test_sign_in_records_the_time_and_lands_on_an_allowed_screen(): void
    {
        $user = $this->user($this->role(['admin.chat']));
        Livewire::test(Login::class)->set('email', $user->email)->set('password', 'secret-pass-1')->call('login')
            ->assertRedirect(route('admin.chat'));
        $this->assertNotNull($user->fresh()->last_login_at);
    }

    public function test_the_last_administrator_and_your_own_account_are_protected(): void
    {
        User::query()->whereHas('role', fn ($role) => $role->where('is_system', true))->update(['is_active' => false]);
        $admin = $this->user();
        $this->actingAs($admin);
        $this->assertTrue($admin->isLastAdministrator());

        $screen = Livewire::test(Users::class);
        $screen->call('toggleActive', $admin->id)->call('delete', $admin->id);
        $this->assertTrue($admin->fresh()->is_active);
        $this->assertNotNull(User::find($admin->id));

        $screen->call('edit', $admin->id)->set('form.role_id', (string) $this->role(['admin.chat'])->id)->call('save')->assertHasErrors('form.role_id');
        $this->assertTrue($admin->fresh()->isAdministrator());

        // Your own name and email can change.
        $screen->call('edit', $admin->id)->set('form.name', 'Renamed Admin')->call('save')->assertHasNoErrors();
        $this->assertSame('Renamed Admin', $admin->fresh()->name);
    }

    public function test_user_managers_cannot_give_access_they_do_not_have(): void
    {
        $managerRole = $this->role(['admin.users', 'admin.roles', 'content.blogs'], 'Manager');
        $manager = $this->user($managerRole);
        $admin = $this->user();
        $wider = $this->role(['content.blogs', 'admin.settings'], 'Wider');
        $narrow = $this->role(['content.blogs'], 'Narrow');
        $this->actingAs($manager);

        // No Administrator role, no role with more access.
        Livewire::test(Users::class)->call('create')
            ->set('form.name', 'X')->set('form.email', 'x-'.uniqid().'@example.org')->set('form.password', 'abcdefgh1')->set('form.password_confirmation', 'abcdefgh1')
            ->set('form.role_id', (string) Role::administrator()->id)->call('save')->assertHasErrors('form.role_id')
            ->set('form.role_id', (string) $wider->id)->call('save')->assertHasErrors('form.role_id')
            ->set('form.role_id', (string) $narrow->id)->call('save')->assertHasNoErrors();

        // Administrators cannot be changed by them.
        Livewire::test(Users::class)->call('resetPassword', $admin->id)->assertForbidden();
    }

    public function test_roles_get_permissions_and_only_empty_custom_roles_can_be_deleted(): void
    {
        $admin = $this->user();
        $this->actingAs($admin);

        Livewire::test(Roles::class)->call('create')->set('form.name', 'Photo team')
            ->call('save')->assertHasErrors('form.permissions')
            ->call('toggleGroup', 'Home page')->call('save')->assertHasNoErrors();
        $role = Role::where('name', 'Photo team')->firstOrFail();
        $this->assertContains('content.gallery', $role->permissions);
        $this->assertContains('content.slider', $role->permissions);
        $this->assertNotContains('admin.users', $role->permissions);

        Livewire::test(Roles::class)->call('edit', $role->id)->set('form.permissions', ['content.gallery', 'not.a.screen'])->call('save')->assertHasErrors('form.permissions.*');
        Livewire::test(Roles::class)->call('edit', $role->id)->set('form.permissions', ['content.gallery'])->call('save')->assertHasNoErrors();
        $this->assertSame(['content.gallery'], $role->fresh()->permissions);

        $member = $this->user($role);
        Livewire::test(Roles::class)->call('delete', $role->id);
        $this->assertNotNull(Role::find($role->id));
        $member->delete();
        Livewire::test(Roles::class)->call('delete', $role->id);
        $this->assertNull(Role::find($role->id));

        Livewire::test(Roles::class)->call('delete', Role::administrator()->id)->assertForbidden();
    }

    public function test_a_role_manager_cannot_widen_their_own_role(): void
    {
        $own = $this->role(['admin.roles', 'content.blogs'], 'Own');
        $this->actingAs($this->user($own));

        Livewire::test(Roles::class)->call('edit', $own->id)->set('form.permissions', ['admin.roles', 'content.blogs'])->call('save')->assertForbidden();
    }

    public function test_seeding_keeps_the_administrator_role_and_adds_starter_roles_once(): void
    {
        $this->seed(\Database\Seeders\RolesSeeder::class);
        $this->assertTrue(Role::administrator()->is_system);
        $editor = Role::where('name', 'Content Editor')->first();
        $this->assertNotNull($editor);

        $editor?->delete();
        $this->seed(\Database\Seeders\RolesSeeder::class);
        $this->assertNull(Role::where('name', 'Content Editor')->first(), 'A removed role must not come back.');
        $this->assertSame(1, Role::where('is_system', true)->count());
    }
}
