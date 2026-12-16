<template>

	<div class="row h-100">
		<div class="col-12 h-100">
			<div class="card rounded-4 h-100">
				<div class="card-body d-flex flex-column overflow-hidden">
					<div class="d-flex justify-content-between">
						<div>
							<h5 class="card-title">Asistencia</h5>
						</div>
						<div>
							<button type="button" class="btn hm-button-oak" data-bs-toggle="modal" data-bs-target="#upload-modal">
								Cargar archivo de horarios
							</button>
						</div>
					</div>
					<form class="row g-2 align-items-end mb-3" @submit.prevent="load_records(1)">
						<div class="col-auto">
							<label for="filter_date_from" class="form-label">Desde</label>
							<input type="date" id="filter_date_from" class="form-control hm-input" v-model="filters.date_from" :max="filters.date_to || undefined">
						</div>
						<div class="col-auto">
							<label for="filter_date_to" class="form-label">Hasta</label>
							<input type="date" id="filter_date_to" class="form-control hm-input" v-model="filters.date_to" :min="filters.date_from || undefined">
						</div>
						<div class="col-auto">
							<label for="filter_department" class="form-label">Departamento</label>
							<div class="hm-select-wrap">
								<select id="filter_department" class="form-select" v-model="filters.departments_id" @change="on_department_change">
									<option :value="null">Todos</option>
									<option v-for="department in departments" :key="department.id" :value="department.id">{{ department.name }}</option>
								</select>
								<svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"></path></svg>
							</div>
						</div>
						<div class="col-auto">
							<label for="filter_employee" class="form-label">Empleado</label>
							<div class="hm-select-wrap">
								<select id="filter_employee" class="form-select" v-model="filters.employees_id">
									<option :value="null">Todos</option>
									<option v-for="employee in filtered_employees" :key="employee.id" :value="employee.id">{{ employee_name(employee) }}</option>
								</select>
								<svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"></path></svg>
							</div>
						</div>
						<div class="col-auto">
							<button type="submit" class="btn hm-button-oak">Filtrar</button>
						</div>
						<div class="col-auto">
							<button type="button" class="btn hm-button-coral" :disabled="!has_filters" @click="clear_filters()">Limpiar</button>
						</div>
					</form>
					<div class="flex-grow-1 overflow-auto">
						<table class="table hm-table">
							<thead>
								<tr>
									<th scope="col" class="text-left">Empleado</th>
									<th scope="col" class="text-left">Departamento</th>
									<th scope="col" class="text-left">Fecha</th>
									<th scope="col" class="text-left">Horario</th>
									<th scope="col" class="text-left">Entrada</th>
									<th scope="col" class="text-left">Estado de entrada</th>
									<th scope="col" class="text-left">Salida</th>
									<th scope="col" class="text-left">Estado de salida</th>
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
									<td><span class="badge rounded-pill border hm-table-badge" :class="department_badge_class(registro.employee.departments_id)">{{ registro.employee.department.name }}</span></td>
									<td>{{ format_date(registro.real_entry ?? registro.employee_shift_entry) }}</td>
									<td>{{ format_schedule(registro.employee_shift_entry, registro.employee_shift_ending) }}</td>
									<td>{{ format_time(registro.real_entry) }}</td>
									<td>
										<span class="badge rounded-pill border hm-table-badge" :class="`hm-table-badge-color-${entry_status(registro).color}`">{{ entry_status(registro).label }}</span>
									</td>
									<td>{{ format_time(registro.real_ending) }}</td>
									<td>
										<span class="badge rounded-pill border hm-table-badge" :class="`hm-table-badge-color-${ending_status(registro).color}`">{{ ending_status(registro).label }}</span>
									</td>
									<td>{{ worked_hours(registro.real_entry, registro.real_ending) }}</td>
								</tr>
								<tr v-if="registros.length === 0">
									<td colspan="9" class="text-center text-secondary">No hay registros de asistencia</td>
								</tr>
							</tbody>
						</table>
					</div>
					<nav class="d-flex justify-content-between align-items-center pt-2">
						<small>Página {{ pagination.current_page }} de {{ pagination.last_page }} · {{ pagination.total }} registros</small>
						<div class="btn-group">
							<button type="button" class="btn btn-sm hm-button-oak" :disabled="is_first_page" @click="load_records(1)" title="Más recientes">
								&laquo;
							</button>
							<button type="button" class="btn btn-sm hm-button-oak" :disabled="is_first_page" @click="load_records(pagination.current_page - 1)" title="Recientes">
								&lsaquo;
							</button>
							<button v-for="page in visible_pages" :key="page" type="button" class="btn btn-sm hm-button-oak" :class="{ active: page === pagination.current_page }" @click="load_records(page)">
								{{ page }}
							</button>
							<button type="button" class="btn btn-sm hm-button-oak" :disabled="is_last_page" @click="load_records(pagination.current_page + 1)" title="Anteriores">
								&rsaquo;
							</button>
							<button type="button" class="btn btn-sm hm-button-oak" :disabled="is_last_page" @click="load_records(pagination.last_page)" title="Más antiguos">
								&raquo;
							</button>
						</div>
					</nav>
				</div>
			</div>
		</div>
	</div>

	<!-- Modal Upload -->
	<div class="modal " id="upload-modal" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<form @submit.prevent="fupload">
					<div class="modal-header">
						<h1 class="modal-title fs-5">Cargar archivo de horarios</h1>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="clear_form()"></button>
					</div>
					<div class="modal-body">
						<div class="mb-3">
							<label for="upload_attendance_file" class="form-label">Archivo (.xlsx o .dat)</label>
							<input type="file" id="upload_attendance_file" ref="file_input" class="form-control hm-input" accept=".xlsx,.dat" @change="on_file_change">
						</div>
						<div v-if="upload_error" class="alert alert-danger mb-0">{{ upload_error }}</div>
						<div v-if="upload_result" class="alert alert-success mb-0">
							<div>Registros creados: <b>{{ upload_result.created }}</b></div>
							<div>Registros actualizados: <b>{{ upload_result.updated }}</b></div>
							<div>Filas omitidas: <b>{{ upload_result.skipped.length }}</b></div>
							<ul v-if="upload_result.skipped.length" class="mt-2 mb-0 small overflow-auto" style="max-height: 200px;">
								<li v-for="item in upload_result.skipped" :key="item.row">Fila {{ item.row }}: {{ item.reason }}</li>
							</ul>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn hm-button-coral" data-bs-dismiss="modal" @click="clear_form()">Cerrar</button>
						<button type="submit" class="btn hm-button-oak" :disabled="!attendance_file || uploading">{{ uploading ? 'Cargando...' : 'Cargar' }}</button>
					</div>
				</form>
			</div>
		</div>
	</div>

