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
        Schema::table('employees', function (Blueprint $table) {
            $table->time('monday_entry')->default('00:00');
            $table->time('monday_ending')->default('00:00');
            $table->time('tuesday_entry')->default('00:00');
            $table->time('tuesday_ending')->default('00:00');
            $table->time('wednesday_entry')->default('00:00');
            $table->time('wednesday_ending')->default('00:00');
            $table->time('thursday_entry')->default('00:00');
            $table->time('thursday_ending')->default('00:00');
            $table->time('friday_entry')->default('00:00');
            $table->time('friday_ending')->default('00:00');
            $table->time('saturday_entry')->default('00:00');
            $table->time('saturday_ending')->default('00:00');
            $table->time('sunday_entry')->default('00:00');
            $table->time('sunday_ending')->default('00:00');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            //
        });
    }
};
