<?php

namespace App\Http\Controllers;

use App\Models\Intercanvi;
use App\Models\Servei;
use App\Models\User;
use App\Services\ContextMembreDemo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CatalegController extends Controller
{
    public function __invoke(Request $request, ContextMembreDemo $contextMembre): View
    {
        $membreActual = $contextMembre->actual($request);
        $serveis = Servei::query()
            ->with([
                'oferent:id,name',
                'intercanvis' => fn ($query) => $query->whereBelongsTo($membreActual, 'sollicitant'),
            ])
            ->where('actiu', true)
            ->latest()
            ->get();
        $intercanvis = Intercanvi::query()
            ->with(['servei.oferent:id,name', 'sollicitant:id,name'])
            ->whereBelongsTo($membreActual, 'sollicitant')
            ->orWhereHas('servei', fn ($query) => $query->whereBelongsTo($membreActual, 'oferent'))
            ->latest()
            ->get();

        return view('cataleg', [
            'intercanvis' => $intercanvis,
            'membreActual' => $membreActual,
            'serveis' => $serveis,
            'usuarisDemo' => User::query()->orderBy('name')->get(),
        ]);
    }
}
