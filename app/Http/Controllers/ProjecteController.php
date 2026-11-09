<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ProjecteController extends Controller
{
    public function __invoke(): View
    {
        return view('projecte');
    }
}
