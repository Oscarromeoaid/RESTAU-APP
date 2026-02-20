<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plats', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->text('description');
            $table->text('ingredients');
            $table->decimal('prix', 10, 2);
            $table->string('image', 500)->nullable();
            $table->boolean('est_permanent')->default(false);
            $table->foreignId('type_plats_id')->constrained('type_plats');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plats');
    }
};