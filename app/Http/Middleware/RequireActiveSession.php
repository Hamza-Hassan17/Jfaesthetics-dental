<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RequireActiveSession
{
    public function handle(Request $request, Closure $next)
    {
        // A persistent login cookie would otherwise recreate an expired session.
        $guard = Auth::guard('web');
        $request->cookies->remove($guard->getRecallerName());

        if ($guard->check()) {
            $session = $request->session();
            $now = now()->getTimestamp();
            $lastActivity = $session->get('last_interactive_request', $now);

            if ($now - $lastActivity >= (int) config('session.lifetime') * 60) {
                $guard->logoutCurrentDevice();
                $session->invalidate();
                $session->regenerateToken();

                return redirect()->guest(route('login'));
            }

            if (!$session->has('last_interactive_request') || !$this->isBackgroundPoll($request)) {
                $session->put('last_interactive_request', $now);
            }
        }

        return $next($request);
    }

    private function isBackgroundPoll(Request $request): bool
    {
        $updates = $request->input('updates');

        return $request->route('name') === 'admins.whatsapp-connect'
            && is_array($updates)
            && count($updates) === 1
            && data_get($updates, '0.type') === 'callMethod'
            && data_get($updates, '0.payload.method') === '$refresh';
    }
}
