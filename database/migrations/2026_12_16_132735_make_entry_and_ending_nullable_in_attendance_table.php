<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Permite registrar días en los que el checador solo tiene la entrada o la salida.
     */
    public function up(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
            $table->datetime('entry')->nullable()->change();
            $table->datetime('ending')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
            $table->datetime('entry')->nullable(false)->change();
            $table->datetime('ending')->nullable(false)->change();
        });
    }
};
