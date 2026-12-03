<?php

namespace App\Http\Controllers;

use App\Models\Intercanvi;
use App\Models\Servei;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Prepara les dades del catàleg per a Blade. Les relacions es carreguen amb with()
 * per evitar una consulta addicional per cada servici o persona de la llista.
 */
class CatalegController extends Controller
{
    public function __invoke(Request $request): View
    {
        $membreActual = $request->user();
        $consultaServeis = Servei::query()
            ->with('oferent:id,name')
            ->where('actiu', true)
            ->latest();

        if ($membreActual !== null) {
            $consultaServeis->with([
                'intercanvis' => fn ($query) => $query->whereBelongsTo($membreActual, 'sollicitant'),
            ]);
        }

        $intercanvis = $membreActual === null
            ? collect()
            : Intercanvi::query()
                ->with(['servei.oferent:id,name', 'sollicitant:id,name'])
                ->whereBelongsTo($membreActual, 'sollicitant')
                ->orWhereHas('servei', fn ($query) => $query->whereBelongsTo($membreActual, 'oferent'))
                ->latest()
                ->get();

        return view('cataleg', [
            'intercanvis' => $intercanvis,
            'membreActual' => $membreActual,
            'serveis' => $consultaServeis->get(),
        ]);
    }
}
