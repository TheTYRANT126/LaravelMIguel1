<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('proveedor', function (Blueprint $t) { $t->increments('id_proveedor'); $t->string('razon_social',150); $t->string('rfc',13); $t->string('direccion'); $t->string('telefono',25); $t->boolean('estado')->default(true); });
  Schema::create('cliente', function (Blueprint $t) { $t->increments('id_cliente'); $t->string('nombre',150); $t->boolean('estado')->default(true); });
  Schema::create('producto', function (Blueprint $t) { $t->increments('id_producto'); $t->string('nombre',150); $t->decimal('precio',10,2); $t->unsignedInteger('existencias'); $t->boolean('estado')->default(true); $t->unsignedInteger('id_proveedor'); $t->string('u_medida',30); $t->foreign('id_proveedor')->references('id_proveedor')->on('proveedor'); });
  Schema::create('venta', function (Blueprint $t) { $t->increments('id_venta'); $t->dateTime('fecha_venta'); $t->unsignedInteger('id_cliente'); $t->foreign('id_cliente')->references('id_cliente')->on('cliente'); });
  Schema::create('det_venta', function (Blueprint $t) { $t->increments('id_detalle'); $t->unsignedInteger('id_producto'); $t->unsignedInteger('id_venta'); $t->unsignedInteger('cantidad'); $t->decimal('precio_h',10,2); $t->foreign('id_producto')->references('id_producto')->on('producto'); $t->foreign('id_venta')->references('id_venta')->on('venta'); });
 }
 public function down(): void { foreach (['det_venta','venta','producto','cliente','proveedor'] as $table) Schema::dropIfExists($table); }
};
