<template>

    <div class="row">
        <div class="col-12 h-100">
            <div class="card rounded-4 mb-5">
                <div class="card-body">
                    <table class="table hm-table mb-5">
                        <thead>
                            <tr>
                                <th scope="col" class="text-left">Actividad</th>
                                <th scope="col" class="text-left">Frecuencia</th>
                                <th scope="col" class="text-left">Descripción</th>
                                <th scope="col" class="text-left">Responsable</th>
                                <th scope="col" class="text-left">En tiempo</th>
                                <th scope="col" class="text-left">Registrar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="activity in active_records" :key="activity.checklist_id" :class="{ 'hm-table-row-disable-bg': activity.checklist_performed}">
                                <td>{{ activity.activities_name }}</td>
                                <td>
                                    <span class="badge hm-table-badge hm-table-badge-color-oak">
                                        {{ format_frequency(activity.activities_frecuency) }}
                                    </span>
                                    <small v-if="activity.activities_start_time" class="d-block mt-1">
                                        {{ activity.activities_start_time }}
                                    </small>
                                    <small v-else-if="activity.shifts_entry" class="d-block mt-1">
                                        {{ activity.shifts_entry }}
                                    </small>
                                </td>
                                <td>{{ activity.activities_description }}</td>
                                <td>
                                    <span v-if="activity.activities_employees_id == null" class="badge hm-table-badge hm-table-badge-color-gold">
                                        Actividad General
                                    </span>
                                    <span v-else class="badge hm-table-badge hm-table-badge-color-oak">
                                        {{ employee_name(activity) }}
                                    </span>
                                </td>
                                <td>
                                    <span v-if="activity.checklist_performed == 1" class="badge hm-table-badge hm-table-badge-color-oak">
                                        Realizada
                                    </span>
                                    <span v-else-if="activity.checklist_performed == 0 && activity.checklist_deleyed == 0" class="badge hm-table-badge hm-table-badge-color-oak">
                                        En tiempo
                                    </span>
                                    <span v-else-if="activity.checklist_performed == 0 && activity.checklist_deleyed == 1" class="badge hm-table-badge hm-table-badge-color-coral">
                                        Atrasada {{ daysdiff(activity) }} día/s
                                    </span>
                                </td>
                                <td class="d-flex">
                                    <button @click="do_activity(activity)" type="button" :disabled="activity.checklist_performed == 1" class="hm-icon-btn" data-bs-toggle="modal" data-bs-target="#do-activity-modal" title="Registrar actividad">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M20 6L9 17l-5-5"></path>
                                        </svg>
                                    </button>

                                    <button @click="view_notes(activity)" type="button" :disabled="activity.checklist_performed != 1" class="hm-icon-btn" data-bs-toggle="modal" data-bs-target="#notes-modal" title="Ver notas">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M12 20h9"></path>
                                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"></path>
                                        </svg>
                                    </button>
                                </td>
                            </tr>

                            <tr v-if="active_records.length === 0">
                                <td colspan="5" class="text-center">
                                    No hay actividades registradas para hoy.
                                </td>
                            </tr>
                        </tbody>
                    </table>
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

</template>

<script setup>
import { ref, computed, onMounted, reactive } from 'vue';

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

// Oculta las actividades deshabilitadas (is_active = 0)
const active_records = computed(() => records.value.filter(activity => activity.activities_is_active != 0));
const actividad = ref({});
const form_add = reactive(getInitialForm());
const notas_actividad = ref('');
const nueva_nota = ref('');
const error_nueva_nota = ref('');
const guardando_nota = ref(false);
const erroresValidacion = ref({});

const headers = {
    headers: {
        Accept: 'application/json'
    }
};

onMounted(() => {
    setInterval(load_records(), 5000);
});

async function load_records() {
    try {
        const { data } = await axios.get('/api/checkList_today', headers);
        records.value = data;
    } catch (error) {
        console.error('Error al cargar las actividades:', error);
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
