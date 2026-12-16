<template>

	<div class="row h-100">
		<div class="col-12 h-100">
			<div class="card rounded-4 h-100">
				<div class="card-body d-flex flex-column overflow-hidden">
					<div class="d-flex justify-content-between">
						<div>
							<h5 class="card-title">Tipos de Bonos</h5>
						</div>
						<div>
							<button type="button" class="btn hm-button-oak" data-bs-toggle="modal" data-bs-target="#add-modal">
								+ Agregar
							</button>
						</div>
					</div>
					<div class="flex-grow-1 overflow-auto">
						<table class="table hm-table">
							<thead>
								<tr>
									<th scope="col" class="text-left">Tipo de bono</th>
									<th scope="col" class="text-left">Monto</th>
									<th scope="col" class="text-left">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<tr v-for="record in records" :key="record.id">
									<td><span class="hm-table-text-dark-bold">{{ record.name }}</span></td>
									<td>{{ format_amount(record.amount) }}</td>
									<td>
										<div class="d-flex">
											<button @click="editar(record)" type="button" class="hm-icon-btn" data-bs-toggle="modal" data-bs-target="#edit-modal">
												<svg viewBox="0 0 24 24">
													<path d="M12 20h9"></path>
													<path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"></path>
												</svg>
											</button>
											<button @click="eliminar(record)" type="button" class="hm-icon-btn" data-bs-toggle="modal" data-bs-target="#delete-modal">
												<svg viewBox="0 0 24 24">
													<path d="M3 6h18"></path>
													<path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
													<path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
												</svg>
											</button>
										</div>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Modal Add -->
	<div class="modal fade" id="add-modal" ref="modal_add_element" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<form @submit.prevent="fadd">
					<div class="modal-header">
						<h1 class="modal-title fs-5">Agregar tipo de bono</h1>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="clear_form()"></button>
					</div>
					<div class="modal-body">
						<div class="mb-3">
							<label for="add_bonuses_type_name" class="form-label">Nombre del tipo de bono</label>
							<input type="text" id="add_bonuses_type_name" class="form-control hm-input" placeholder="Ej. Puntualidad" v-model="form_add.name">
							<div id="add_bonuses_type_name_message_error" class="form-text d-none">Se requiere nombre del tipo de bono</div>
						</div>
						<div class="mb-3">
							<label for="add_bonuses_type_amount" class="form-label">Monto del bono</label>
							<input type="number" min="0" step="0.01" id="add_bonuses_type_amount" class="form-control hm-input" placeholder="Ej. 500.00" v-model="form_add.amount">
							<div id="add_bonuses_type_amount_message_error" class="form-text d-none">Se requiere un monto válido (0 o mayor)</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn hm-button-coral" data-bs-dismiss="modal" @click="clear_form()">Cerrar</button>
						<button type="submit" class="btn hm-button-oak">Guardar</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Modal Edit -->
	<div class="modal fade" id="edit-modal" ref="modal_edit_element" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<form @submit.prevent="fedit">
					<div class="modal-header">
						<h1 class="modal-title fs-5">Editar tipo de bono</h1>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="clear_form()"></button>
					</div>
					<div class="modal-body">
						<div class="mb-3">
							<label for="edit_bonuses_type_name" class="form-label">Nombre del tipo de bono</label>
							<input type="text" id="edit_bonuses_type_name" class="form-control hm-input" placeholder="Ej. Puntualidad" v-model="form_edit.name">
							<div id="edit_bonuses_type_name_message_error" class="form-text d-none">Se requiere nombre del tipo de bono</div>
						</div>
						<div class="mb-3">
							<label for="edit_bonuses_type_amount" class="form-label">Monto del bono</label>
							<input type="number" min="0" step="0.01" id="edit_bonuses_type_amount" class="form-control hm-input" placeholder="Ej. 500.00" v-model="form_edit.amount">
							<div id="edit_bonuses_type_amount_message_error" class="form-text d-none">Se requiere un monto válido (0 o mayor)</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn hm-button-coral" data-bs-dismiss="modal" @click="clear_form()">Cerrar</button>
						<button type="submit" class="btn hm-button-oak">Guardar</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Modal Delete -->
	<div class="modal fade" id="delete-modal" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<form @submit.prevent="fdelete">
					<div class="modal-header">
						<h1 class="modal-title fs-5">Eliminar tipo de bono</h1>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="clear_form()"></button>
					</div>
					<div class="modal-body">
						<div class="mb-3">
							<p>¿Seguro que deseas eliminar el tipo de bono <b>{{form_delete.name}}</b>?</p>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal" @click="clear_form()">Cerrar</button>
						<button type="submit" class="btn hm-button-coral">Eliminar</button>
					</div>
				</form>
			</div>
		</div>
	</div>

