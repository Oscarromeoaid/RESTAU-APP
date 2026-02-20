<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jours', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 45)->unique();
            $table->integer('ordre');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jours');
    }
};