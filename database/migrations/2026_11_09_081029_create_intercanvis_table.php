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
        Schema::create('intercanvis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('servei_id')->constrained('serveis')->cascadeOnDelete();
            $table->foreignId('sollicitant_id')->constrained('users')->cascadeOnDelete();
            $table->string('estat', 20)->default('pendent');
            $table->timestamp('completat_at')->nullable();
            $table->timestamps();

            // Evita que una persona demane dos vegades la mateixa oferta.
            $table->unique(['servei_id', 'sollicitant_id']);
            $table->index(['sollicitant_id', 'estat']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intercanvis');
    }
};
