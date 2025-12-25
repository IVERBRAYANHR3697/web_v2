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
        /* Schema::create('detalle_extras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parte_detalle_id')->constrained('parte_detalles')->cascadeOnDelete();
            $table->string('clave', 100)->nullable();
            $table->text('valor')->nullable();
            $table->timestamps();
        }); */
        Schema::create('detalle_extras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parte_detalle_id')
                  ->constrained('parte_detalles')
                  ->cascadeOnDelete();
            $table->string('clave', 100);
            $table->text('valor')->nullable();
            $table->timestamps();
            $table->index(['parte_detalle_id', 'clave'], 'detalle_extras_detalle_clave_idx');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_extras');
    }
};
