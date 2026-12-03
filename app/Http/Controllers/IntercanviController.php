<?php

namespace App\Http\Controllers;

use App\Models\Intercanvi;
use App\Models\Servei;
use App\Services\GestionaIntercanvis;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * Rep les accions sobre intercanvis i delega les regles en GestionaIntercanvis.
 * Els errors de domini tornen a la pàgina anterior com a missatges per a la persona.
 */
class IntercanviController extends Controller
{
    public function store(
        Request $request,
        Servei $servei,
        GestionaIntercanvis $gestionaIntercanvis,
    ): RedirectResponse {
        try {
            $gestionaIntercanvis->sollicitar($servei, $request->user());

            return back()->with('status', __('Sol·licitud creada. Els tokens es transferiran en completar el servici.'));
        } catch (DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    public function complete(
        Request $request,
        Intercanvi $intercanvi,
        GestionaIntercanvis $gestionaIntercanvis,
    ): RedirectResponse {
        Gate::authorize('complete', $intercanvi);

        try {
            $gestionaIntercanvis->completar($intercanvi, $request->user());

            return back()->with('status', __('Servici completat i tokens transferits.'));
        } catch (DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }
}
