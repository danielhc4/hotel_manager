<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Depende de los registros creados por ShiftSeeder y EmployeeSeeder.
     * Los IDs 1, 2, 4 y 8 se usan en ChecklistSeeder y ChecklistNotesSeeder.
     *
     * weekdays usa la numeración ISO: 1 = lunes … 7 = domingo.
     * Si una actividad no tiene start_time ni shifts_id, se registra en cuanto corre app:load-activities.
     */
    public function run(): void
    {
        // Daily

        // 1. Diaria, al iniciar el primer turno de día
        Activity::create([
            'name' => 'Revisar luces apagadas',
            'description' => 'Revisar que las luces de pasillos y áreas comunes estén apagadas al inicio del turno',
            'frecuency' => 'daily',
            'shifts_id' => 1,
        ]);

        // 2. Diaria a las 13:00, asignada a Jorge (Lavandería)
        Activity::create([
            'name' => 'Recolectar ropa de cama',
            'description' => 'Recolectar la ropa de cama de las habitaciones desocupadas y llevarla a lavandería',
            'frecuency' => 'daily',
            'start_time' => '13:00:00',
            'employees_id' => 2,
        ]);

        // 3. Diaria, al iniciar el turno de noche
        Activity::create([
            'name' => 'Ronda de seguridad nocturna',
            'description' => 'Recorrer accesos, estacionamiento y áreas comunes verificando puertas y ventanas cerradas',
            'frecuency' => 'daily',
            'shifts_id' => 3,
        ]);

        // Weekly

        // 4. Semanal los lunes, asignada a Héctor (Auxiliar)
        Activity::create([
            'name' => 'Recibir carrito de servicio habilitado y limpio',
            'description' => 'Recibir y revisar que el carrito de servicio esté habilitado y limpio para su uso',
            'frecuency' => 'weekly',
            'weekdays' => json_encode([1]),
            'employees_id' => 3,
        ]);

        // 5. Semanal lunes, miércoles y viernes a las 15:00
        Activity::create([
            'name' => 'Lavar toallas de alberca',
            'description' => 'Lavar y desinfectar las toallas del área de alberca',
            'frecuency' => 'weekly',
            'weekdays' => json_encode([1, 3, 5]),
            'start_time' => '15:00:00',
        ]);

        // 6. Semanal los sábados, al iniciar el segundo turno, asignada a Carmen (Jefe de turno)
        Activity::create([
            'name' => 'Revisar inventario de blancos',
            'description' => 'Contar sábanas, fundas y toallas disponibles y reportar faltantes',
            'frecuency' => 'weekly',
            'weekdays' => json_encode([6]),
            'shifts_id' => 2,
            'employees_id' => 5,
        ]);

        // 7. Semanal sin día específico: una vez en cualquier día de la semana
        Activity::create([
            'name' => 'Reunión de seguimiento con el personal',
            'description' => 'Revisar pendientes de la semana con el personal del turno',
            'frecuency' => 'weekly',
            'employees_id' => 5,
        ]);

        // Monthly

        // 8. Mensual, el primer día de cada mes
        Activity::create([
            'name' => 'Limpieza profunda del departamento',
            'description' => 'Realizar la limpieza profunda del área de trabajo del departamento',
            'frecuency' => 'monthly',
        ]);

        // 9. Mensual, asignada a Esteban (Auxiliar)
        Activity::create([
            'name' => 'Mantenimiento preventivo de lavadoras y secadoras',
            'description' => 'Limpiar filtros, revisar mangueras y reportar fallas de los equipos de lavandería',
            'frecuency' => 'monthly',
            'employees_id' => 6,
        ]);

        // Bimonthly

        // 10. Bimestral iniciando en enero (ene-feb, mar-abr, ...)
        Activity::create([
            'name' => 'Fumigación de áreas comunes',
            'description' => 'Coordinar la fumigación de pasillos, lobby y jardines',
            'frecuency' => 'bimonthly',
        ]);

        // 11. Bimestral iniciando en febrero (feb-mar, abr-may, ...)
        Activity::create([
            'name' => 'Revisión de extintores',
            'description' => 'Verificar presión, fecha de vencimiento y señalización de los extintores',
            'frecuency' => 'bimonthly',
            'start_month' => 2,
        ]);

        // Semiannual

        // 12. Semestral iniciando en enero (ene-jun, jul-dic)
        Activity::create([
            'name' => 'Lavado de cortinas y colchas',
            'description' => 'Desmontar y lavar cortinas y colchas de todas las habitaciones',
            'frecuency' => 'semiannual',
        ]);

        // 13. Semestral iniciando en marzo (mar-ago, sep-feb), asignada a Carmen (Jefe de turno)
        Activity::create([
            'name' => 'Inventario general de mobiliario',
            'description' => 'Revisar el estado del mobiliario de habitaciones y áreas comunes',
            'frecuency' => 'semiannual',
            'start_month' => 3,
            'employees_id' => 5,
        ]);

        // Inactive

        // 14. Diaria desactivada: app:load-activities no la registra
        Activity::create([
            'name' => 'Preparar café en el lobby',
            'description' => 'Preparar y abastecer la estación de café del lobby',
            'frecuency' => 'daily',
            'start_time' => '07:00:00',
            'is_active' => false,
        ]);
    }
}
