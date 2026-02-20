<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('numero_reservation', 50)->unique();
            $table->foreignId('users_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('tables_id')->nullable()->constrained('tables_restaurant')->onDelete('set null');
            $table->date('date_reservation');
            $table->time('heure_debut');
            $table->time('heure_fin')->nullable();
            $table->integer('nombre_personnes');
            $table->enum('statut', ['en_attente', 'confirmee', 'annulee', 'terminee', 'no_show'])->default('en_attente');
            $table->string('telephone_contact', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};