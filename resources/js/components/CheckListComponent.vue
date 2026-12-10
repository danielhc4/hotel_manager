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
                                <th scope="col" class="text-left">Registrar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="activity in records"
                                :key="activity.checklist_id"
                                :class="{
                                    'hm-table-row-disable-bg': activity_has_notes(activity.activities_id)
                                }"
                            >
                                <td>{{ activity.activities_name }}</td>
                                <td>
                                    <span class="badge hm-table-badge hm-table-badge-color-oak">
                                        {{ format_frequency(activity.activities_frecuency) }}
                                    </span>
                                    <small
                                        v-if="activity.activities_start_time"
                                        class="d-block mt-1"
                                    >
                                        {{ activity.activities_start_time }}
                                    </small>
                                </td>
                                <td>{{ activity.activities_description }}</td>
                                <td>
                                    <span
                                        v-if="activity.activities_employees_id == null"
                                        class="badge hm-table-badge hm-table-badge-color-gold"
                                    >
                                        Actividad General
                                    </span>
                                    <span
                                        v-else
                                        class="badge hm-table-badge hm-table-badge-color-oak"
                                    >
                                        {{ employee_name(activity) }}
                                    </span>
                                </td>
                                <td class="d-flex">
                                    <button
                                        @click="do_activity(activity)"
                                        type="button"
                                        :disabled="activity_has_notes(activity.activities_id)"
                                        class="hm-icon-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#do-activity-modal"
                                        title="Registrar actividad"
                                    >
                                        <svg viewBox="0 0 24 24">
                                            <path d="M20 6L9 17l-5-5"></path>
                                        </svg>
                                    </button>

                                    <button
                                        @click="view_notes(activity)"
                                        type="button"
                                        :disabled="!activity_has_notes(activity.activities_id)"
                                        class="hm-icon-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#notes-modal"
                                        title="Ver notas"
                                    >
                                        <svg viewBox="0 0 24 24">
                                            <path d="M12 20h9"></path>
                                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"></path>
                                        </svg>
                                    </button>
                                </td>
                            </tr>

                            <tr v-if="records.length === 0">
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
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                            @click="clear_form()"
                        ></button>
                    </div>

                    <div class="modal-body">
                        <div class="d-flex">
                            <div class="w-75 me-3 mb-3">
                                <input
                                    type="text"
                                    class="form-control hm-input"
                                    :value="actividad.activities_name || ''"
                                    disabled
                                >
                            </div>
                            <div class="w-25 mb-3">
                                <input
                                    type="text"
                                    class="form-control hm-input"
                                    :value="actividad.activities_employees_id == null
                                        ? 'Confianza: No'
                                        : 'Confianza: Sí'"
                                    disabled
                                >
                            </div>
                        </div>

                        <div class="mb-3 hm-textarea-wrap">
                            <textarea
                                :value="actividad.activities_description || ''"
                                class="form-control hm-textarea"
                                rows="3"
                                style="resize: none;"
                                disabled
                            ></textarea>
                        </div>

                        <div class="mb-3 hm-textarea-wrap">
                            <textarea
                                v-model="form_add.notes"
                                rows="3"
                                class="form-control hm-textarea"
                                placeholder="Notas"
                            ></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn hm-button-coral"
                            data-bs-dismiss="modal"
                            @click="clear_form()"
                        >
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
                <form @submit.prevent="save_activity_do">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">Ver notas</h1>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                            @click="clear_form()"
                        ></button>
                    </div>

                    <div class="modal-body">
                        <div class="d-flex">
                            <div class="w-75 me-3 mb-3">
                                <input
                                    type="text"
                                    class="form-control hm-input"
                                    :value="actividad.activities_name || ''"
                                    disabled
                                >
                            </div>
                            <div class="w-25 mb-3">
                                <input
                                    type="text"
                                    class="form-control hm-input"
                                    :value="actividad.activities_employees_id == null
                                        ? 'Confianza: No'
                                        : 'Confianza: Sí'"
                                    disabled
                                >
                            </div>
                        </div>

                        <div class="mb-3 hm-textarea-wrap">
                            <textarea
                                :value="notas_actividad"
                                class="form-control hm-textarea"
                                rows="6"
                                style="resize: none;"
                                disabled
                            ></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn hm-button-coral"
                            data-bs-dismiss="modal"
                            @click="clear_form()"
                        >
                            Cerrar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, reactive } from 'vue';

const props = defineProps({
    assetUrl: {
        type: String,
        required: true
    }
});

const getInitialForm = () => ({
    activities_id: null,
    notes: null,
});

const records = ref([]);
const actividad = ref({});
const form_add = reactive(getInitialForm());
const notes = ref([]);
const notas_actividad = ref('');
const erroresValidacion = ref({});

const headers = {
    headers: {
        Accept: 'application/json'
    }
};

onMounted(() => {
    load_records();
    load_notes();
});

async function load_records() {
    try {
        const { data } = await axios.get('/api/checkList_today', headers);
        records.value = data;
    } catch (error) {
        console.error('Error al cargar las actividades:', error);
    }
}

async function load_notes() {
    try {
        const { data } = await axios.get('/api/checkList_today_notes', headers);
        notes.value = data;
    } catch (error) {
        console.error('Error al cargar las notas:', error);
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

function employee_name(activity) {
    return [
        activity.employees_first_name,
        activity.employees_middle_name,
        activity.employees_paternal_surename,
        activity.employees_maternal_surename,
    ].filter(Boolean).join(' ');
}

function activity_has_notes(activities_id) {
    return notes.value.some(note => note.activities_id == activities_id);
}

function clear_form() {
    Object.assign(form_add, getInitialForm());
}

function do_activity(activity) {
    actividad.value = activity;
    form_add.activities_id = activity.activities_id;
}

function view_notes(activity) {
    actividad.value = activity;
    form_add.activities_id = activity.activities_id;

    const activityNotes = notes.value.filter(
        note => note.activities_id == activity.activities_id
    );

    notas_actividad.value = activityNotes.map(note => {
        const date = new Date(note.created_at);
        return `${date.toLocaleString('es-MX')}\n${note.notes}\n--------------------`;
    }).join('\n');
}

const save_activity_do = async () => {
    try {
        await axios.post('/api/checkList', form_add, headers);

        await load_records();
        await load_notes();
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
