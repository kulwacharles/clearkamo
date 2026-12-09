<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Throwable;

/** Which admin screens a signed-in user may open. Permissions are the admin menu links. */
class Access
{
    /** Screens every signed-in user can open. */
    public const OPEN = ['admin.change-password', 'logout'];

    /** Permissions to choose from, grouped like the menu: heading => [permission => label]. */
    public static function catalog(): array
    {
        return collect(AdminContent::menu())
            ->mapWithKeys(fn ($links, $heading) => [$heading ?: 'Overview' => collect($links)->mapWithKeys(fn ($link, $label) => [$link[2] => $label])->all()])
            ->all();
    }

    public static function permissions(): array
    {
        return array_keys(array_merge(...array_values(static::catalog())));
    }

    public static function label(string $permission): string
    {
        return collect(static::catalog())->collapse()->get($permission, $permission);
    }

    /** The menu with only the links this user may open. */
    public static function menu(?User $user = null): array
    {
        $user ??= auth()->user();

        return collect(AdminContent::menu())
            ->map(fn ($links) => array_filter($links, fn ($link) => $user?->canAccess($link[2])))
            ->filter()
            ->all();
    }

    /**
     * The permission a route needs. Null means any signed-in user may open it.
     * Admin routes that are not in the menu need the Administrator role.
     */
    public static function permissionFor(?Route $route): ?string
    {
        if (! $route) {
            return null;
        }

        $name = $route->getName();
        if ($name === null) {
            // Old admin addresses only forward to their new screen, which is checked there.
            return str_contains($route->getActionName(), 'RedirectController') ? null : 'administrator';
        }

        return match (true) {
            in_array($name, static::OPEN, true) => null,
            $name === 'admin.content' => 'content.'.$route->parameter('type'),
            $name === 'admin.chat.realtime' => 'admin.chat',
            in_array($name, static::permissions(), true) => $name,
            default => 'administrator',
        };
    }

    public static function allows(?string $permission, ?User $user = null): bool
    {
        $user ??= auth()->user();

        return $user !== null && $user->is_active !== false
            && ($permission === null || ($permission === 'administrator' ? $user->isAdministrator() : $user->canAccess($permission)));
    }

    /** May the user open this admin address? Used to hide links they cannot follow. */
    public static function allowsUrl(?string $url, ?User $user = null): bool
    {
        if (! $url) {
            return false;
        }

        try {
            $route = app('router')->getRoutes()->match(Request::create($url));
        } catch (Throwable) {
            return false;
        }

        return static::allows(static::permissionFor($route), $user);
    }

    /** The permission for the texts of an admin screen (see config/clearkamo.php). */
    public static function screenPermission(string $screen): string
    {
        return in_array('admin.'.$screen, static::permissions(), true) ? 'admin.'.$screen : 'content.'.$screen;
    }

    /** Where a user lands after signing in: the first screen they may open. */
    public static function home(?User $user = null): string
    {
        $first = collect(static::menu($user))->collapse()->first();

        return $first[0] ?? route('admin.change-password');
    }
}
