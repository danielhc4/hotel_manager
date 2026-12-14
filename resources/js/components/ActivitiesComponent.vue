<template>

	<div class="row h-100">
		<div class="col-12 h-100">
			<div class="card rounded-4 h-100">
				<div class="card-body d-flex flex-column overflow-hidden">
					<div class="d-flex justify-content-between">
						<div>
							<h5 class="card-title">Actividades</h5>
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
									<th scope="col" class="text-left">Actividad</th>
									<th scope="col" class="text-left">Descripción</th>
									<th scope="col" class="text-left">Empleado</th>
									<th scope="col" class="text-left">Frecuencia</th>
									<th scope="col" class="text-left">Hora de inicio</th>
									<th scope="col" class="text-left">Estado</th>
									<th scope="col" class="text-left">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<tr v-for="record in records" :key="record.id">
									<!-- Name -->
									<td><span class="hm-table-text-dark-bold">{{ record.name }}</span></td>
									
									<!-- Description -->
									<td>{{ record.description }}</td>
									
									<!-- Employee -->
									<td v-if="record.employee">
										<span class="badge hm-table-badge hm-table-badge-color-sort">
											<span v-if="record.employee.state === 'ACTIVE'" class="hm-dot-badge active"></span>
											<span v-if="record.employee.state === 'ON_VACATIONS'" class="hm-dot-badge on-vacations"></span>
											<span v-if="record.employee.state === 'ABSENT'" class="hm-dot-badge absent"></span>
											{{ record.employee.first_name }} {{ record.employee.middle_name }} {{ record.employee.paternal_surename }} {{ record.employee.maternal_surename }}
										</span>
									</td>
									<td v-else>
										No asignada
									</td>

									<!-- Frecuency -->
									<td v-if="record.frecuency == 'daily'">
										Diaria
									</td>
									<td v-else-if="record.frecuency == 'weekly'">
										Semanal
										<br>
										<span v-if="record.weekdays == null" class="badge hm-table-badge hm-table-badge-color-sort">
											Sin día asignado
										</span>
										<span v-for="day in record.weekdays">
											<span v-if="day == 1" class="badge hm-table-badge hm-table-badge-color-sort me-1">
												Lunes
											</span>
											<span v-if="day == 2" class="badge hm-table-badge hm-table-badge-color-sort me-1">
												Martes
											</span>
											<span v-if="day == 3" class="badge hm-table-badge hm-table-badge-color-sort me-1">
												Miércoles
											</span>
											<span v-if="day == 4" class="badge hm-table-badge hm-table-badge-color-sort me-1">
												Jueves
											</span>
											<span v-if="day == 5" class="badge hm-table-badge hm-table-badge-color-sort me-1">
												Viernes
											</span>
											<span v-if="day == 6" class="badge hm-table-badge hm-table-badge-color-sort me-1">
												Sabado
											</span>
											<span v-if="day == 7" class="badge hm-table-badge hm-table-badge-color-sort">
												Domingo
											</span>
										</span>
									</td>
									<td v-else-if="record.frecuency == 'monthly'">
										Mensual
									</td>
									<td v-else-if="record.frecuency == 'bimonthly'">
										Bimestral
										<br>
										<span v-if="record.start_month == null || record.start_month == 1" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Enero
										</span>
										<span v-if="record.start_month == 2" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Febrero
										</span>
										<span v-if="record.start_month == 3" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Marzo
										</span>
										<span v-if="record.start_month == 4" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Abril
										</span>
										<span v-if="record.start_month == 5" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Mayo
										</span>
										<span v-if="record.start_month == 6" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Junio
										</span>
										<span v-if="record.start_month == 7" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Julio
										</span>
										<span v-if="record.start_month == 8" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Agosto
										</span>
										<span v-if="record.start_month == 9" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Septiembre
										</span>
										<span v-if="record.start_month == 10" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Octubre
										</span>
										<span v-if="record.start_month == 11" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Noviembre
										</span>
										<span v-if="record.start_month == 12" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Diciembre
										</span>
									</td>
									<td v-else-if="record.frecuency == 'semiannual'">
										Semestral
										<br>
										<span v-if="record.start_month == null || record.start_month == 1" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Enero
										</span>
										<span v-if="record.start_month == 2" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Febrero
										</span>
										<span v-if="record.start_month == 3" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Marzo
										</span>
										<span v-if="record.start_month == 4" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Abril
										</span>
										<span v-if="record.start_month == 5" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Mayo
										</span>
										<span v-if="record.start_month == 6" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Junio
										</span>
										<span v-if="record.start_month == 7" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Julio
										</span>
										<span v-if="record.start_month == 8" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Agosto
										</span>
										<span v-if="record.start_month == 9" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Septiembre
										</span>
										<span v-if="record.start_month == 10" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Octubre
										</span>
										<span v-if="record.start_month == 11" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Noviembre
										</span>
										<span v-if="record.start_month == 12" class="badge hm-table-badge hm-table-badge-color-sort ms-1">
											Diciembre
										</span>
									</td>

									<!-- Start time -->
									<td v-if="record.start_time == null && record.shift == null && (record.frecuency !== 'monthly' && record.frecuency !== 'bimonthly' && record.frecuency !== 'semiannual')" class="fst-italic">Sin hora de inicio</td>
									<td v-else-if="record.frecuency == 'monthly'" class="fst-italic">Comenzará a inicio de mes</td>
									<td v-else-if="record.frecuency == 'bimonthly'" class="fst-italic">Comenzará a inicio de bimestre</td>
									<td v-else-if="record.frecuency == 'semiannual'" class="fst-italic">Comenzará a inicio de semestre</td>
									<td v-else-if="record.start_time != null">{{record.start_time}}</td>
									<td v-else-if="record.shift != null">{{record.shift.entry}} <span class="badge hm-table-badge hm-table-badge-color-sort">{{record.shift.name}}</span></td>

									<!-- State -->
									<td>
										<span v-if="record.is_active !== false" class="badge hm-table-badge hm-table-badge-color-oak">Habilitada</span>
										<span v-else class="badge hm-table-badge hm-table-badge-color-coral">Deshabilitada</span>
									</td>

									<!-- Options -->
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
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<form @submit.prevent="fadd">
					<div class="modal-header">
						<h1 class="modal-title fs-5">Agregar actividad</h1>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="clear_form()"></button>
					</div>
					<div class="modal-body">

						<div class="row">

							<!-- Name -->
							<div class="col-6">
								<div class="mb-3">
									<label for="add_activity_name" class="form-label">Nombre de actividad</label>
									<input type="text" id="add_activity_name" class="form-control hm-input" placeholder="Ej. Limpiar baños" v-model="form_add.name">
									<div id="add_activity_name_message_error" class="form-text d-none">Se requiere nombre de actividad</div>
								</div>
							</div>

							<!-- Employee assignated -->
							<div class="col-6">
								<div class="mb-3">
									<label for="add_activity_employee" class="form-label">Empleado asignado a la actividad</label>
									<div class="hm-select-wrap">
										<select class="form-select" id="add_activity_employee" v-model="form_add.employees_id">
											<option selected :value="null">Ningun empleado</option>
											<option v-for="employee in employees" :value="employee.id">{{ employee.first_name }} {{ employee.middle_name }} {{ employee.paternal_surename }} {{ employee.maternal_surename }}</option>
										</select>
										<svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"></path></svg>
									</div>
								</div>
							</div>

						</div>
						<div class="row">

							<!-- Description -->
							<div class="col-12">
								<div class="mb-3">
									<label for="add_activity_description" class="form-label">Descripción</label>
									<div class="hm-textarea-wrap" id="add_activity_description_wrap">
										<textarea id="add_activity_description" class="form-control hm-textarea" placeholder="Ej. Hacer la limpieza completa de baños"  v-model="form_add.description" rows="3"></textarea>
									</div>
									<div id="add_activity_description_message_error" class="form-text d-none">Se requiere descripción de departamento</div>
								</div>
							</div>

						</div>
						<div class="row">

							<!-- Frecuency -->
							<div class="col-6">
								<div class="mb-3">
									<label for="add_activity_frecuency" class="form-label">Frecuencia</label>
									<div class="hm-select-wrap">
										<select id="add_activity_frecuency" class="form-select" v-model="form_add.frecuency" @click="reset_form_fields()">
											<option v-for="frecuency in frecuencies" :value="frecuency.code">{{ frecuency.name }}</option>
										</select>
										<svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"></path></svg>
									</div>
								</div>
							</div>

							<div class="col-6">

								<!-- Option time selection -->
								<div v-if="form_add.frecuency == 'daily' || form_add.frecuency == 'weekly'">
									<div class="mb-3 pt-5 d-flex">
										<div class="form-check me-2">
											<input class="form-check-input" type="radio" name="time-option" id="time-option-no-time" @click="get_time_option(3)" checked>
											<label class="form-check-label" for="time-option-no-time">
												Sin hora
											</label>
										</div>
										<div class="form-check me-2">
											<input class="form-check-input" type="radio" name="time-option" id="time-option-hour" @click="get_time_option(1)">
											<label class="form-check-label" for="time-option-hour">
												Inicio por hora
											</label>
										</div>
										<div class="form-check">
											<input class="form-check-input" type="radio" name="time-option" id="time-option-shift" @click="get_time_option(2)">
											<label class="form-check-label" for="time-option-shift">
												Inicio por turno
											</label>
										</div>
									</div>
								</div>

								<!-- Month selection -->
								<div v-else-if="form_add.frecuency == 'bimonthly' || form_add.frecuency == 'semiannual'">
									<div class="mb-3">
										<label for="add_start_month" class="form-label">Inicio de mes</label>
										<div class="hm-select-wrap">
											<select id="add_start_month" class="form-select" v-model="form_add.start_month">
												<option value="1" selected>Enero</option>
												<option value="2">Febrero</option>
												<option value="3">Marzo</option>
												<option value="4">Abril</option>
												<option value="5">Mayo</option>
												<option value="6">Junio</option>
												<option value="7">Julio</option>
												<option value="8">Agosto</option>
												<option value="9">Septiembre</option>
												<option value="10">Octubre</option>
												<option value="11">Noviembre</option>
												<option value="12">Diciembre</option>
											</select>
											<svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"></path></svg>
										</div>
									</div>
								</div>

							</div>

						</div>
						<div class="row">

							
							<div class="col-6">

								<!-- Weekday selection -->
								<div class="mb-3" v-if="form_add.frecuency == 'weekly'">
									<label for="add_activity_weekdays" class="form-label">Día de la semana</label>
									<div class="hm-select-wrap">
										<select class="form-select" id="add_activity_weekdays" v-model="form_add.weekdays" multiple>
											<option value="null" selected>Sin día asignado</option>
											<option value="1">Lunes</option>
											<option value="2">Martes</option>
											<option value="3">Miércoles</option>
											<option value="4">Jueves</option>
											<option value="5">Viernes</option>
											<option value="6">Sábado</option>
											<option value="7">Domingo</option>
										</select>
										<svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"></path></svg>
									</div>
								</div>

							</div>

							<div class="col-6">

								<div v-if="form_add.frecuency == 'daily' || form_add.frecuency == 'weekly'">

									<!-- Time selection -->
									<div class="mb-3" v-if="time_option == 1">
										<label for="add_activity_start_time" class="form-label">Hora de inicio</label>
										<div class="hm-select-wrap">
											<select class="form-select" id="add_activity_start_time" v-model="form_add.start_time">
												<option value="00:00:00">00:00</option>
												<option value="01:00:00">01:00</option>
												<option value="02:00:00">02:00</option>
												<option value="03:00:00">03:00</option>
												<option value="04:00:00">04:00</option>
												<option value="05:00:00">05:00</option>
												<option value="06:00:00">06:00</option>
												<option value="07:00:00">07:00</option>
												<option value="08:00:00">08:00</option>
												<option value="09:00:00">09:00</option>
												<option value="10:00:00">10:00</option>
												<option value="11:00:00">11:00</option>
												<option value="12:00:00">12:00</option>
												<option value="13:00:00">13:00</option>
												<option value="14:00:00">14:00</option>
												<option value="15:00:00">15:00</option>
												<option value="16:00:00">16:00</option>
												<option value="17:00:00">17:00</option>
												<option value="18:00:00">18:00</option>
												<option value="19:00:00">19:00</option>
												<option value="20:00:00">20:00</option>
												<option value="21:00:00">21:00</option>
												<option value="22:00:00">22:00</option>
												<option value="23:00:00">23:00</option>
											</select>
											<svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"></path></svg>
										</div>
									</div>

									<!-- Shift selection -->
									<div class="mb-3" v-else-if="time_option == 2">
										<label for="add_activity_shift_start" class="form-label">Turno de inicio</label>
										<div class="hm-select-wrap">
											<select class="form-select" id="add_activity_shift_start" v-model="form_add.shifts_id">
												<option v-for="shift in shifts" :value="shift.id">{{ shift.entry }} ({{ shift.name }})</option>
											</select>
											<svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"></path></svg>
										</div>
										<div id="add_activity_shift_start_message_error" class="form-text d-none">Se requiere hora de inicio de actividad</div>
									</div>

								</div>

							</div>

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
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<form @submit.prevent="fedit">
					<div class="modal-header">
						<h1 class="modal-title fs-5">Editar actividad</h1>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="clear_form()"></button>
					</div>
					<div class="modal-body">

						<div class="row">

							<!-- Name -->
							<div class="col-6">
								<div class="mb-3">
									<label for="edit_activity_name" class="form-label">Nombre de actividad</label>
									<input type="text" id="edit_activity_name" class="form-control hm-input" placeholder="Ej. Limpiar baños" v-model="form_edit.name">
									<div id="edit_activity_name_message_error" class="form-text d-none">Se requiere nombre de actividad</div>
								</div>
								<!-- Active -->
								<div class="form-check mb-3">
									<input class="form-check-input" type="checkbox" id="edit_activity_is_active" v-model="form_edit.is_active">
									<label class="form-check-label" for="edit_activity_is_active">
										Actividad habilitada
									</label>
									<div class="form-text">Las actividades deshabilitadas no se cargan en la checklist</div>
								</div>
							</div>

							<!-- Employee assignated -->
							<div class="col-6">
								<div class="mb-3">
									<label for="edit_activity_employee" class="form-label">Empleado asignado a la actividad</label>
									<div class="hm-select-wrap">
										<select class="form-select" id="edit_activity_employee" v-model="form_edit.employees_id">
											<option selected :value="null">Ningun empleado</option>
											<option v-for="employee in employees" :value="employee.id">{{ employee.first_name }} {{ employee.middle_name }} {{ employee.paternal_surename }} {{ employee.maternal_surename }}</option>
										</select>
										<svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"></path></svg>
									</div>
								</div>
							</div>

						</div>
						<div class="row">

							<!-- Description -->
							<div class="col-12">
								<div class="mb-3">
									<label for="edit_activity_description" class="form-label">Descripción</label>
									<div class="hm-textarea-wrap" id="edit_activity_description_wrap">
										<textarea id="edit_activity_description" class="form-control hm-textarea" placeholder="Ej. Hacer la limpieza completa de baños" v-model="form_edit.description" rows="3"></textarea>
									</div>
									<div id="edit_activity_description_message_error" class="form-text d-none">Se requiere descripción de actividad</div>
								</div>
							</div>

						</div>
						<div class="row">

							<!-- Frecuency -->
							<div class="col-6">
								<div class="mb-3">
									<label for="edit_activity_frecuency" class="form-label">Frecuencia</label>
									<div class="hm-select-wrap">
										<select id="edit_activity_frecuency" class="form-select" v-model="form_edit.frecuency" @change="reset_form_fields_edit()">
											<option v-for="frecuency in frecuencies" :value="frecuency.code">{{ frecuency.name }}</option>
										</select>
										<svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"></path></svg>
									</div>
								</div>
							</div>

							<div class="col-6">

								<!-- Option time selection -->
								<div v-if="form_edit.frecuency == 'daily' || form_edit.frecuency == 'weekly'">
									<div class="mb-3 pt-5 d-flex">
										<div class="form-check me-2">
											<input class="form-check-input" type="radio" name="edit-time-option" id="edit-time-option-no-time" :checked="time_option_edit == 3" @change="get_time_option_edit(3)">
											<label class="form-check-label" for="edit-time-option-no-time">
												Sin hora
											</label>
										</div>
										<div class="form-check me-2">
											<input class="form-check-input" type="radio" name="edit-time-option" id="edit-time-option-hour" :checked="time_option_edit == 1" @change="get_time_option_edit(1)">
											<label class="form-check-label" for="edit-time-option-hour">
												Inicio por hora
											</label>
										</div>
										<div class="form-check">
											<input class="form-check-input" type="radio" name="edit-time-option" id="edit-time-option-shift" :checked="time_option_edit == 2" @change="get_time_option_edit(2)">
											<label class="form-check-label" for="edit-time-option-shift">
												Inicio por turno
											</label>
										</div>
									</div>
								</div>

								<!-- Month selection -->
								<div v-else-if="form_edit.frecuency == 'bimonthly' || form_edit.frecuency == 'semiannual'">
									<div class="mb-3">
										<label for="edit_start_month" class="form-label">Inicio de mes</label>
										<div class="hm-select-wrap">
											<select id="edit_start_month" class="form-select" v-model="form_edit.start_month">
												<option value="1">Enero</option>
												<option value="2">Febrero</option>
												<option value="3">Marzo</option>
												<option value="4">Abril</option>
												<option value="5">Mayo</option>
												<option value="6">Junio</option>
												<option value="7">Julio</option>
												<option value="8">Agosto</option>
												<option value="9">Septiembre</option>
												<option value="10">Octubre</option>
												<option value="11">Noviembre</option>
												<option value="12">Diciembre</option>
											</select>
											<svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"></path></svg>
										</div>
									</div>
								</div>

							</div>

						</div>
						<div class="row">

							<div class="col-6">

								<!-- Weekday selection -->
								<div class="mb-3" v-if="form_edit.frecuency == 'weekly'">
									<label for="edit_activity_weekdays" class="form-label">Día de la semana</label>
									<div class="hm-select-wrap">
										<select class="form-select" id="edit_activity_weekdays" v-model="form_edit.weekdays" multiple>
											<option value="null">Sin día asignado</option>
											<option value="1">Lunes</option>
											<option value="2">Martes</option>
											<option value="3">Miércoles</option>
											<option value="4">Jueves</option>
											<option value="5">Viernes</option>
											<option value="6">Sábado</option>
											<option value="7">Domingo</option>
										</select>
										<svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"></path></svg>
									</div>
								</div>

							</div>

							<div class="col-6">

								<div v-if="form_edit.frecuency == 'daily' || form_edit.frecuency == 'weekly'">

									<!-- Time selection -->
									<div class="mb-3" v-if="time_option_edit == 1">
										<label for="edit_activity_start_time" class="form-label">Hora de inicio</label>
										<div class="hm-select-wrap">
											<select class="form-select" id="edit_activity_start_time" v-model="form_edit.start_time">
												<option v-for="hour in hours" :key="hour.value" :value="hour.value">{{ hour.label }}</option>
											</select>
											<svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"></path></svg>
										</div>
									</div>

									<!-- Shift selection -->
									<div class="mb-3" v-else-if="time_option_edit == 2">
										<label for="edit_activity_shift_start" class="form-label">Turno de inicio</label>
										<div class="hm-select-wrap">
											<select class="form-select" id="edit_activity_shift_start" v-model="form_edit.shifts_id">
												<option v-for="shift in shifts" :value="shift.id">{{ shift.entry }} ({{ shift.name }})</option>
											</select>
											<svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"></path></svg>
										</div>
										<div id="edit_activity_shift_start_message_error" class="form-text d-none">Se requiere hora de inicio de actividad</div>
									</div>

								</div>

							</div>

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
						<h1 class="modal-title fs-5">Eliminar actividad</h1>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="clear_form()"></button>
					</div>
					<div class="modal-body">
						<div class="mb-3">
							<p>¿Seguro que deseas eliminar el actividad <b>{{form_delete.name}}</b>?</p>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal" @click="clear_form()">Cerrar</button>
						<button type="submit" class="btn hm-button-coral" data-bs-dismiss="modal">Eliminar</button>
					</div>
				</form>
			</div>
		</div>
	</div>

