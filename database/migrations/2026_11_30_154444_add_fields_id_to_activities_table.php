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
        Schema::table('activities', function (Blueprint $table) {
            $table->string('frecuency', 10)->after('description');
            $table->json('weekdays')->nullable()->after('frecuency');
            $table->time('start_time')->nullable()->after('weekdays');
            $table->integer('start_month')->nullable()->after('start_time');
            $table->boolean('is_active')->default(1)->after('start_month');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn('frecuency');
            $table->dropColumn('weekdays');
            $table->dropColumn('start_time');
            $table->dropColumn('start_month');
            $table->dropColumn('is_active');
        });
    }
};
