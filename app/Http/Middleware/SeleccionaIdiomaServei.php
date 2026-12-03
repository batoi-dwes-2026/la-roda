<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * Envolta cada petició web per seleccionar l’idioma: paràmetre lang, sessió
 * i cookie. finally restaura l’idioma anterior fins i tot si es produïx un error.
 */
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

        $preferencia = $sessio->get('idioma_serveis', $request->cookie('idioma', 'ca'));
        $idioma = in_array($preferencia, ['ca', 'es'], true) ? $preferencia : 'ca';
        $idiomaAnterior = App::currentLocale();

        App::setLocale($idioma);

        try {
            $response = $next($request);
            $response->headers->set('Content-Language', $idioma);
            $response->headers->setCookie(cookie('idioma', $idioma, 525600));

            return $response;
        } finally {
            App::setLocale($idiomaAnterior);
        }
    }
}
