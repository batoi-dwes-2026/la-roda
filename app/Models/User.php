<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Representa un membre autenticable. Les relacions enllacen els seus servicis
 * i sol·licituds; Hidden evita serialitzar credencials i casts convertix valors.
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Servicis que este membre oferix a la comunitat.
     */
    public function serveis(): HasMany
    {
        return $this->hasMany(Servei::class);
    }

    /**
     * Intercanvis que el membre ha sol·licitat a altres oferents.
     */
    public function intercanvisSollicitats(): HasMany
    {
        return $this->hasMany(Intercanvi::class, 'sollicitant_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'saldo_tokens' => 'integer',
        ];
    }
}
