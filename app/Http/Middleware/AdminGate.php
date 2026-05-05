<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminGate
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && optional(Auth::user())->role_id == 1) {
            return $next($request);
        }
        return redirect()->route('admin.login');
    }
}
