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
            $table->time('monday_entry')->default('00:00')->after('state');
            $table->time('monday_ending')->default('00:00')->after('monday_entry');
            $table->time('tuesday_entry')->default('00:00')->after('monday_ending');
            $table->time('tuesday_ending')->default('00:00')->after('tuesday_entry');
            $table->time('wednesday_entry')->default('00:00')->after('tuesday_ending');
            $table->time('wednesday_ending')->default('00:00')->after('wednesday_entry');
            $table->time('thursday_entry')->default('00:00')->after('wednesday_ending');
            $table->time('thursday_ending')->default('00:00')->after('thursday_entry');
            $table->time('friday_entry')->default('00:00')->after('thursday_ending');
            $table->time('friday_ending')->default('00:00')->after('friday_entry');
            $table->time('saturday_entry')->default('00:00')->after('friday_ending');
            $table->time('saturday_ending')->default('00:00')->after('saturday_entry');
            $table->time('sunday_entry')->default('00:00')->after('saturday_ending');
            $table->time('sunday_ending')->default('00:00')->after('sunday_entry');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('monday_entry');
            $table->dropColumn('monday_ending');
            $table->dropColumn('tuesday_entry');
            $table->dropColumn('tuesday_ending');
            $table->dropColumn('wednesday_entry');
            $table->dropColumn('wednesday_ending');
            $table->dropColumn('thursday_entry');
            $table->dropColumn('thursday_ending');
            $table->dropColumn('friday_entry');
            $table->dropColumn('friday_ending');
            $table->dropColumn('saturday_entry');
            $table->dropColumn('saturday_ending');
            $table->dropColumn('sunday_entry');
            $table->dropColumn('sunday_ending');
        });
    }
};
