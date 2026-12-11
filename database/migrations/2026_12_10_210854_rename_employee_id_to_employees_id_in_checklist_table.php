<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Renombra la columna para que coincida con el modelo Checklist, el comando
     * app:load-activities y el resto de las tablas (activities, checklist_notes).
     */
    public function up(): void
    {
        Schema::table('checklist', function (Blueprint $table) {
            $table->renameColumn('employee_id', 'employees_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('checklist', function (Blueprint $table) {
            $table->renameColumn('employees_id', 'employee_id');
        });
    }
};