</template>
<script setup>
import { ref, onMounted, toRaw, reactive } from 'vue';
import { Modal } from 'bootstrap';

const props = defineProps({
	assetUrl: {
		type: String,
		require: true
	}
});

const getInitialForm = () => ({
	name: null,
	description: null,
	frecuency: null,
	weekdays: null,
	start_time: null,
	start_month: null,
	is_active: null,
	employees_id: null,
	employee: null,
	shifts_id: null,
	shift: null,
});
const getAddInitialForm = () => ({
	name: null,
	description: null,
	frecuency: 'daily',
	weekdays: null,
	start_time: null,
	start_month: null,
	is_active: null,
	employees_id: null,
	employee: null,
	shifts_id: null,
	shift: null,
});
const records = ref([]);
const shifts = ref([]);
const employees = ref([]);
const frecuencies = ref([
	{
		code: 'daily',
		name: 'Diaria'
	},
	{
		code: 'weekly',
		name: 'Semanal'
	},
	{
		code: 'monthly',
		name: 'Mensual'
	},
	{
		code: 'bimonthly',
		name: 'Bimestral'
	},
	{
		code: 'semiannual',
		name: 'Semestral'
}]);
const time_option = ref(null);
const time_option_edit = ref(3);
const hours = Array.from({ length: 24 }, (_, h) => {
	const hh = String(h).padStart(2, '0');
	return { value: `${hh}:00:00`, label: `${hh}:00` };
});
const form_edit = reactive(getInitialForm());
const form_add = reactive(getAddInitialForm());
const form_delete = ref({});
const erroresValidacion = ref({});

