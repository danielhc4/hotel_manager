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
        Schema::table('checklist', function (Blueprint $table) {
            $table->integer('employee_id')->nullable()->after('activities_id');
            $table->datetime('reminder')->nullable()->after('employee_id');
            $table->boolean('completed')->default(0)->after('reminder');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('checklist', function (Blueprint $table) {
            $table->dropColumn('employee_id');
            $table->dropColumn('reminder');
            $table->dropColumn('completed');
        });
    }
};
