<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        $userRole = auth()->user()->role->slug ?? 'manager';
        
        if (in_array($userRole, $roles)) {
            return $next($request);
        }
        
        abort(403, 'شما دسترسی لازم را ندارید.');
    }
}