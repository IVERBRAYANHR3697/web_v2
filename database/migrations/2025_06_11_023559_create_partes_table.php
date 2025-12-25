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
        Schema::create('partes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('departamento_id')->constrained('departamentos');
            $table->foreignId('staff_id')->nullable()->constrained('staff')->cascadeOnDelete();
            $table->timestampTz('date')->nullable();
            $table->string('image')->nullable();
            $table->boolean('verify')->default(false);
            $table->boolean('approved')->default(false);
            $table->decimal('p_real', 5, 4)->nullable();
            $table->decimal('p_forge', 5, 4)->nullable();
            $table->timestamps();
        });
    }   

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partes');
    }
};
