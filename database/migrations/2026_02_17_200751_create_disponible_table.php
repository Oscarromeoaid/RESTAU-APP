<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disponible', function (Blueprint $table) {
            $table->foreignId('jours_id')->constrained('jours')->onDelete('cascade');
            $table->foreignId('plats_id')->constrained('plats')->onDelete('cascade');
            $table->primary(['jours_id', 'plats_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disponible');
    }
};