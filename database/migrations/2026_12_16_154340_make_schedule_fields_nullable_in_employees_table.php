<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @var array<int, string>
     */
    private array $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

    /**
     * Un día de descanso pasa de guardarse como 00:00 – 00:00 a guardarse como NULL – NULL.
     */
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            foreach ($this->days as $day) {
                $table->time("{$day}_entry")->nullable()->default(null)->change();
                $table->time("{$day}_ending")->nullable()->default(null)->change();
            }
        });

        foreach ($this->days as $day) {
            DB::table('employees')
                ->where("{$day}_entry", '00:00:00')
                ->where("{$day}_ending", '00:00:00')
                ->update(["{$day}_entry" => null, "{$day}_ending" => null]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach ($this->days as $day) {
            DB::table('employees')->whereNull("{$day}_entry")->update(["{$day}_entry" => '00:00:00']);
            DB::table('employees')->whereNull("{$day}_ending")->update(["{$day}_ending" => '00:00:00']);
        }

        Schema::table('employees', function (Blueprint $table) {
            foreach ($this->days as $day) {
                $table->time("{$day}_entry")->nullable(false)->default('00:00')->change();
                $table->time("{$day}_ending")->nullable(false)->default('00:00')->change();
            }
        });
    }
};
