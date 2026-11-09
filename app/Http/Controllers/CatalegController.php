<?php

namespace App\Http\Controllers;

use App\Models\Servei;
use Illuminate\Contracts\View\View;

class CatalegController extends Controller
{
    public function __invoke(): View
    {
        $serveis = Servei::query()
            ->with('oferent:id,name')
            ->where('actiu', true)
            ->latest()
            ->get();

        return view('cataleg', ['serveis' => $serveis]);
    }
}
