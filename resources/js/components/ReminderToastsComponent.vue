<template>

	<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1090;">
		<div v-for="toast in toasts" :key="toast.key" :id="toast.key" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
			<div class="toast-header">
				<span class="badge rounded-pill text-bg-light border p-1 px-2 me-2"><span class="hm-dot-badge on-vacations"></span></span>
				<strong class="me-auto">Actividad activada</strong>
				<small class="text-secondary">{{ toast.time }}</small>
				<button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
			</div>
			<div class="toast-body">
				<p class="mb-2">Se activó la actividad <b>{{ toast.name }}</b> en el checklist.</p>
				<a :href="checklistUrl" class="btn btn-sm hm-button-oak">Ver checklist</a>
			</div>
		</div>
	</div>

</template>
<script setup>
import { ref, nextTick, onMounted, onUnmounted } from 'vue';

const props = defineProps({
	checklistUrl: {
		type: String,
		required: true
	}
});

// Cada cuánto se vuelven a pedir los recordatorios para detectar los creados o cambiados en otra parte
const REFRESH_INTERVAL_MS = 60000;
// setTimeout no admite esperas mayores a ~24.8 días
const MAX_TIMEOUT_MS = 2147483647;
// La aplicación recarga la página al navegar; aquí se recuerda qué recordatorios ya se avisaron para no repetirlos
const STORAGE_KEY = 'hm_notified_reminders';

const toasts = ref([]);
const reminders = ref([]);

let refresh_interval = null;
let reminder_timeout = null;
let request_sequence = 0;

const headers = {
	headers: {
		Accept: 'application/json'
	}
};

// El recordatorio llega como "YYYY-MM-DD HH:MM:SS"; se reemplaza el espacio para que Date lo interprete como hora local
const to_date = (value) => new Date(value.replace(' ', 'T'));

const time_formatter = new Intl.DateTimeFormat('es-MX', { hour: '2-digit', minute: '2-digit' });

onMounted(() => {
	load_reminders();
	refresh_interval = setInterval(load_reminders, REFRESH_INTERVAL_MS);
	document.addEventListener('visibilitychange', on_visibility_change);
});

onUnmounted(() => {
	clearInterval(refresh_interval);
	clearTimeout(reminder_timeout);
	document.removeEventListener('visibilitychange', on_visibility_change);
});

// Los navegadores retrasan los temporizadores en pestañas ocultas; al volver a la pestaña se revisa de inmediato
function on_visibility_change() {
	if (document.visibilityState === 'visible') {
		load_reminders();
	}
}

async function load_reminders() {
	// Si una petición anterior responde después que una más nueva, su respuesta se descarta
	const current_request = ++request_sequence;
	try {
		const { data } = await axios.get('/api/checkList_reminders', headers);
		if (current_request !== request_sequence) {
			return;
		}
		reminders.value = data;
		forget_missing_reminders();
		check_reminders();
	} catch (error) {
		console.error('Error al cargar los recordatorios:', error);
	}
}

// Muestra un toast por cada recordatorio vencido que no se haya avisado y programa el siguiente
function check_reminders() {
	clearTimeout(reminder_timeout);

	const now = Date.now();
	const notified = get_notified();

	reminders.value
		.filter(reminder => to_date(reminder.checklist_reminder).getTime() <= now)
		.filter(reminder => notified[reminder.checklist_id] !== reminder.checklist_reminder)
		.forEach(reminder => {
			notified[reminder.checklist_id] = reminder.checklist_reminder;
			show_toast(reminder);
		});

	save_notified(notified);

	const upcoming_reminders = reminders.value
		.map(reminder => to_date(reminder.checklist_reminder).getTime())
		.filter(time => time > now);

	if (upcoming_reminders.length === 0) {
		return;
	}

	const delay = Math.min(Math.min(...upcoming_reminders) - now, MAX_TIMEOUT_MS);
	reminder_timeout = setTimeout(check_reminders, delay + 100);
}

async function show_toast(reminder) {
	const key = `reminder-toast-${reminder.checklist_id}-${Date.now()}`;
	toasts.value.push({
		key,
		name: reminder.activities_name,
		time: time_formatter.format(to_date(reminder.checklist_reminder)),
	});

	await nextTick();

	const element = document.getElementById(key);
	element.addEventListener('hidden.bs.toast', () => {
		toasts.value = toasts.value.filter(toast => toast.key !== key);
	});
	// El toast permanece hasta que el usuario lo cierre
	bootstrap.Toast.getOrCreateInstance(element, { autohide: false }).show();
}

// Guarda en el navegador qué recordatorios ya se avisaron ({ checklist_id: reminder })
function get_notified() {
	try {
		return JSON.parse(localStorage.getItem(STORAGE_KEY)) ?? {};
	} catch {
		return {};
	}
}

function save_notified(notified) {
	localStorage.setItem(STORAGE_KEY, JSON.stringify(notified));
}

// Elimina los recordatorios que ya no regresa el servidor (realizados o con más de 24 h) para no acumularlos
function forget_missing_reminders() {
	const current_ids = new Set(reminders.value.map(reminder => String(reminder.checklist_id)));
	const notified = get_notified();
	Object.keys(notified)
		.filter(id => !current_ids.has(id))
		.forEach(id => delete notified[id]);
	save_notified(notified);
}
</script>
