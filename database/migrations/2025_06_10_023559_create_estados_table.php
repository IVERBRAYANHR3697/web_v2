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
            Schema::create('estados', function (Blueprint $table) {
                $table->id();

                $table->foreignId('departamento_id')
                    ->nullable()
                    ->constrained('departamentos')
                    ->onDelete('cascade');

                $table->string('nombre');

                $table->string('grupo_tabla')->nullable();
                $table->timestamps();

                $table->unique(['departamento_id', 'nombre'], 'estados_dep_nombre_unique');
            });

            /* Schema::create('estados', function (Blueprint $table) {
                $table->id();
                $table->foreignId('departamento_id')
                    ->nullable()
                    ->constrained('departamentos')
                    ->onDelete('cascade');

                $table->string('nombre')->unique();
                $table->string('grupo_tabla')->nullable();
                $table->timestamps();

                $table->unique(['departamento_id', 'nombre']);
            }); */
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estados');
    }
};
