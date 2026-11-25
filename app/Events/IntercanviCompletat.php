<?php

namespace App\Events;

use App\Models\Intercanvi;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

class IntercanviCompletat implements ShouldDispatchAfterCommit
{
    public function __construct(public readonly Intercanvi $intercanvi) {}
}
