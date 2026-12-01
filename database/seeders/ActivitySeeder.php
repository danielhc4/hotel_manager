<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Daily

        // Actividad diaria que inicia a las 00:00
        Activity::create([
            'name'              => 'Revisar luces apagadas',
            'description'       => 'Revisar que las luces estén apagadas',
            'frecuency'         => 'daily',
        ]);

        // Actividad diaria que inicia a las 13:00
        Activity::create([
            'name'              => 'Revisar luces apagadas',
            'description'       => 'Revisar que las luces estén apagadas',
            'frecuency'         => 'daily',
            'start_time'        => '13:00:00'
        ]);

        // Actividad diaria que inicia a la hora que inicia el turno con id 1
        Activity::create([
            'name'              => 'Revisar luces apagadas',
            'description'       => 'Revisar que las luces estén apagadas',
            'frecuency'         => 'daily',
            'shifts_id'         => 1
        ]);


        // Weekly
        // Actividad semanal que inicia a inicio de semana (lunes)
        Activity::create([
            'name'              => 'Recibir carrito de servicio habilitado y limpio',
            'description'       => 'Recibir y revisar que el carrito de servicio habilitado y limpio para su uso',
            'frecuency'         => 'weekly'
        ]);

        // Actividad semanal que inicia el lunes (de forma explicita)
        Activity::create([
            'name'              => 'Recibir carrito de servicio habilitado y limpio',
            'description'       => 'Recibir y revisar que el carrito de servicio habilitado y limpio para su uso',
            'frecuency'         => 'weekly',
            'weekdays'          => json_encode([1])
        ]);

        // Actividad semanal que inicia el miércoles a las 3pm
        Activity::create([
            'name'              => 'Recibir carrito de servicio habilitado y limpio',
            'description'       => 'Recibir y revisar que el carrito de servicio habilitado y limpio para su uso',
            'frecuency'         => 'weekly',
            'weekdays'          => json_encode([3]),
            'start_time'        => '15:00:00'
        ]);

        // Actividad semanal que inicia el viernes a la hora que inicia el turno con id 2
        Activity::create([
            'name'              => 'Recibir carrito de servicio habilitado y limpio',
            'description'       => 'Recibir y revisar que el carrito de servicio habilitado y limpio para su uso',
            'frecuency'         => 'weekly',
            'weekdays'          => json_encode([4]),
            'shifts_id'         => 2
        ]);

        // Monthly
        // Actividad mensual que inicia el primer día de cada mes
        // ¡NOTA! No se puede establecer un día en particular ya que si el usuario
        // elige día 31 de cada mes, hay que considerar que hay meses que terminan en
        // 30 o 28 para el caso de febrero
        Activity::create([
            'name'              => 'Limpiar departamento',
            'description'       => 'Realizar la limpieza del departamento',
            'frecuency'         => 'monthly'
        ]);

        // Bimonthly
        // Actividad bimestral que inicia el primer día de cada dos meses iniciando en enero
        Activity::create([
            'name'              => 'Limpiar departamento',
            'description'       => 'Realizar la limpieza del departamento',
            'frecuency'         => 'bimonthly',
        ]);
        // Actividad bimestral que inicia el primer día de cada dos meses iniciando en febrero
        Activity::create([
            'name'              => 'Limpiar departamento',
            'description'       => 'Realizar la limpieza del departamento',
            'frecuency'         => 'bimonthly',
            'start_month'       => 2
        ]);

        // Actividad semestral
        // Actividad bimestral que inicia el primer día de cada seis meses iniciando en enero
        Activity::create([
            'name'              => 'Limpiar departamento',
            'description'       => 'Realizar la limpieza del departamento',
            'frecuency'         => 'semiannual'
        ]);
        // Actividad bimestral que inicia el primer día de cada seis meses iniciando en marzo
        Activity::create([
            'name'              => 'Limpiar departamento',
            'description'       => 'Realizar la limpieza del departamento',
            'frecuency'         => 'semiannual',
            'start_month'       => 3
        ]);

    }
}
