<template>

	<div class="row h-100">
		<div class="col-12 h-100">
			<div class="card rounded-4 h-100">
				<div class="card-body">
					<div class="d-flex justify-content-between">
						<div>
							<h5 class="card-title">Dashboard</h5>
						</div>
					</div>
					<div class="row">
						<div class="col-6">
							<h6 class="card-subtitle mb-3">Histórico de actividades</h6>
							<table class="table hm-table">
								<thead>
									<tr>
										<th scope="col" class="text-left">Actividad</th>
										<th scope="col" class="text-left">Frecuencia</th>
										<th scope="col" class="text-left">Fecha</th>
										<th scope="col" class="text-left">Primera nota</th>
										<th scope="col" class="text-left">Acciones</th>
									</tr>
								</thead>
								<tbody>
									<tr v-for="record in checklist_history" :key="record.checklist_id">
										<td><span class="hm-table-text-dark-bold">{{ record.activities_name }}</span></td>
										<td>
											<span class="badge hm-table-badge hm-table-badge-color-oak">
												{{ format_frequency(record.activities_frecuency) }}
											</span>
										</td>
										<td>{{ format_date(record.checklist_created_at) }}</td>
										<td>
											<span v-if="record.first_note_created_at">{{ format_date(record.first_note_created_at) }}</span>
											<span v-else class="badge hm-table-badge hm-table-badge-color-coral">Sin notas</span>
										</td>
										<td class="d-flex">
											<button @click="view_notes(record)" type="button" class="hm-icon-btn" data-bs-toggle="modal" data-bs-target="#history-notes-modal" title="Ver notas">
												<svg viewBox="0 0 24 24">
													<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
													<circle cx="12" cy="12" r="3"></circle>
												</svg>
											</button>
										</td>
									</tr>
									<tr v-if="checklist_history.length === 0">
										<td colspan="5" class="text-center">Sin actividades registradas</td>
									</tr>
								</tbody>
							</table>
							<nav class="d-flex justify-content-between align-items-center">
								<small>Página {{ pagination.current_page }} de {{ pagination.last_page }}</small>
								<div class="btn-group">
									<button type="button" class="btn btn-sm hm-button-oak" :disabled="is_first_page" @click="load_checklist_history(1)" title="Más recientes">
										&laquo;
									</button>
									<button type="button" class="btn btn-sm hm-button-oak" :disabled="is_first_page" @click="load_checklist_history(pagination.current_page - 1)" title="Recientes">
										&lsaquo;
									</button>
									<button v-for="page in visible_pages" :key="page" type="button" class="btn btn-sm hm-button-oak" :class="{ active: page === pagination.current_page }" @click="load_checklist_history(page)">
										{{ page }}
									</button>
									<button type="button" class="btn btn-sm hm-button-oak" :disabled="is_last_page" @click="load_checklist_history(pagination.current_page + 1)" title="Anteriores">
										&rsaquo;
									</button>
									<button type="button" class="btn btn-sm hm-button-oak" :disabled="is_last_page" @click="load_checklist_history(pagination.last_page)" title="Más antiguos">
										&raquo;
									</button>
								</div>
							</nav>
						</div>
						<div class="col-6">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Modal para consultar notas del histórico -->
	<div class="modal" id="history-notes-modal" tabindex="-1">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h1 class="modal-title fs-5">Ver notas</h1>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>

				<div class="modal-body">
					<div class="d-flex">
						<div class="w-75 me-3 mb-3">
							<input type="text" class="form-control hm-input" :value="selected_record.activities_name || ''" disabled>
						</div>
						<div class="w-25 mb-3">
							<input type="text" class="form-control hm-input" :value="format_date(selected_record.checklist_created_at)" disabled>
						</div>
					</div>

					<div class="hm-textarea-wrap">
						<textarea :value="record_notes" class="form-control hm-textarea" rows="6" style="resize: none;" disabled></textarea>
					</div>
				</div>

				<div class="modal-footer">
					<button type="button" class="btn hm-button-coral" data-bs-dismiss="modal">
						Cerrar
					</button>
				</div>
			</div>
		</div>
	</div>

</template>

<script setup>
import { ref, computed, onMounted } from 'vue';

const checklist_history = ref([]);
const pagination = ref({
	current_page: 1,
	last_page: 1
});

const selected_record = ref({});
const record_notes = ref('');

const is_first_page = computed(() => pagination.value.current_page <= 1);
const is_last_page = computed(() => pagination.value.current_page >= pagination.value.last_page);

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

const headers = {
	headers: {
		Accept: 'application/json'
	}
};

onMounted(() => {
	load_checklist_history();
});

async function load_checklist_history(page = 1) {
	try {
		const { data } = await axios.get('/api/checkList_history', { ...headers, params: { page } });
		console.log(data);
		checklist_history.value = data.data;
		pagination.value = {
			current_page: data.current_page,
			last_page: data.last_page
		};
	} catch (error) {
		console.error('Error al cargar el histórico de actividades:', error);
	}
}

// Muestra las notas registradas para el registro del histórico, de la más antigua a la más reciente
async function view_notes(record) {
	selected_record.value = record;
	record_notes.value = 'Cargando notas...';

	try {
		const { data } = await axios.get(`/api/checkListNotes/${record.checklist_id}`, headers);

		if (data.length === 0) {
			record_notes.value = 'Esta actividad no tiene notas.';
			return;
		}

		record_notes.value = data
			.map(note => `${new Date(note.created_at).toLocaleString('es-MX')}\n${note.note}`)
			.join('\n--------------------\n');
	} catch (error) {
		console.error('Error al cargar las notas:', error);
		record_notes.value = 'No se pudieron cargar las notas. Intente nuevamente.';
	}
}

function format_frequency(frequency) {
	const frequencies = {
		daily: 'Diaria',
		weekly: 'Semanal',
		monthly: 'Mensual',
		bimonthly: 'Bimestral',
		quarterly: 'Trimestral',
		semiannual: 'Semestral',
		annual: 'Anual',
	};

	return frequencies[frequency] || frequency || 'Sin frecuencia';
}

function format_date(date) {
	if (!date) {
		return '';
	}

	return new Date(date.replace(' ', 'T')).toLocaleString('es-MX', {
		dateStyle: 'short',
		timeStyle: 'short'
	});
}

</script>
