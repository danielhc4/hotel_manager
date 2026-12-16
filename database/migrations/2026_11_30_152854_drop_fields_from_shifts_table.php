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
        Schema::table('shifts', function (Blueprint $table) {
            $table->dropColumn('monday_shift_entry');
            $table->dropColumn('monday_shift_ending');
            $table->dropColumn('tuesday_shift_entry');
            $table->dropColumn('tuesday_shift_ending');
            $table->dropColumn('wednesday_shift_entry');
            $table->dropColumn('wednesday_shift_ending');
            $table->dropColumn('thursday_shift_entry');
            $table->dropColumn('thursday_shift_ending');
            $table->dropColumn('friday_shift_entry');
            $table->dropColumn('friday_shift_ending');
            $table->dropColumn('saturday_shift_entry');
            $table->dropColumn('saturday_shift_ending');
            $table->dropColumn('sunday_shift_entry');
            $table->dropColumn('sunday_shift_ending');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shifts', function (Blueprint $table) {
            $table->time('monday_shift_entry')->nullable();
            $table->time('monday_shift_ending')->nullable();
            $table->time('tuesday_shift_entry')->nullable();
            $table->time('tuesday_shift_ending')->nullable();
            $table->time('wednesday_shift_entry')->nullable();
            $table->time('wednesday_shift_ending')->nullable();
            $table->time('thursday_shift_entry')->nullable();
            $table->time('thursday_shift_ending')->nullable();
            $table->time('friday_shift_entry')->nullable();
            $table->time('friday_shift_ending')->nullable();
            $table->time('saturday_shift_entry')->nullable();
            $table->time('saturday_shift_ending')->nullable();
            $table->time('sunday_shift_entry')->nullable();
            $table->time('sunday_shift_ending')->nullable();
        });
    }
};
