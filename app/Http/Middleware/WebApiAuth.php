<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WebApiAuth
{
  public function handle(Request $request, Closure $next): Response
  {
    if (!$request->session()->has('api_token')) {
      return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
    }

    return $next($request);
  }
}