<?php

namespace App\Http\Controllers;

use App\Services\RecorregutService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Exemple del recorregut petició → validació → servici → vista. Laravel injecta
 * Request i RecorregutService quan executa esta acció.
 */
class RecorregutController extends Controller
{
    public function __invoke(Request $request, RecorregutService $recorregutService): View
    {
        $validated = $request->validate([
            'nom' => ['sometimes', 'string', 'max:80'],
        ]);

        $nom = $validated['nom'] ?? __('alumnat');

        return view('recorregut', [
            'resposta' => $recorregutService->generarResposta($nom),
        ]);
    }
}
