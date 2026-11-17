<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('constancias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('postulacion_id')->unique()->constrained('postulaciones')->cascadeOnDelete();
            $table->string('codigo')->unique();
            $table->unsignedInteger('horas');
            $table->date('emitida_en');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('constancias');
    }
};
