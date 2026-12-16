<template>

	<div class="row h-100">
		<div class="col-12 h-100">
			<div class="card rounded-4 h-100">
				<div class="card-body d-flex flex-column overflow-hidden">
					<div class="d-flex justify-content-between">
						<div>
							<h5 class="card-title">Departamentos</h5>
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
									<th scope="col" class="text-left">Departamento</th>
									<th scope="col" class="text-left">Descripción</th>
									<th scope="col" class="text-left">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<tr v-for="record in records" :key="record.id">
									<td><span class="badge rounded-pill border hm-table-badge" :class="department_badge_class(record.id)">{{ record.name }}</span></td>
									<td>
										<div class="text-truncate" style="max-width: 480px;" :title="record.description">{{ record.description }}</div>
									</td>
									<td>
										<div class="d-flex">
											<button @click="editar(record)" type="button" class="hm-icon-btn" data-bs-toggle="modal" data-bs-target="#edit-modal" title="Editar departamento" aria-label="Editar departamento">
												<svg viewBox="0 0 24 24">
													<path d="M12 20h9"></path>
													<path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"></path>
												</svg>
											</button>
											<button @click="eliminar(record)" type="button" class="hm-icon-btn" data-bs-toggle="modal" data-bs-target="#delete-modal" title="Eliminar departamento" aria-label="Eliminar departamento">
												<svg viewBox="0 0 24 24">
													<path d="M3 6h18"></path>
													<path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
													<path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
												</svg>
											</button>
										</div>
									</td>
								</tr>
								<tr v-if="records.length === 0">
									<td colspan="3" class="text-center text-secondary">No hay departamentos registrados</td>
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
						<h1 class="modal-title fs-5">Agregar departamento</h1>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="clear_form()"></button>
					</div>
					<div class="modal-body">
						<div class="mb-3">
							<label for="add_department_name" class="form-label">Nombre del departamento</label>
							<input type="text" id="add_department_name" class="form-control hm-input" :class="{ 'hm-input-error': form_errors.add.name }" placeholder="Ej. Contabilidad" v-model="form_add.name">
							<div id="add_department_name_message_error" class="form-text" :class="{ 'd-none': !form_errors.add.name }">Se requiere nombre de departamento</div>
						</div>
						<div class="mb-3">
							<label for="add_department_description" class="form-label">Descripción</label>
							<div class="hm-textarea-wrap" id="add_department_description_wrap" :class="{ 'hm-textarea-wrap-error': form_errors.add.description }">
								<textarea class="form-control hm-textarea" id="add_department_description" placeholder="Ej. Gestiona la contabilidad, compras y ventas" v-model="form_add.description" rows="3"></textarea>
							</div>
							<div id="add_department_description_message_error" class="form-text" :class="{ 'd-none': !form_errors.add.description }">Se requiere descripción de departamento</div>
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
						<h1 class="modal-title fs-5">Editar departamento</h1>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="clear_form()"></button>
					</div>
					<div class="modal-body">
						<div class="mb-3">
							<label for="edit_department_name" class="form-label">Nombre del departamento</label>
							<input type="text" id="edit_department_name" class="form-control hm-input" :class="{ 'hm-input-error': form_errors.edit.name }" placeholder="Ej. Contabilidad" v-model="form_edit.name">
							<div id="edit_department_name_message_error" class="form-text" :class="{ 'd-none': !form_errors.edit.name }">Se requiere nombre de departamento</div>
						</div>
						<div class="mb-3">
							<label for="edit_department_description" class="form-label">Descripción</label>
							<div class="hm-textarea-wrap" id="edit_department_description_wrap" :class="{ 'hm-textarea-wrap-error': form_errors.edit.description }">
								<textarea class="form-control hm-textarea" id="edit_department_description" placeholder="Ej. Gestiona la contabilidad, compras y ventas" v-model="form_edit.description" style="resize: none" rows="3"></textarea>
							</div>
							<div id="edit_department_description_message_error" class="form-text" :class="{ 'd-none': !form_errors.edit.description }">Se requiere descripción de departamento</div>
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
						<h1 class="modal-title fs-5">Eliminar departamento</h1>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="clear_form()"></button>
					</div>
					<div class="modal-body">
						<div class="mb-3">
							<p v-if="form_delete.employees_count > 0" class="mb-0">
								El departamento <b>{{ form_delete.name }}</b> tiene <b>{{ form_delete.employees_count }}</b> {{ form_delete.employees_count === 1 ? 'empleado asignado' : 'empleados asignados' }} y no se puede eliminar. Reasigna a sus empleados a otro departamento primero.
							</p>
							<p v-else class="mb-0">¿Seguro que deseas eliminar el departamento <b>{{ form_delete.name }}</b>?</p>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal" @click="clear_form()">Cerrar</button>
						<button v-if="!(form_delete.employees_count > 0)" type="submit" class="btn hm-button-coral">Eliminar</button>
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
import { department_badge_class } from '../department_badge';

