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
        Schema::create('promociones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre',100)->unique();
            $table->string('slug',100)->unique();
            $table->string('title',100);
            $table->text('descripcion',100);
            $table->string('imagen',100);
            $table->text('detalles');
            $table->decimal('precio',20,2);
            $table ->decimal('precio_anterior',20,2)->nullable();
            $table ->decimal('porcentaje',5,2)->nullable();
            $table->integer('orden')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promociones');
    }
};