</template>
<script setup>
import { ref, computed, onMounted } from 'vue';
import { department_badge_class } from '../department_badge';

const registros = ref([]);
const pagination = ref({
	current_page: 1,
	last_page: 1,
	total: 0
});

const is_first_page = computed(() => pagination.value.current_page <= 1);
const is_last_page = computed(() => pagination.value.current_page >= pagination.value.last_page);

// Hasta 5 números de página alrededor de la página actual
const visible_pages = computed(() => {
	const { current_page, last_page } = pagination.value;
	const first = Math.max(1, Math.min(current_page - 2, last_page - 4));
	const last = Math.min(last_page, first + 4);
	const pages = [];

	for (let page = first; page <= last; page++) {
		pages.push(page);
	}

	return pages;
});
const attendance_file = ref(null);
const file_input = ref(null);
const uploading = ref(false);
const upload_result = ref(null);
const upload_error = ref(null);

const headers = {
	'Accept': 'application/json'
};

// MySQL devuelve "YYYY-MM-DD HH:MM:SS"; se reemplaza el espacio para que Date lo interprete como hora local
const to_date = (value) => new Date(value.replace(' ', 'T'));

const date_formatter = new Intl.DateTimeFormat('es-MX', { day: '2-digit', month: 'short', year: 'numeric' });
const format_date = (value) => value ? date_formatter.format(to_date(value)) : '—';

// Muestra solo HH:MM
const format_time = (value) => value ? value.slice(11, 16) : '—';

// Horario programado del turno en formato "08:00 – 16:00"
const format_schedule = (entry, ending) => entry && ending ? `${format_time(entry)} – ${format_time(ending)}` : '—';