</template>

<script setup>
import { ref, onMounted, toRaw, reactive } from 'vue';
import { show_error_modal } from '../error_modal';
import { Modal } from 'bootstrap';

const getInitialForm = () => ({
	name: '',
	amount: null
});

// Muestra el monto como moneda (ej. $500.00); si no hay monto muestra un guion
const amount_formatter = new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' });
const format_amount = (value) => (value === null || value === undefined || value === '') ? '—' : amount_formatter.format(Number(value));

const records = ref([]);
const form_add = reactive(getInitialForm());
const form_edit = ref({});
const form_delete = ref({});

const modal_add_element = ref(null);
const modal_edit_element = ref(null);

let modal_add = null;
let modal_edit = null;

const headers = {
	'Accept': 'application/json'
};

onMounted(async () => {
	load_records();
	modal_add = new Modal(modal_add_element.value);
	modal_edit = new Modal(modal_edit_element.value);
});

async function load_records () {
	const { data } = await axios.get('/api/bonuses_types', headers);
	records.value = data;
}

function clear_form() {

	Object.assign(form_add, getInitialForm());
	form_edit.value = getInitialForm();
	form_delete.value = getInitialForm();

	clear_errors('add');
	clear_errors('edit');
};

function clear_errors(prefix) {
	for (const field of ['name', 'amount']) {
		$(`#${prefix}_bonuses_type_${field}`).removeClass('hm-input-error');
		$(`#${prefix}_bonuses_type_${field}_message_error`).addClass('d-none');
	}
};

function mark_error(prefix, field) {
	$(`#${prefix}_bonuses_type_${field}`).addClass('hm-input-error');
	$(`#${prefix}_bonuses_type_${field}_message_error`).removeClass('d-none');
};

// Valida nombre y monto del formulario; marca en rojo los campos inválidos
function validate_form(prefix, form) {
	clear_errors(prefix);
	let is_valid = true;

	if(form.name == null || form.name.length == 0) {
		mark_error(prefix, 'name');
		is_valid = false;
	}

	if(form.amount === null || form.amount === '' || isNaN(Number(form.amount)) || Number(form.amount) < 0) {
		mark_error(prefix, 'amount');
		is_valid = false;
	}

	return is_valid;
};

function editar(registro) {
	form_edit.value = structuredClone(toRaw(registro));
};

function eliminar(registro) {
	form_delete.value = structuredClone(toRaw(registro));
};

const fadd = async () => {

	if(!validate_form('add', form_add)) {
		return;
	}

	try {
		let { data } = await axios.post(`/api/bonuses_types`, form_add, headers);
		records.value.push(data);
		modal_add.hide();
	}
	catch(error) {
		modal_add.hide();
		show_error_modal('Error al guardar nuevo tipo de bono', error);
	}
	clear_form();
};

const fedit = async () => {

	if(!validate_form('edit', form_edit.value)) {
		return;
	}

	try {
		let { data } = await axios.put(`/api/bonuses_types`, form_edit.value, headers);
		for(var i = 0; i < records.value.length; i++) {
			if(records.value[i].id == data.id) {
				records.value[i] = data;
			}
		}
		modal_edit.hide();
	}
	catch(error) {
		modal_edit.hide();
		show_error_modal('Error al guardar cambios en tipo de bono', error);
	}
	clear_form();
};

const fdelete = async () => {
	try {
		let buffer_id = form_delete.value.id;
		await axios.delete(`/api/bonuses_types/${form_delete.value.id}`, headers);
		Modal.getOrCreateInstance('#delete-modal').hide();
		for(var i = 0; i < records.value.length; i++) {
			if(records.value[i].id == buffer_id) {
				records.value.splice(i, 1);
			}
		}
	}
	catch(error) {
		Modal.getOrCreateInstance('#delete-modal').hide();
		show_error_modal('Error al eliminar tipo de bono', error, 'Al eliminar el registro se presentó un problema. Intente nuevamente y en caso de persistir reporte el problema.');
	}
	form_delete.value = getInitialForm();
};

</script>
