<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            // Como no existe la foreign key, NO hacemos dropForeign
            // Solo cambiamos la columna a nullable
            $table->unsignedBigInteger('pago_id')->nullable()->change();

            // Agregamos la foreign key ahora sí
            $table->foreign('pago_id')->references('id')->on('pagos')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            // Eliminamos la foreign key solo si existe
            DB::statement('ALTER TABLE pedidos DROP FOREIGN KEY IF EXISTS pedidos_pago_id_foreign');

            // Volvemos a ponerla como NOT NULL
            $table->unsignedBigInteger('pago_id')->nullable(false)->change();

            // Y recreamos la foreign key
            $table->foreign('pago_id')->references('id')->on('pagos')->onDelete('cascade');
        });
    }
};