// Minutos en formato "1 h 05 min" o "12 min"
const format_minutes = (minutes) => minutes >= 60
	? `${Math.floor(minutes / 60)} h ${String(minutes % 60).padStart(2, '0')} min`
	: `${minutes} min`;

// Retardo: la entrada real es posterior a la entrada programada
const entry_status = (registro) => {
	if (!registro.real_entry) {
		return { label: 'Sin registro de entrada', color: 'coral' };
	}
	if (!registro.employee_shift_entry) {
		return { label: 'Sin horario', color: 'slate' };
	}
	const minutes = Math.floor((to_date(registro.real_entry) - to_date(registro.employee_shift_entry)) / 60000);
	return minutes > 0
		? { label: `Retardo de ${format_minutes(minutes)}`, color: 'gold' }
		: { label: 'A tiempo', color: 'oak' };
};

// Salida anticipada: la salida real es anterior a la salida programada
const ending_status = (registro) => {
	if (!registro.real_ending) {
		return { label: 'Sin registro de salida', color: 'coral' };
	}
	if (!registro.employee_shift_ending) {
		return { label: 'Sin horario', color: 'slate' };
	}
	const minutes = Math.floor((to_date(registro.employee_shift_ending) - to_date(registro.real_ending)) / 60000);
	return minutes > 0
		? { label: `Salida anticipada de ${format_minutes(minutes)}`, color: 'gold' }
		: { label: 'A tiempo', color: 'oak' };
};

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
	load_filter_options();
});

const employees = ref([]);
const departments = ref([]);

// Fechas en formato YYYY-MM-DD y catálogos por id; vacíos = sin filtro
const empty_filters = () => ({
	date_from: '',
	date_to: '',
	employees_id: null,
	departments_id: null
});
const filters = ref(empty_filters());

const has_filters = computed(() => Object.values(filters.value).some((value) => value !== '' && value !== null));

// Con un departamento elegido, solo se ofrecen sus empleados
const filtered_employees = computed(() => filters.value.departments_id === null
	? employees.value
	: employees.value.filter((employee) => employee.departments_id === filters.value.departments_id));

const employee_name = (employee) => [employee.first_name, employee.middle_name, employee.paternal_surename, employee.maternal_surename].filter(Boolean).join(' ');

// Si el empleado elegido no pertenece al nuevo departamento, se quita
function on_department_change() {
	if (!filtered_employees.value.some((employee) => employee.id === filters.value.employees_id)) {
		filters.value.employees_id = null;
	}
};

async function load_filter_options() {
	const [employees_response, departments_response] = await Promise.all([
		axios.get('/api/employees', { headers }),
		axios.get('/api/departments', { headers })
	]);
	employees.value = employees_response.data;
	departments.value = departments_response.data;
};

function clear_filters() {
	filters.value = empty_filters();
	load_records(1);
};

async function load_records (page = 1) {
	const params = { page };
	Object.entries(filters.value).forEach(([key, value]) => {
		if (value !== '' && value !== null) {
			params[key] = value;
		}
	});
	const { data } = await axios.get('/api/attendance', { headers, params });
	registros.value = data.data;
	pagination.value = {
		current_page: data.current_page,
		last_page: data.last_page,
		total: data.total
	};
};

function on_file_change(event) {
	attendance_file.value = event.target.files[0] ?? null;
};

function clear_form() {
	attendance_file.value = null;
	upload_result.value = null;
	upload_error.value = null;
	if (file_input.value) {
		file_input.value.value = '';
	}
};

const fupload = async () => {
	const form_data = new FormData();
	form_data.append('file', attendance_file.value);

	uploading.value = true;
	upload_result.value = null;
	upload_error.value = null;

	try {
		const { data } = await axios.post('/api/attendance_upload', form_data, { headers });
		upload_result.value = data;
		attendance_file.value = null;
		file_input.value.value = '';
		load_records();
	}
	catch (error) {
		upload_error.value = error.response?.data?.errors?.file?.[0]
			?? error.response?.data?.message
			?? 'No se pudo cargar el archivo. Intente nuevamente.';
	}
	finally {
		uploading.value = false;
	}
};
</script>
