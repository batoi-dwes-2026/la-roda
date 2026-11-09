<?php

namespace App\Http\Controllers;

use App\Models\Intercanvi;
use App\Models\Servei;
use App\Services\ContextMembreDemo;
use App\Services\GestionaIntercanvis;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class IntercanviController extends Controller
{
    public function store(
        Request $request,
        Servei $servei,
        ContextMembreDemo $contextMembre,
        GestionaIntercanvis $gestionaIntercanvis,
    ): RedirectResponse {
        try {
            $gestionaIntercanvis->sollicitar($servei, $contextMembre->actual($request));

            return back()->with('status', 'Sol·licitud creada. Els tokens es transferiran en completar el servici.');
        } catch (DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    public function complete(
        Request $request,
        Intercanvi $intercanvi,
        ContextMembreDemo $contextMembre,
        GestionaIntercanvis $gestionaIntercanvis,
    ): RedirectResponse {
        try {
            $gestionaIntercanvis->completar($intercanvi, $contextMembre->actual($request));

            return back()->with('status', 'Servici completat i tokens transferits.');
        } catch (DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }
}
