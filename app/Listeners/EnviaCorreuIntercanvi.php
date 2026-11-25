<?php

namespace App\Listeners;

use App\Events\IntercanviCompletat;
use App\Mail\AvisIntercanviCompletat;
use Illuminate\Support\Facades\Mail;

class EnviaCorreuIntercanvi
{
    public function handle(IntercanviCompletat $event): void
    {
        $intercanvi = $event->intercanvi;

        Mail::to($intercanvi->sollicitant->email)
            ->send(new AvisIntercanviCompletat($intercanvi->servei->titol));
    }
}
