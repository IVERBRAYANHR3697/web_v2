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
        Schema::create('parte_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parte_id')->constrained('partes')->cascadeOnDelete(); 
            $table->foreignId('staff_id')->constrained('staff')->cascadeOnDelete();
            $table->foreignId('estado_id')->constrained('estados')->cascadeOnDelete();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parte_detalles');
    }
};
