<template>

    <div class="row h-100">
        <div class="col-12 h-100">
            <div class="card rounded-4 h-100">
                <div class="card-body d-flex flex-column overflow-hidden">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Checklist del día</h5>
                        </div>
                    </div>
                    <div class="row g-3 align-items-end mb-3">
                        <div class="col-12 col-md-3">
                            <label for="filter_frequency" class="form-label">Frecuencia</label>
                            <div class="hm-select-wrap">
                                <select id="filter_frequency" class="form-select" v-model="filters.frequency">
                                    <option :value="null">Todas</option>
                                    <option v-for="frequency in frequency_options" :key="frequency" :value="frequency">{{ format_frequency(frequency) }}</option>
                                </select>
                                <svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"></path></svg>
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="filter_employee" class="form-label">Responsable</label>
                            <div class="hm-select-wrap">
                                <select id="filter_employee" class="form-select" v-model="filters.employee">
                                    <option :value="null">Todos</option>
                                    <option value="general">General</option>
                                    <option v-for="employee in employee_options" :key="employee.id" :value="employee.id">{{ employee.name }}</option>
                                </select>
                                <svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"></path></svg>
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="filter_status" class="form-label">Estado</label>
                            <div class="hm-select-wrap">
                                <select id="filter_status" class="form-select" v-model="filters.status">
                                    <option :value="null">Todos</option>
                                    <option value="pending">Pendiente</option>
                                    <option value="delayed">Atrasada</option>
                                    <option value="performed">Realizada</option>
                                    <option v-if="filters.show_scheduled" value="scheduled">Programada</option>
                                </select>
                                <svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"></path></svg>
                            </div>
                        </div>
                        <div class="col-12 col-md-3 d-flex gap-2">
                            <button type="button" class="btn" :class="filters.show_scheduled ? 'hm-button-oak' : 'hm-button-cream'" :aria-pressed="filters.show_scheduled" @click="toggle_scheduled()" title="Incluir actividades con recordatorio a una fecha y hora futuras">
                                {{ filters.show_scheduled ? 'Ocultar programadas' : 'Ver programadas' }}
                            </button>
                            <button type="button" class="btn hm-button-coral" :disabled="!has_active_filters" @click="clear_filters()">
                                Limpiar filtros
                            </button>
                        </div>
                    </div>
                    <div class="flex-grow-1 overflow-auto">
                        <table class="table hm-table">
                            <thead>
                                <tr>
                                    <th scope="col" class="text-left">Actividad</th>
                                    <th scope="col" class="text-left">Frecuencia</th>
                                    <th scope="col" class="text-left">Descripción</th>
                                    <th scope="col" class="text-left">Responsable</th>
                                    <th scope="col" class="text-left">Estado</th>
                                    <th scope="col" class="text-left">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="activity in filtered_records" :key="activity.checklist_id" :class="{ 'hm-table-row-disable-bg': activity.checklist_performed == 1 }">
                                    <td><span class="hm-table-text-dark-bold">{{ activity.activities_name }}</span></td>
                                    <td>
                                        <span class="badge rounded-pill border hm-table-badge hm-table-badge-color-sort">{{ format_frequency(activity.activities_frecuency) }}</span>
                                        <small v-if="activity.activities_start_time || activity.shifts_entry" class="d-block mt-1 text-secondary">
                                            {{ (activity.activities_start_time || activity.shifts_entry).slice(0, 5) }}
                                        </small>
                                    </td>
                                    <td>{{ activity.activities_description }}</td>
                                    <td>
                                        <div v-if="activity.activities_employees_id != null" class="hm-table-cell">
                                            <div class="hm-avatar">
                                                {{ employee_initials(activity) }}
                                            </div>
                                            <div class="hm-info">
                                                {{ employee_name(activity) }}
                                            </div>
                                        </div>
                                        <span v-else class="text-secondary">General</span>
                                    </td>
                                    <td>
                                        <span v-if="is_scheduled(activity)" class="badge rounded-pill text-bg-light border p-1 px-3 text-secondary" style="font-size: 0.80rem; font-weight: 400;"> <span class="hm-dot-badge"></span> Programada {{ format_reminder(activity) }}</span>
                                        <span v-else-if="activity.checklist_performed == 1" class="badge rounded-pill text-bg-light border p-1 px-3 text-secondary" style="font-size: 0.80rem; font-weight: 400;"> <span class="hm-dot-badge active"></span> Realizada</span>
                                        <span v-else-if="activity.checklist_deleyed == 1" class="badge rounded-pill text-bg-light border p-1 px-3 text-secondary" style="font-size: 0.80rem; font-weight: 400;"> <span class="hm-dot-badge absent"></span> Atrasada {{ daysdiff(activity) }} día/s</span>
                                        <span v-else class="badge rounded-pill text-bg-light border p-1 px-3 text-secondary" style="font-size: 0.80rem; font-weight: 400;"> <span class="hm-dot-badge on-vacations"></span> Pendiente</span>
                                    </td>
                                    <td>
                                        <div class="d-flex">
                                            <button @click="do_activity(activity)" type="button" :disabled="activity.checklist_performed == 1" class="hm-icon-btn" data-bs-toggle="modal" data-bs-target="#do-activity-modal" title="Registrar actividad">
                                                <svg viewBox="0 0 24 24">
                                                    <path d="M20 6L9 17l-5-5"></path>
                                                </svg>
                                            </button>
                                            <button @click="open_reminder(activity)" type="button" :disabled="activity.checklist_performed == 1" class="hm-icon-btn" data-bs-toggle="modal" data-bs-target="#reminder-modal" :title="activity.checklist_reminder ? 'Cambiar recordatorio' : 'Programar recordatorio'">
                                                <svg viewBox="0 0 24 24">
                                                    <circle cx="12" cy="12" r="9"></circle>
                                                    <path d="M12 7v5l3 2"></path>
                                                </svg>
                                            </button>
                                            <button @click="view_notes(activity)" type="button" :disabled="activity.checklist_performed != 1" class="hm-icon-btn" data-bs-toggle="modal" data-bs-target="#notes-modal" title="Ver notas">
                                                <svg viewBox="0 0 24 24">
                                                    <path d="M12 20h9"></path>
                                                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="active_records.length === 0">
                                    <td colspan="6" class="text-center text-secondary">No hay actividades registradas para hoy</td>
                                </tr>
                                <tr v-else-if="filtered_records.length === 0">
                                    <td colspan="6" class="text-center text-secondary">Ninguna actividad coincide con los filtros seleccionados</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para realizar actividad -->
    <div class="modal" id="do-activity-modal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form @submit.prevent="save_activity_do">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">Realizar actividad</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="clear_form()"></button>
                    </div>

                    <div class="modal-body">
                        <div class="d-flex">
                            <div class="w-75 me-3 mb-3">
                                <input type="text" class="form-control hm-input" :value="actividad.activities_name || ''" disabled>
                            </div>
                            <div class="w-25 mb-3">
                                <input type="text" class="form-control hm-input" :value="employee_name(actividad)" disabled>
                            </div>
                        </div>

                        <div class="mb-3 hm-textarea-wrap">
                            <textarea :value="actividad.activities_description || ''" class="form-control hm-textarea" rows="3" style="resize: none;" disabled></textarea>
                        </div>

                        <div class="mb-3 hm-textarea-wrap">
                            <textarea v-model="form_add.note" rows="3" class="form-control hm-textarea" placeholder="Notas"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn hm-button-coral" data-bs-dismiss="modal" @click="clear_form()">
                            Cerrar
                        </button>
                        <button type="submit" class="btn hm-button-oak" data-bs-dismiss="modal">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para consultar notas -->
    <div class="modal" id="notes-modal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form @submit.prevent="add_note">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">Ver notas</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="clear_notes_form()"></button>
                    </div>

                    <div class="modal-body">
                        <div class="d-flex">
                            <div class="w-75 me-3 mb-3">
                                <input type="text" class="form-control hm-input" :value="actividad.activities_name || ''" disabled>
                            </div>
                            <div class="w-25 mb-3">
                                <input type="text" class="form-control hm-input" :value="employee_name(actividad)" disabled>
                            </div>
                        </div>

                        <div class="mb-3 hm-textarea-wrap">
                            <textarea :value="notas_actividad" class="form-control hm-textarea" rows="6" style="resize: none;" disabled></textarea>
                        </div>

                        <!-- Nueva nota -->
                        <label for="new_note" class="form-label">Agregar nota</label>
                        <div class="hm-textarea-wrap" :class="{ 'hm-textarea-wrap-error': error_nueva_nota }">
                            <textarea id="new_note" v-model="nueva_nota" rows="3" maxlength="300" class="form-control hm-textarea" style="resize: none;" placeholder="Escribe una nota adicional"></textarea>
                        </div>
                        <div class="form-text d-flex justify-content-between">
                            <span>{{ error_nueva_nota }}</span>
                            <span>{{ nueva_nota.length }}/300</span>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn hm-button-coral" data-bs-dismiss="modal" @click="clear_notes_form()">
                            Cerrar
                        </button>
                        <button type="submit" class="btn hm-button-oak" :disabled="guardando_nota || nueva_nota.trim().length === 0">
                            {{ guardando_nota ? 'Guardando...' : 'Agregar nota' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para programar recordatorio -->
    <div class="modal" id="reminder-modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form @submit.prevent="save_reminder">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">{{ actividad.checklist_reminder ? 'Cambiar recordatorio' : 'Programar recordatorio' }}</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="clear_reminder_form()"></button>
                    </div>

                    <div class="modal-body">
                        <div class="d-flex">
                            <div class="w-75 me-3 mb-3">
                                <input type="text" class="form-control hm-input" :value="actividad.activities_name || ''" disabled>
                            </div>
                            <div class="w-25 mb-3">
                                <input type="text" class="form-control hm-input" :value="format_frequency(actividad.activities_frecuency)" disabled>
                            </div>
                        </div>

                        <p v-if="cargando_ventana" class="text-secondary mb-0">Cargando...</p>

                        <p v-else-if="ventana_recordatorio && !ventana_recordatorio.available" class="text-secondary mb-0">
                            Ya no queda tiempo en el periodo actual de esta actividad para programar un recordatorio.
                        </p>

                        <template v-else-if="ventana_recordatorio">
                            <p v-if="actividad.checklist_reminder" class="text-secondary">
                                Recordatorio actual: {{ format_reminder(actividad) }}
                            </p>

                            <!-- Actividades diarias: solo se elige la hora, dentro del día actual -->
                            <template v-if="es_diaria">
                                <label for="reminder_time" class="form-label">Hora del recordatorio ({{ format_window_date(ventana_recordatorio.min) }})</label>
                                <input id="reminder_time" type="time" class="form-control hm-input" v-model="reminder_time"
                                    :min="ventana_recordatorio.min.slice(11)" :max="ventana_recordatorio.max.slice(11)" required>
                            </template>

                            <template v-else>
                                <label for="reminder_datetime" class="form-label">Fecha y hora del recordatorio</label>
                                <input id="reminder_datetime" type="datetime-local" class="form-control hm-input" v-model="reminder_datetime"
                                    :min="ventana_recordatorio.min" :max="ventana_recordatorio.max" required>
                            </template>

                            <div class="form-text">
                                Disponible del {{ format_window_date(ventana_recordatorio.min, true) }} al {{ format_window_date(ventana_recordatorio.max, true) }}
                            </div>
                        </template>

                        <div v-if="error_recordatorio" class="form-text text-danger">{{ error_recordatorio }}</div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn hm-button-coral" data-bs-dismiss="modal" @click="clear_reminder_form()">
                            Cerrar
                        </button>
                        <button type="submit" class="btn hm-button-oak" :disabled="guardando_recordatorio || !ventana_recordatorio?.available">
                            {{ guardando_recordatorio ? 'Guardando...' : 'Guardar' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, reactive } from 'vue';

const props = defineProps({
    assetUrl: {
        type: String,
        required: true
    }
});

const getInitialForm = () => ({
    checklist_id: null,
    note: null,
});

const records = ref([]);

// Fecha y hora actual; se actualiza al llegar cada recordatorio para que la actividad reaparezca sin recargar
const now = ref(new Date());

// Cada cuánto se vuelven a pedir los datos para detectar recordatorios creados o cambiados después de abrir la página
const REFRESH_INTERVAL_MS = 60000;
// setTimeout no admite esperas mayores a ~24.8 días
const MAX_TIMEOUT_MS = 2147483647;

let refresh_interval = null;
let reminder_timeout = null;
let request_sequence = 0;

// El recordatorio llega como "YYYY-MM-DD HH:MM:SS"; se reemplaza el espacio para que Date lo interprete como hora local
const to_date = (value) => new Date(value.replace(' ', 'T'));

const is_reminder_due = (activity) => activity.checklist_reminder == null || to_date(activity.checklist_reminder) <= now.value;

const is_scheduled = (activity) => !is_reminder_due(activity);

const getInitialFilters = () => ({
    frequency: null,
    employee: null,
    status: null,
    show_scheduled: false,
});

const filters = reactive(getInitialFilters());

// Oculta las actividades deshabilitadas (is_active = 0) y, salvo que se pidan, las que tienen un recordatorio que aún no llega
const active_records = computed(() => records.value.filter(activity => activity.activities_is_active != 0 && (filters.show_scheduled || is_reminder_due(activity))));

const FREQUENCY_ORDER = ['daily', 'weekly', 'monthly', 'bimonthly', 'quarterly', 'semiannual', 'annual'];

// Frecuencias presentes en las actividades de hoy, en orden de menor a mayor periodo
const frequency_options = computed(() => [...new Set(active_records.value.map(activity => activity.activities_frecuency).filter(Boolean))].sort((a, b) => FREQUENCY_ORDER.indexOf(a) - FREQUENCY_ORDER.indexOf(b)));

// Responsables presentes en las actividades de hoy, ordenados por nombre
const employee_options = computed(() => {
    const employees = new Map();
    active_records.value
        .filter(activity => activity.activities_employees_id != null)
        .forEach(activity => employees.set(activity.activities_employees_id, employee_name(activity)));

    return [...employees]
        .map(([id, name]) => ({ id, name }))
        .sort((a, b) => a.name.localeCompare(b.name, 'es'));
});

function activity_status(activity) {
    if (is_scheduled(activity)) {
        return 'scheduled';
    }

    if (activity.checklist_performed == 1) {
        return 'performed';
    }

    return activity.checklist_deleyed == 1 ? 'delayed' : 'pending';
}

const filtered_records = computed(() => active_records.value.filter(activity => {
    if (filters.frequency !== null && activity.activities_frecuency !== filters.frequency) {
        return false;
    }

    if (filters.employee === 'general' && activity.activities_employees_id != null) {
        return false;
    }

    if (filters.employee !== null && filters.employee !== 'general' && activity.activities_employees_id != filters.employee) {
        return false;
    }

    return filters.status === null || activity_status(activity) === filters.status;
}));

const has_active_filters = computed(() => filters.show_scheduled || [filters.frequency, filters.employee, filters.status].some(value => value !== null));

// Fecha y hora del recordatorio (ej. "14/12 09:30")
function format_reminder(activity) {
    return to_date(activity.checklist_reminder).toLocaleString('es-MX', {
        day: '2-digit',
        month: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
    });
}

// Al ocultar las programadas, el filtro de estado "Programada" deja de tener sentido
function toggle_scheduled() {
    filters.show_scheduled = !filters.show_scheduled;
    if (!filters.show_scheduled && filters.status === 'scheduled') {
        filters.status = null;
    }
}

function clear_filters() {
    Object.assign(filters, getInitialFilters());
}
const actividad = ref({});
const form_add = reactive(getInitialForm());
const notas_actividad = ref('');
const nueva_nota = ref('');
const error_nueva_nota = ref('');
const guardando_nota = ref(false);
const erroresValidacion = ref({});
const ventana_recordatorio = ref(null);
const cargando_ventana = ref(false);
const reminder_time = ref('');
const reminder_datetime = ref('');
const error_recordatorio = ref('');
const guardando_recordatorio = ref(false);

const es_diaria = computed(() => ventana_recordatorio.value?.frequency === 'daily');

const headers = {
    headers: {
        Accept: 'application/json'
    }
};

onMounted(() => {
    load_records();
    refresh_interval = setInterval(load_records, REFRESH_INTERVAL_MS);
    document.addEventListener('visibilitychange', on_visibility_change);
});

onUnmounted(() => {
    clearInterval(refresh_interval);
    clearTimeout(reminder_timeout);
    document.removeEventListener('visibilitychange', on_visibility_change);
});

// Los navegadores retrasan los temporizadores en pestañas ocultas; al volver a la pestaña se actualiza de inmediato
function on_visibility_change() {
    if (document.visibilityState === 'visible') {
        load_records();
    }
}

async function load_records() {
    // Si una petición anterior responde después que una más nueva, su respuesta se descarta
    const current_request = ++request_sequence;
    try {
        const { data } = await axios.get('/api/checkList_today', headers);
        if (current_request !== request_sequence) {
            return;
        }
        records.value = data;
        now.value = new Date();
        schedule_next_reminder();
    } catch (error) {
        console.error('Error al cargar las actividades:', error);
    }
}

// Programa un temporizador para el recordatorio futuro más cercano; al cumplirse, la actividad aparece en la tabla
function schedule_next_reminder() {
    clearTimeout(reminder_timeout);

    const upcoming_reminders = records.value
        .filter(activity => activity.checklist_reminder != null)
        .map(activity => to_date(activity.checklist_reminder).getTime())
        .filter(time => time > Date.now());

    if (upcoming_reminders.length === 0) {
        return;
    }

    const delay = Math.min(Math.min(...upcoming_reminders) - Date.now(), MAX_TIMEOUT_MS);
    reminder_timeout = setTimeout(() => {
        now.value = new Date();
        schedule_next_reminder();
    }, delay + 100);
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

function daysdiff(activity) {
    let MS_POR_DIA = 1000 * 60 * 60 * 24;
    let ahora = new Date();
    let fecha = new Date(activity.checklist_created_at.replace(" ", "T"));
    let diferenciaMs = ahora - fecha;

    return Math.round(diferenciaMs / MS_POR_DIA);
}

function employee_name(activity) {
    return [
        activity.employees_first_name,
        activity.employees_middle_name,
        activity.employees_paternal_surename,
        activity.employees_maternal_surename,
    ].filter(Boolean).join(' ');
}

// Iniciales del responsable para el avatar (ej. "SL")
function employee_initials(activity) {
    return [activity.employees_first_name, activity.employees_paternal_surename]
        .filter(Boolean)
        .map(name => name.charAt(0))
        .join('');
}

function clear_form() {
    Object.assign(form_add, getInitialForm());
}

function do_activity(activity) {
    actividad.value = activity;
    form_add.checklist_id = activity.checklist_id;
}

function clear_notes_form() {
    nueva_nota.value = '';
    error_nueva_nota.value = '';
}

const view_notes = async (activity) => {
    actividad.value = activity;
    clear_notes_form();
    await load_activity_notes(activity.checklist_id);
}

// Agrega una nota al elemento de la checklist y la muestra al final de las anteriores
const add_note = async () => {
    const note = nueva_nota.value.trim();
    if (note.length === 0) {
        error_nueva_nota.value = 'Escribe una nota antes de agregarla';
        return;
    }

    guardando_nota.value = true;
    error_nueva_nota.value = '';
    try {
        await axios.post('/api/checkListNotes', { checklist_id: actividad.value.checklist_id, note }, headers);
        nueva_nota.value = '';
        await load_activity_notes(actividad.value.checklist_id);
    } catch (error) {
        error_nueva_nota.value = error.response?.data?.message || 'No se pudo guardar la nota. Intente nuevamente.';
    } finally {
        guardando_nota.value = false;
    }
}

// Muestra las notas registradas para ese elemento de la checklist, de la más antigua a la más reciente
async function load_activity_notes(checklist_id) {
    notas_actividad.value = 'Cargando notas...';

    try {
        const { data } = await axios.get(`/api/checkListNotes/${checklist_id}`, headers);

        if (data.length === 0) {
            notas_actividad.value = 'Esta actividad no tiene notas.';
            return;
        }

        notas_actividad.value = data
            .map(note => `${new Date(note.created_at).toLocaleString('es-MX')}\n${note.note}`)
            .join('\n--------------------\n');
    } catch (error) {
        console.error('Error al cargar las notas:', error);
        notas_actividad.value = 'No se pudieron cargar las notas. Intente nuevamente.';
    }
}

function clear_reminder_form() {
    ventana_recordatorio.value = null;
    reminder_time.value = '';
    reminder_datetime.value = '';
    error_recordatorio.value = '';
}

// "YYYY-MM-DDTHH:MM" → "12/12/2026" (o "12/12/2026 08:19" con la hora)
function format_window_date(value, with_time = false) {
    const [date, time] = value.split('T');
    const formatted_date = date.split('-').reverse().join('/');

    return with_time ? `${formatted_date} ${time}` : formatted_date;
}

// Carga el rango permitido según la frecuencia y propone el recordatorio actual si sigue dentro del rango
const open_reminder = async (activity) => {
    actividad.value = activity;
    clear_reminder_form();
    cargando_ventana.value = true;

    try {
        const { data } = await axios.get(`/api/checkList/${activity.checklist_id}/reminder_window`, headers);
        ventana_recordatorio.value = data;

        if (!data.available) {
            return;
        }

        const current = activity.checklist_reminder?.replace(' ', 'T').slice(0, 16);
        const proposed = current && current >= data.min && current <= data.max ? current : data.min;
        reminder_datetime.value = proposed;
        reminder_time.value = proposed.slice(11);
    } catch (error) {
        error_recordatorio.value = error.response?.data?.message || 'No se pudo consultar el periodo de la actividad. Intente nuevamente.';
    } finally {
        cargando_ventana.value = false;
    }
}

const save_reminder = async () => {
    const reminder = es_diaria.value
        ? `${ventana_recordatorio.value.min.slice(0, 10)}T${reminder_time.value}`
        : reminder_datetime.value;

    if (reminder < ventana_recordatorio.value.min || reminder > ventana_recordatorio.value.max) {
        error_recordatorio.value = `El recordatorio debe estar entre ${format_window_date(ventana_recordatorio.value.min, true)} y ${format_window_date(ventana_recordatorio.value.max, true)}.`;
        return;
    }

    guardando_recordatorio.value = true;
    error_recordatorio.value = '';
    try {
        await axios.put(`/api/checkList/${actividad.value.checklist_id}/reminder`, { reminder: reminder.replace('T', ' ') + ':00' }, headers);
        bootstrap.Modal.getOrCreateInstance('#reminder-modal').hide();
        clear_reminder_form();
        await load_records();
    } catch (error) {
        error_recordatorio.value = error.response?.data?.message || 'No se pudo guardar el recordatorio. Intente nuevamente.';
    } finally {
        guardando_recordatorio.value = false;
    }
}

const save_activity_do = async () => {
    try {
        await axios.post('/api/checkListNotes', form_add, headers);

        await load_records();
        clear_form();
    } catch (error) {
        erroresValidacion.value = error.response?.data?.errors || {};

        const options = {
            backdrop: true,
            focus: true,
            keyboard: true
        };

        let error_description = '';
        error_description += '<b class="mh-text-dark">Tipo:</b> HTTP<br>';
        error_description += '<b class="mh-text-dark">Código:</b> '
            + (error.response?.status || '') + ' '
            + (error.response?.statusText || '') + '<br>';
        error_description += '<b class="mh-text-dark">Descripción:</b> '
            + (error.response?.data?.message || error.message) + '<br>';

        $('#modal-error-title').html('Error al registrar actividad');
        $('#modal-error-description').html(
            'Al guardar el registro se presentó un problema. Intente nuevamente y, en caso de persistir, reporte el problema.'
        );
        $('#modal-error-code').html(error_description);

        const errorModal = new bootstrap.Modal('#modal-error', options);
        errorModal.show();
    }
};

</script>
