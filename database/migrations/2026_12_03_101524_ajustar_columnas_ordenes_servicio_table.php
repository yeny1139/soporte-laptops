<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ordenes_servicio', function (Blueprint $table) {
            $table->string('codigo_orden', 20)->unique()->nullable()->after('id');
            $table->string('accesorios', 255)->nullable()->after('problema_reportado');
            $table->foreignId('tecnico_id')->nullable()->change();
            $table->dateTime('fecha_ingreso')->useCurrent()->change();
            $table->dateTime('fecha_entrega_estimada')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('ordenes_servicio', function (Blueprint $table) {
            $table->dropUnique(['codigo_orden']);
            $table->dropColumn(['codigo_orden', 'accesorios']);
            $table->foreignId('tecnico_id')->nullable(false)->change();
            $table->dateTime('fecha_ingreso')->nullable(false)->change();
            $table->dateTime('fecha_entrega_estimada')->nullable(false)->change();
        });
    }
};