<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tables_restaurant', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 20)->unique();
            $table->integer('capacite');
            $table->enum('zone', ['interieur', 'terrasse', 'vip', 'jardin'])->default('interieur');
            $table->enum('statut', ['libre', 'occupee', 'reservee', 'hors_service'])->default('libre');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tables_restaurant');
    }
};