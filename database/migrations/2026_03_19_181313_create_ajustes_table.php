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
        Schema::create('ajustes', function (Blueprint $table) {
            $table->id();
            $table->string('title',100);
            $table->string('logo');
            $table->string('nombre',100);
            $table->string('slogan',100);
            $table->text('descripcion');
            $table->string('favicon',255);
            $table->string('direccion',100);
            $table->string('telefono_1',20);
            $table->string('telefono_2',20);
            $table->string('email', 35);
            $table->string('facebook',100);
            $table->string('instagram',100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ajustes');
    }
};
