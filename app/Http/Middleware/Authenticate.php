<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Authenticate
{
    public function handle($request, Closure $next)
    {
        // verifica se o usuário está autenticado
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors(['msg' => 'Você precisa estar logado para acessar essa página.']);
        }

        return $next($request);
    }
}
