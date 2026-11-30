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
        $idiomaSollicitat = $request->query('lang');
        $sessio = $request->session();

        if (in_array($idiomaSollicitat, ['ca', 'es'], true)) {
            $sessio->put('idioma_serveis', $idiomaSollicitat);
        }

        $idiomaAnterior = App::currentLocale();

        App::setLocale($sessio->get('idioma_serveis', 'ca'));

        try {
            return $next($request);
        } finally {
            App::setLocale($idiomaAnterior);
        }
    }
}