const modal_add_element = ref(null);
const modal_edit_element = ref(null);

let modal_add = null;
let modal_edit = null;

const headers = {
	'Accept': 'application/json'
};

onMounted(async () => {
	load_records();
	get_shifts();
	get_employees();
	get_time_option(3);

	modal_add = new Modal(modal_add_element.value);
	modal_edit = new Modal(modal_edit_element.value);
});

async function load_records () {
	const { data } = await axios.get(`/api/activities`, headers);
	for(let i = 0; i < data.length; i++) {
		if(data[i].weekdays !== null) {
			data[i].weekdays = JSON.parse(data[i].weekdays);
		}
	}
	records.value = data;
	console.log(records.value);
};

const get_shifts = async () => {
	const { data } = await axios.get(`/api/shifts`, headers);
	shifts.value = data;
};

const get_employees = async () => {
	const { data } = await axios.get(`/api/employees`, headers);
	employees.value = data;
};

function clear_form() {
	Object.assign(form_add, getAddInitialForm());
	Object.assign(form_edit, getInitialForm());
	Object.assign(form_delete, getInitialForm());

	$('#add_activity_name').removeClass('hm-input-error');
	$('#add_activity_name_message_error').addClass('d-none');
	$('#add_activity_shift').removeClass('hm-select-error');
	$('#add_activity_shift_message_error').addClass('d-none');
	$('#add_activity_type').removeClass('hm-select-error');
	$('#add_activity_type_message_error').addClass('d-none');
	$('#add_activity_description_wrap').removeClass('hm-textarea-wrap-error');
	$('#add_activity_description_message_error').addClass('d-none');
	$('#add_activity_trust').removeClass('hm-select-error');
	$('#add_activity_trust_message_error').addClass('d-none');
	$('#add_activity_trusted_employee').removeClass('hm-select-error');
	$('#add_activity_trusted_employee_message_error').addClass('d-none');

	$('#edit_activity_name').removeClass('hm-input-error');
	$('#edit_activity_name_message_error').addClass('d-none');
	$('#edit_activity_description_wrap').removeClass('hm-textarea-wrap-error');
	$('#edit_activity_description_message_error').addClass('d-none');
	$('#edit_activity_shift_start').removeClass('hm-select-error');
	$('#edit_activity_shift_start_message_error').addClass('d-none');

	reset_form_fields();
	reset_form_fields_edit();
};

