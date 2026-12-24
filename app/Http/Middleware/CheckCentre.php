<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CheckCentre
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->session()->has('centre_id')) {
            return redirect('yescare-centre');
        }

        return $next($request);
    }
}