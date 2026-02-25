<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TwoFactorAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $TwoFactorCheck = getTwofactorAuthentication();

        if($TwoFactorCheck == 1){
            return redirect(admin_url('verify_two_fa_page'));
        }

        return $next($request);
    }
}