function reset_form_fields() {
	get_time_option(3);
	$('#time-option-no-time').prop("checked", true);
	form_add.weekdays = null;
	form_add.start_month = 1;
	form_add.shifts_id = null;
};

function get_time_option(time_option_selected) {
	time_option.value = time_option_selected;

	if(time_option.value == 1) {
		form_add.start_time = '00:00:00';
	}
	else {
		form_add.start_time = null;
	}
	if(time_option.value == 2) {
		form_add.shifts_id = shifts.value[0].id;
	} 
	else {
		form_add.shifts_id = null;
	}
};

function reset_form_fields_edit() {
	get_time_option_edit(3);
	form_edit.weekdays = null;
	form_edit.start_month = 1;
	form_edit.shifts_id = null;
};

function get_time_option_edit(time_option_selected) {
	time_option_edit.value = time_option_selected;

	if(time_option_edit.value == 1) {
		form_edit.start_time = '00:00:00';
	}
	else {
		form_edit.start_time = null;
	}
	if(time_option_edit.value == 2) {
		form_edit.shifts_id = shifts.value[0].id;
	}
	else {
		form_edit.shifts_id = null;
	}
};

function editar(registro) {
	Object.assign(form_edit, structuredClone(toRaw(registro)));

	// Una actividad recién creada puede no traer is_active: por defecto está habilitada
	form_edit.is_active = registro.is_active == null ? true : Boolean(registro.is_active);

	// Determina la opción de inicio según los datos guardados (sin sobrescribirlos)
	if(form_edit.start_time != null) {
		time_option_edit.value = 1;
	}
	else if(form_edit.shifts_id != null) {
		time_option_edit.value = 2;
	}
	else {
		time_option_edit.value = 3;
	}

	if((form_edit.frecuency == 'bimonthly' || form_edit.frecuency == 'semiannual') && form_edit.start_month == null) {
		form_edit.start_month = 1;
	}
};

