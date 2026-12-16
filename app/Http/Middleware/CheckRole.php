<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = Auth::user()->role;

        if (!in_array($userRole, $roles)) {
            return match ($userRole) {
                'admin'        => redirect()->route('admin.managers.index'),
                'manager'      => redirect()->route('manager.clients.index'),
                'reception' => redirect()->route('reception.pending.index'),
                'user'       => redirect()->route('client.index'),
                default        => redirect('/'),
            };
        }

        return $next($request);
    }
}
