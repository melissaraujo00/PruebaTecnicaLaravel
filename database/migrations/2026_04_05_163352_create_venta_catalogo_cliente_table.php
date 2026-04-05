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
        Schema::create('venta_catalogo_cliente', function (Blueprint $table) {
            $table->bigIncrements('id_catalogo_cliente');
            $table->integer('cod_tipo_documento')->nullable();
            $table->string('dui_nit')->nullable();
            $table->string('nrc')->nullable();
            $table->string('nombre')->nullable();
            $table->string('nombre_comercial')->nullable();
            $table->string('telefono')->nullable();
            $table->string('correo')->nullable();
            $table->string('direccion')->nullable();
            $table->string('ciudad')->nullable();
            $table->string('region')->nullable();
            $table->integer('cod_actividad_economica')->nullable();
            $table->integer('cod_departamento')->nullable();
            $table->integer('cod_municipio')->nullable();
            $table->integer('fk_id_tipo_contribuyente')->nullable();
            $table->integer('tipo_persona')->nullable();
            $table->integer('fk_id_pais')->nullable();
            $table->text('descripcion_adicional')->nullable();
            $table->integer('tipo_cliente')->comment('este campo funcionara para activar los filtros del sistema dentro de la facturacion y dentro del mantenimiento de clientes...
                    1 = consumidor_final o factura electronica,
                    2 = creditos fiscales, notas de debito y notas de credito
                    3 = extranjeros o facturas de exportacion
                    4 = proveedores o facturas de sujeto excluido
                ');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venta_catalogo_cliente');
    }
};
