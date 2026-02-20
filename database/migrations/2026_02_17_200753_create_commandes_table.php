<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->string('numero_commande', 50)->unique();
            $table->date('date');
            $table->time('heure_commande');
            $table->enum('type_commande', ['sur_place', 'livraison', 'emporter'])->default('sur_place');
            $table->decimal('montant', 10, 2);
            $table->decimal('total_final', 10, 2);
            $table->text('adresse_livraison')->nullable();
            $table->text('notes_speciales')->nullable();
            $table->time('heure_livraison_souhaitee')->nullable();
            $table->foreignId('users_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('statut_id')->constrained('statut');
            $table->foreignId('tables_id')->nullable()->constrained('tables_restaurant')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};