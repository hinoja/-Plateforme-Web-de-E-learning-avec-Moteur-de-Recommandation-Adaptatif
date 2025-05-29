<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        // Vérifier si l'utilisateur a le rôle requis
        $userType = Auth::user()->userable_type;

        if ($role === 'instructor' && $userType !== 'App\Models\Instructor') {
            return redirect()->route('courses.index')
                ->with('error', 'Vous devez être un instructeur pour accéder à cette page.');
        }

        if ($role === 'learner' && $userType !== 'App\Models\Learner') {
            return redirect()->route('courses.index')
                ->with('error', 'Vous devez être un apprenant pour accéder à cette page.');
        }

        if ($role === 'admin' && $userType !== 'App\Models\Admin') {
            return redirect()->route('courses.index')
                ->with('error', 'Vous devez être un administrateur pour accéder à cette page.');
        }

        return $next($request);
    }
}



