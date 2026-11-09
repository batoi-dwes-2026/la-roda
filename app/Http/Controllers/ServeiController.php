<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServeiRequest;
use App\Models\Servei;
use App\Services\CalculadoraCostServei;
use App\Services\ContextMembreDemo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ServeiController extends Controller
{
    public function create(): View
    {
        return view('serveis.create', ['categories' => Servei::CATEGORIES]);
    }

    public function store(
        StoreServeiRequest $request,
        CalculadoraCostServei $calculadoraCost,
        ContextMembreDemo $contextMembre,
    ): RedirectResponse {
        $dades = $request->safe()->only([
            'titol',
            'descripcio',
            'categoria',
            'duracio_minuts',
        ]);
        $dades['cost_tokens'] = $calculadoraCost->calcular((int) $dades['duracio_minuts']);

        $contextMembre->actual($request)->serveis()->create($dades);

        return redirect()
            ->route('cataleg')
            ->with('status', 'El servici s’ha publicat correctament.');
    }
}
