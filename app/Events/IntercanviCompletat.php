<?php

namespace App\Events;

use App\Models\Intercanvi;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

/**
 * Anuncia un intercanvi completat després de confirmar la transacció.
 * ShouldDispatchAfterCommit evita enviar l’avís si els canvis es desfan.
 */
class IntercanviCompletat implements ShouldDispatchAfterCommit
{
    public function __construct(public readonly Intercanvi $intercanvi) {}
}
