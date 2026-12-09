<?php

namespace App\Http\Middleware;

use App\Support\Access;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Checks the role of the signed-in user on every admin page.
 * Livewire runs it again for every action taken on that page.
 */
class AdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user) {
            return $next($request);
        }

        if ($user->is_active === false) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'This account has been disabled. Ask an administrator for help.']);
        }

        $route = $request->route();
        $name = $route?->getName();

        if ($user->must_change_password && ! in_array($name, Access::OPEN, true)) {
            return redirect()->route('admin.change-password');
        }

        if (! Access::allows(Access::permissionFor($route), $user)) {
            // Someone without the dashboard goes to the first screen they may open.
            if ($name === 'admin.dashboard') {
                return redirect()->to(Access::home($user));
            }
            abort(403, 'Your role does not give you access to this screen.');
        }

        return $next($request);
    }
}
