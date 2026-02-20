<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('statut', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 45)->unique();
            $table->text('description')->nullable();
            $table->string('couleur', 20)->nullable();
            $table->integer('ordre')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('statut');
    }
};