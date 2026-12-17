<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('zonas', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('posicion')->default(1);
            $table->string('nombre', 100);
            $table->string('slug')->unique();
            $table->text('descripcion')->nullable();
            $table->string('icono', 100)->default('bi bi-geo-alt');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zonas');
    }
};
