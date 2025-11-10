<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias_rbm', function (Blueprint $table) {
            $table->id(); // PK autoincremental, not null, unique
            $table->string('nombre')->unique();
            $table->string('descripcion');
            $table->integer('stock');
            $table->decimal('precio', 8, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categorias_rbm');
    }
};