function eliminar(registro) {
	form_delete.value = structuredClone(toRaw(registro));
};

const fadd = async () => {

	$('#add_activity_name').removeClass('hm-input-error');
	$('#add_activity_name_message_error').addClass('d-none');

	$('#add_activity_description_wrap').removeClass('hm-textarea-wrap-error');
	$('#add_activity_description_message_error').addClass('d-none');

	$('#add_activity_shift_start').removeClass('hm-select-error');
	$('#add_activity_shift_start_message_error').addClass('d-none');

	let name_validation, description_validation = false;

	if(form_add.name == null || form_add.name.length == 0) {
		$('#add_activity_name').addClass('hm-input-error');
		$('#add_activity_name_message_error').removeClass('d-none');
	}
	else {
		name_validation = true;
	}

	if(form_add.description == null || form_add.description.length == 0) {
		$('#add_activity_description_wrap').addClass('hm-textarea-wrap-error');
		$('#add_activity_description_message_error').removeClass('d-none');
	}
	else {
		description_validation = true;
	}

	if(time_option.value == 2 && form_add.shifts_id == null) {
		$('#add_activity_shift_start').addClass('hm-select-error');
		$('#add_activity_shift_start_message_error').removeClass('d-none');
	}

	if(name_validation && description_validation && ((time_option.value == 2 && form_add.shifts_id != null) || (time_option.value != 2 && form_add.shifts_id == null))) {

		if(form_add.weekdays !== null) {
			if(Array.isArray(form_add.weekdays)) {
				let buff = [];
				for(let i = 0; i < form_add.weekdays.length; i++) {
					if(form_add.weekdays[i] !== 'null') {
						buff.push(parseInt(form_add.weekdays[i]));
					}
				}
				form_add.weekdays = JSON.stringify(buff);
			}
			else {
				form_add.weekdays = JSON.stringify([parseInt(form_add.weekdays)]);
			}
		}

		try {
			await axios.post(`/api/activities`, form_add, headers);
			load_records();
			modal_add.hide();
		}
		catch(error) {
			modal_add.hide();
			erroresValidacion.value = error.response.data.errors;
			let options = {
				backdrop: true,
				focus: true,
				keyboard: true
			};

			let error_description = '';

			error_description += '<b class="mh-text-dark">Tipo:</b> HTTP<br>';
			error_description += '<b class="mh-text-dark">Código:</b> ' + error.response.status + ' ' + error.response.statusText + '<br>';
			error_description += '<b class="mh-text-dark">Descripción:</b> ' + error.response.data.message + '<br>';

			$('#modal-error-title').html('Error al guardar nuevo departamento');
			$('#modal-error-description').html('Al guardar el registro se presentó un problema. Intente nuevamente y en caso de persistir reporte el problema.');
			$('#modal-error-code').html(error_description);
			const errorModal = new bootstrap.Modal('#modal-error', options);
			errorModal.show();
		}
		clear_form();
	}
};

