<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Horario programado del empleado para el turno del registro, junto a la entrada y salida reales.
     */
    public function up(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
            $table->datetime('employee_shift_entry')->nullable()->after('employees_id');
            $table->datetime('employee_shift_ending')->nullable()->after('employee_shift_entry');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
            $table->dropColumn(['employee_shift_entry', 'employee_shift_ending']);
        });
    }
};
