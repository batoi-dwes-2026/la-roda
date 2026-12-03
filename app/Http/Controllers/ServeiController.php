<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveServeiRequest;
use App\Models\Servei;
use App\Services\CalculadoraCostServei;
use App\Services\GestionaServeis;
use DomainException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

/**
 * Coordina la creació, edició i eliminació de servicis. SaveServeiRequest valida
 * les dades; Gate comprova els permisos i els servicis apliquen les regles del negoci.
 */
class ServeiController extends Controller
{
    public function create(): View
    {
        return view('serveis.create', ['categories' => Servei::CATEGORIES]);
    }

    public function store(
        SaveServeiRequest $request,
        CalculadoraCostServei $calculadoraCost,
    ): RedirectResponse {
        $dades = $request->safe()->only([
            'titol',
            'descripcio',
            'categoria',
            'duracio_minuts',
        ]);
        $dades['cost_tokens'] = $calculadoraCost->calcular((int) $dades['duracio_minuts']);

        $request->user()->serveis()->create($dades);

        return redirect()
            ->route('cataleg')
            ->with('status', __('serveis.publicat'))
            ->with('status_locale', app()->getLocale());
    }

    public function edit(Servei $servei): View
    {
        Gate::authorize('update', $servei);

        return view('serveis.edit', [
            'categories' => Servei::CATEGORIES,
            'servei' => $servei,
        ]);
    }

    public function update(
        SaveServeiRequest $request,
        Servei $servei,
        GestionaServeis $gestionaServeis,
    ): RedirectResponse {
        Gate::authorize('update', $servei);

        $gestionaServeis->actualitzar(
            $servei,
            $request->safe()->only([
                'titol',
                'descripcio',
                'categoria',
                'duracio_minuts',
            ]),
        );

        return redirect()
            ->route('cataleg')
            ->with('status', __('El servici s’ha actualitzat correctament.'));
    }

    public function destroy(
        Servei $servei,
        GestionaServeis $gestionaServeis,
    ): RedirectResponse {
        Gate::authorize('delete', $servei);

        try {
            $gestionaServeis->eliminar($servei);

            return redirect()
                ->route('cataleg')
                ->with('status', __('El servici s’ha eliminat correctament.'));
        } catch (DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }
}