const fedit = async () => {

	$('#edit_activity_name').removeClass('hm-input-error');
	$('#edit_activity_name_message_error').addClass('d-none');

	$('#edit_activity_description_wrap').removeClass('hm-textarea-wrap-error');
	$('#edit_activity_description_message_error').addClass('d-none');

	$('#edit_activity_shift_start').removeClass('hm-select-error');
	$('#edit_activity_shift_start_message_error').addClass('d-none');

	let name_validation, description_validation = false;

	if(form_edit.name == null || form_edit.name.length == 0) {
		$('#edit_activity_name').addClass('hm-input-error');
		$('#edit_activity_name_message_error').removeClass('d-none');
	}
	else {
		name_validation = true;
	}

	if(form_edit.description == null || form_edit.description.length == 0) {
		$('#edit_activity_description_wrap').addClass('hm-textarea-wrap-error');
		$('#edit_activity_description_message_error').removeClass('d-none');
	}
	else {
		description_validation = true;
	}

	if(time_option_edit.value == 2 && form_edit.shifts_id == null) {
		$('#edit_activity_shift_start').addClass('hm-select-error');
		$('#edit_activity_shift_start_message_error').removeClass('d-none');
	}

	if(name_validation && description_validation && ((time_option_edit.value == 2 && form_edit.shifts_id != null) || (time_option_edit.value != 2 && form_edit.shifts_id == null))) {

		if(form_edit.weekdays !== null) {
			if(Array.isArray(form_edit.weekdays)) {
				let buff = [];
				for(let i = 0; i < form_edit.weekdays.length; i++) {
					if(form_edit.weekdays[i] !== 'null') {
						buff.push(parseInt(form_edit.weekdays[i]));
					}
				}
				form_edit.weekdays = JSON.stringify(buff);
			}
			else {
				form_edit.weekdays = JSON.stringify([parseInt(form_edit.weekdays)]);
			}
		}

		try {
			await axios.put(`/api/activities`, form_edit, headers);
			load_records();
			modal_edit.hide();
		}
		catch(error) {
			modal_edit.hide();
			erroresValidacion.value = error.response.data.errors;
			let options = {
				backdrop: true,
				focus: true,
				keyboard: true
			};

			let error_description = '';

			error_description += '<b class="mh-text-dark">Tipo:</b> HTTP<br>';
			error_description += '<b class="mh-text-dark">Código:</b> ' + error.response.status + ' ' + error.response.statusText + '<br>';
			error_description += '<b class="mh-text-dark">Descripción:</b> ' + error.response.data.message + '<br>';

			$('#modal-error-title').html('Error al guardar cambios en actividad');
			$('#modal-error-description').html('Al guardar el registro se presentó un problema. Intente nuevamente y en caso de persistir reporte el problema.');
			$('#modal-error-code').html(error_description);
			const errorModal = new bootstrap.Modal('#modal-error', options);
			errorModal.show();
		}
		clear_form();
	}
};

const fdelete = async () => {
	try {
		await axios.delete(`/api/activities/${form_delete.value.id}`, headers);
		load_records();
	}
	catch(error) {
		erroresValidacion.value = error.response.data.errors;
		let options = {
			backdrop: true,
			focus: true,
			keyboard: true
		};
		let error_description = '';

		error_description += '<b class="mh-text-dark">Tipo:</b> HTTP<br>';
		error_description += '<b class="mh-text-dark">Código:</b> ' + error.response.status + ' ' + error.response.statusText + '<br>';
		error_description += '<b class="mh-text-dark">Descripción:</b> ' + error.response.data.message + '<br>';

		$('#modal-error-title').html('Error al guardar cambios en departamento');
		$('#modal-error-description').html('Al guardar el registro se presentó un problema. Intente nuevamente y en caso de persistir reporte el problema.');
		$('#modal-error-code').html(error_description);
		const errorModal = new bootstrap.Modal('#modal-error', options);
		errorModal.show();
	}
	Object.assign(form_delete, getInitialForm());
};

</script>