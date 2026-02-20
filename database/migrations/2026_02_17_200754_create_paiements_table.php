<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->string('numero_transaction', 100)->unique()->nullable();
            $table->foreignId('commandes_id')->constrained('commandes')->onDelete('cascade');
            $table->decimal('montant', 10, 2);
            $table->enum('mode_paiement', ['especes', 'carte_bancaire', 'mobile_money', 'cheque', 'virement']);
            $table->string('reference_paiement', 100)->nullable();
            $table->enum('statut_paiement', ['en_attente', 'complete', 'echoue', 'rembourse'])->default('en_attente');
            $table->timestamp('date_paiement')->nullable();
            $table->text('informations_supplementaires')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};