const getInitialForm = () => ({
	name: '',
	description: ''
});

const records = ref([]);
const form_add = reactive(getInitialForm());
const form_edit = ref({});
const form_delete = ref({});

// Campos vacíos marcados en rojo en cada modal
const getInitialErrors = () => ({
	name: false,
	description: false
});
const form_errors = reactive({
	add: getInitialErrors(),
	edit: getInitialErrors()
});

// Marca los campos vacíos del formulario; devuelve true si se puede enviar
function validate_form(form, errors) {
	Object.assign(errors, {
		name: !form.name?.trim(),
		description: !form.description?.trim()
	});

	return !errors.name && !errors.description;
};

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
	const { data } = await axios.get('/api/departments', headers);
	records.value = data;
}

function clear_form() {
	
	Object.assign(form_add, getInitialForm());
	Object.assign(form_edit, getInitialForm());
	Object.assign(form_delete, getInitialForm());

	Object.assign(form_errors.add, getInitialErrors());
	Object.assign(form_errors.edit, getInitialErrors());
};

function editar(registro) {
	form_edit.value = structuredClone(toRaw(registro));
};

function eliminar(registro) {
	form_delete.value = structuredClone(toRaw(registro));
};

const fadd = async () => {

	if(validate_form(form_add, form_errors.add)) {
		try {
			let { data } = await axios.post(`/api/departments`, form_add, headers);
			records.value.push(data);
			modal_add.hide();
		}
		catch(error) {
			modal_add.hide();
			show_error_modal('Error al guardar nuevo departamento', error);
		}
		clear_form();
	}
};

const fedit = async () => {

	if(validate_form(form_edit.value, form_errors.edit)) {
		try {
			let { data } = await axios.put(`/api/departments`, form_edit.value, headers);
			for(var i = 0; i < records.value.length; i++) {
				if(records.value[i].id == data.id) {
					records.value[i] = data;
				}
			}
			modal_edit.hide();
		}
		catch(error) {
			modal_edit.hide();
			show_error_modal('Error al guardar cambios en departamento', error);
		}
		clear_form();
	}

};

const fdelete = async () => {
	try {
		let buffer_id = form_delete.value.id;
		await axios.delete(`/api/departments/${form_delete.value.id}`, headers);
		Modal.getOrCreateInstance('#delete-modal').hide();
		for(var i = 0; i < records.value.length; i++) {
			if(records.value[i].id == buffer_id) {
				records.value.splice(i, 1);
			}
		}
	}
	catch(error) {
		Modal.getOrCreateInstance('#delete-modal').hide();
		show_error_modal('Error al eliminar departamento', error, 'Al eliminar el registro se presentó un problema. Intente nuevamente y en caso de persistir reporte el problema.');
	}
	Object.assign(form_delete, getInitialForm())
};

</script>