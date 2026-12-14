<template>

	<div class="row h-100">
		<div class="col-12 h-100">
			<div class="card rounded-4 h-100">
				<div class="card-body d-flex flex-column overflow-hidden">
					<div class="d-flex justify-content-between">
						<div>
							<h5 class="card-title">Asistencia</h5>
						</div>
					</div>
					<div class="flex-grow-1 overflow-auto">
						<table class="table hm-table">
							<thead>
								<tr>
									<th scope="col" class="text-left">Empleado</th>
									<th scope="col" class="text-left">Departamento</th>
									<th scope="col" class="text-left">Fecha</th>
									<th scope="col" class="text-left">Entrada</th>
									<th scope="col" class="text-left">Salida</th>
									<th scope="col" class="text-left">Horas trabajadas</th>
								</tr>
							</thead>
							<tbody>
								<tr v-for="registro in registros" :key="registro.id">
									<td>
										<div class="hm-table-cell">
											<div class="hm-avatar">
												{{ registro.employee.first_name.charAt(0) + registro.employee.paternal_surename.charAt(0) }}
											</div>
											<div class="hm-info">
												{{ registro.employee.first_name }} {{ registro.employee.middle_name }} {{ registro.employee.paternal_surename }} {{ registro.employee.maternal_surename }}
											</div>
										</div>
									</td>
									<td><span class="badge rounded-pill border hm-table-badge hm-table-badge-color-sort">{{ registro.employee.department.name }}</span></td>
									<td>{{ format_date(registro.entry) }}</td>
									<td>{{ format_time(registro.entry) }}</td>
									<td>{{ format_time(registro.ending) }}</td>
									<td>{{ worked_hours(registro.entry, registro.ending) }}</td>
								</tr>
								<tr v-if="registros.length === 0">
									<td colspan="6" class="text-center text-secondary">No hay registros de asistencia</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>

</template>
<script setup>
import { ref, onMounted } from 'vue';

const registros = ref([]);

const headers = {
	'Accept': 'application/json'
};

// MySQL devuelve "YYYY-MM-DD HH:MM:SS"; se reemplaza el espacio para que Date lo interprete como hora local
const to_date = (value) => new Date(value.replace(' ', 'T'));

const date_formatter = new Intl.DateTimeFormat('es-MX', { day: '2-digit', month: 'short', year: 'numeric' });
const format_date = (value) => value ? date_formatter.format(to_date(value)) : '—';

// Muestra solo HH:MM
const format_time = (value) => value ? value.slice(11, 16) : '—';

// Diferencia entre entrada y salida en formato "8 h 30 min"
const worked_hours = (entry, ending) => {
	if (!entry || !ending) {
		return '—';
	}
	const minutes = Math.round((to_date(ending) - to_date(entry)) / 60000);
	if (minutes < 0) {
		return '—';
	}
	return `${Math.floor(minutes / 60)} h ${String(minutes % 60).padStart(2, '0')} min`;
};

onMounted(async () => {
	load_records();
});

async function load_records () {
	const { data } = await axios.get('/api/attendance', headers);
	registros.value = data;
};
</script>
