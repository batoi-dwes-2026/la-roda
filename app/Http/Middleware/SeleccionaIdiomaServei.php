<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SeleccionaIdiomaServei
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $idioma = $request->query('lang') === 'es' ? 'es' : 'ca';
        $idiomaAnterior = App::currentLocale();

        App::setLocale($idioma);

        try {
            return $next($request);
        } finally {
            App::setLocale($idiomaAnterior);
        }
    }
}
