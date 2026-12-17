<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paquetes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zona_id')->constrained('zonas')->cascadeOnDelete();
            $table->unsignedInteger('posicion')->default(1);
            $table->string('nombre', 100);
            $table->unsignedInteger('megas');
            $table->decimal('precio', 10, 2);
            $table->text('caracteristicas')->nullable();
            $table->timestamps();

            $table->index(['zona_id', 'posicion']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paquetes');
    }
};
