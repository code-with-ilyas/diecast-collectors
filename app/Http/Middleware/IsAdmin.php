<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to continue.');
        }

        /** @var User $user */
        $user = Auth::user();

        if (!$user->isAdmin()) {
            // Session khatam kiye baghair home bhej do — admin panel sirf admin ke liye hai
            return redirect()->route('home')->with('error', 'You do not have admin access.');
        }

        return $next($request);
    }
}