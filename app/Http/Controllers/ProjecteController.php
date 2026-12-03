<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

/**
 * Controlador amb una única acció (__invoke): mostra la pàgina del projecte.
 */
class ProjecteController extends Controller
{
    public function __invoke(): View
    {
        return view('projecte');
    }
}
