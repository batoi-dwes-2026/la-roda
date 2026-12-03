<?php

namespace App\Models;

use Database\Factories\ServeiFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Representa una fila de la taula serveis. Fillable limita els camps assignables
 * en bloc; oferent() i intercanvis() permeten navegar per les relacions.
 */
#[Fillable(['titol', 'descripcio', 'categoria', 'duracio_minuts', 'cost_tokens', 'actiu'])]
class Servei extends Model
{
    /** @use HasFactory<ServeiFactory> */
    use HasFactory;

    /** @var array<string, string> */
    public const CATEGORIES = [
        'reparacions' => 'Reparacions',
        'idiomes' => 'Idiomes',
        'artesania' => 'Artesania',
        'tecnologia' => 'Tecnologia',
        'benestar' => 'Benestar',
    ];

    /**
     * Membre que ha publicat el servici.
     */
    public function oferent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Sol·licituds creades sobre este servici.
     */
    public function intercanvis(): HasMany
    {
        return $this->hasMany(Intercanvi::class);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'duracio_minuts' => 'integer',
            'cost_tokens' => 'integer',
            'actiu' => 'boolean',
        ];
    }
}
