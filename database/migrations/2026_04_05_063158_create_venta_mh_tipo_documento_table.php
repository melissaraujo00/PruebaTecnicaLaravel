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
        Schema::create('venta_mh_tipo_documento', function (Blueprint $table) {
            $table->bigIncrements('id_tipo_documento');
            $table->string('tipo_documento');
            $table->string('cod_tipo_documento');
            $table->string('estado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venta_mh_tipo_documento');
    }
};
