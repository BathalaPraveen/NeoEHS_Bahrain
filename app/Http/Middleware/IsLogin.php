<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class IsLogin
{

    public function handle($request, Closure $next)
    {

        session(['requested_url' => $request->fullUrl()]);
        if (!Auth::check()) {
            Session::flash('error', 'Session has been expired');
            return redirect(url('login'));
        }
        return $next($request);
    }
}
