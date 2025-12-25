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
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('grade');
            $table->string('cimilitar')->unique()->nullable();
            $table->string('name');
            $table->string('pat_surname')->nullable();
            $table->string('mat_surname')->nullable();
            $table->string('rango')->nullable();
            $table->string('code')->nullable();
            $table->foreignId('departamento_id')->constrained('departamentos');
            $table->foreignId('seccion_id')
                ->nullable()
                ->constrained('secciones')
                ->nullOnDelete();
            $table->foreignId('especialidad_id')
                  ->nullable()
                  ->constrained('especialidades')
                  ->nullOnDelete();
            $table->foreignId('arma_id')
                  ->nullable()
                  ->constrained('armas')
                  ->nullOnDelete();
            $table->boolean('status')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
