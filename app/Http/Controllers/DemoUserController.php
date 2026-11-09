<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ContextMembreDemo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DemoUserController extends Controller
{
    public function __invoke(
        Request $request,
        User $membre,
        ContextMembreDemo $contextMembre,
    ): RedirectResponse {
        $contextMembre->canviar($request, $membre);

        return back()->with('status', "Ara estàs provant l’aplicació com {$membre->name}.");
    }
}
