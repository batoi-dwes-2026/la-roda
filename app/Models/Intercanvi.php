<?php

namespace App\Models;

use Database\Factories\IntercanviFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Relaciona un servici amb qui el demana. Comença pendent i, en completar-se,
 * conserva la data; els tokens es mouen en GestionaIntercanvis.
 */
#[Fillable(['sollicitant_id', 'estat', 'completat_at'])]
class Intercanvi extends Model
{
    /** @use HasFactory<IntercanviFactory> */
    use HasFactory;

    /**
     * Servici que dona origen a l'intercanvi.
     */
    public function servei(): BelongsTo
    {
        return $this->belongsTo(Servei::class);
    }

    /**
     * Membre que demana el servici.
     */
    public function sollicitant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sollicitant_id');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'completat_at' => 'datetime',
        ];
    }
}
