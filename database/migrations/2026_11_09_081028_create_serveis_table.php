<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('serveis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('titol', 80);
            $table->text('descripcio');
            $table->string('categoria', 30);
            $table->unsignedSmallInteger('duracio_minuts');
            $table->unsignedTinyInteger('cost_tokens');
            $table->boolean('actiu')->default(true);
            $table->timestamps();

            // El catàleg només llig servicis actius i mostra primer els recents.
            $table->index(['actiu', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('serveis');
    }
};
