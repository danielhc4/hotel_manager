<template>

	<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1090;">
		<template v-for="toast in toasts" :key="toast.key">
		<div v-if="toast.type === 'expiring'" :id="toast.key" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
			<div class="toast-header">
				<span class="badge rounded-pill text-bg-light border p-1 px-2 me-2"><span class="hm-dot-badge absent"></span></span>
				<strong class="me-auto">{{ toast.names.length === 1 ? 'Actividad por vencer' : 'Actividades por vencer' }}</strong>
				<small class="text-secondary">{{ toast.time }}</small>
				<button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
			</div>
			<div class="toast-body">
				<p v-if="toast.names.length === 1" class="mb-2">La actividad <b>{{ toast.names[0] }}</b> vence a las {{ toast.time }} y sigue pendiente.</p>
				<template v-else>
					<p class="mb-1">Estas actividades vencen a las {{ toast.time }} y siguen pendientes:</p>
					<ul class="mb-2 ps-3">
						<li v-for="(name, index) in toast.names" :key="index"><b>{{ name }}</b></li>
					</ul>
				</template>
				<a :href="checklistUrl" class="btn btn-sm hm-button-oak">Ver checklist</a>
			</div>
		</div>
		<div v-else :id="toast.key" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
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
		</template>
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
// Minutos de anticipación con que se avisa que una actividad pendiente está por vencer
const EXPIRING_NOTICE_MINUTES = 5;
const EXPIRING_STORAGE_KEY = 'hm_notified_expiring';

const toasts = ref([]);
const reminders = ref([]);
const expiring = ref([]);

let refresh_interval = null;
let reminder_timeout = null;
let expiring_timeout = null;
let request_sequence = 0;
let expiring_request_sequence = 0;

const headers = {
	headers: {
		Accept: 'application/json'
	}
};

// El recordatorio llega como "YYYY-MM-DD HH:MM:SS"; se reemplaza el espacio para que Date lo interprete como hora local
const to_date = (value) => new Date(value.replace(' ', 'T'));

const time_formatter = new Intl.DateTimeFormat('es-MX', { hour: '2-digit', minute: '2-digit' });

onMounted(() => {
	load_all();
	refresh_interval = setInterval(load_all, REFRESH_INTERVAL_MS);
	document.addEventListener('visibilitychange', on_visibility_change);
});

onUnmounted(() => {
	clearInterval(refresh_interval);
	clearTimeout(reminder_timeout);
	clearTimeout(expiring_timeout);
	document.removeEventListener('visibilitychange', on_visibility_change);
});

// Los navegadores retrasan los temporizadores en pestañas ocultas; al volver a la pestaña se revisa de inmediato
function on_visibility_change() {
	if (document.visibilityState === 'visible') {
		load_all();
	}
}

function load_all() {
	load_reminders();
	load_expiring();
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
		forget_missing(STORAGE_KEY, reminders.value);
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
	await push_toast({
		key: `reminder-toast-${reminder.checklist_id}-${Date.now()}`,
		type: 'reminder',
		name: reminder.activities_name,
		time: time_formatter.format(to_date(reminder.checklist_reminder)),
	});
}

async function load_expiring() {
	const current_request = ++expiring_request_sequence;
	try {
		const { data } = await axios.get('/api/checkList_expiring', headers);
		if (current_request !== expiring_request_sequence) {
			return;
		}
		expiring.value = data;
		forget_missing(EXPIRING_STORAGE_KEY, expiring.value);
		check_expiring();
	} catch (error) {
		console.error('Error al cargar las actividades por vencer:', error);
	}
}

const notice_time = (activity) => to_date(activity.expires_at).getTime() - EXPIRING_NOTICE_MINUTES * 60000;

// Agrupa en un solo toast las actividades que vencen a la misma hora y entran en su aviso previo; programa la siguiente revisión
function check_expiring() {
	clearTimeout(expiring_timeout);

	const now = Date.now();
	const notified = get_notified(EXPIRING_STORAGE_KEY);
	const groups = new Map();

	expiring.value
		.filter(activity => notice_time(activity) <= now && to_date(activity.expires_at).getTime() > now)
		.filter(activity => notified[activity.checklist_id] !== activity.expires_at)
		.forEach(activity => {
			notified[activity.checklist_id] = activity.expires_at;
			if (!groups.has(activity.expires_at)) {
				groups.set(activity.expires_at, []);
			}
			groups.get(activity.expires_at).push(activity.activities_name);
		});

	save_notified(notified, EXPIRING_STORAGE_KEY);

	groups.forEach((names, expires_at) => push_toast({
		key: `expiring-toast-${to_date(expires_at).getTime()}-${Date.now()}`,
		type: 'expiring',
		names,
		time: time_formatter.format(to_date(expires_at)),
	}));

	const upcoming_notices = expiring.value
		.map(notice_time)
		.filter(time => time > now);

	if (upcoming_notices.length === 0) {
		return;
	}

	const delay = Math.min(Math.min(...upcoming_notices) - now, MAX_TIMEOUT_MS);
	expiring_timeout = setTimeout(check_expiring, delay + 100);
}

async function push_toast(toast) {
	const key = toast.key;
	toasts.value.push(toast);

	await nextTick();

	const element = document.getElementById(key);
	element.addEventListener('hidden.bs.toast', () => {
		toasts.value = toasts.value.filter(toast => toast.key !== key);
	});
	// El toast permanece hasta que el usuario lo cierre
	bootstrap.Toast.getOrCreateInstance(element, { autohide: false }).show();
}

// Guarda en el navegador qué avisos ya se mostraron ({ checklist_id: fecha avisada })
function get_notified(storage_key = STORAGE_KEY) {
	try {
		return JSON.parse(localStorage.getItem(storage_key)) ?? {};
	} catch {
		return {};
	}
}

function save_notified(notified, storage_key = STORAGE_KEY) {
	localStorage.setItem(storage_key, JSON.stringify(notified));
}

// Elimina los avisos de elementos que ya no regresa el servidor (realizados, vencidos o con más de 24 h) para no acumularlos
function forget_missing(storage_key, items) {
	const current_ids = new Set(items.map(item => String(item.checklist_id)));
	const notified = get_notified(storage_key);
	Object.keys(notified)
		.filter(id => !current_ids.has(id))
		.forEach(id => delete notified[id]);
	save_notified(notified, storage_key);
}
</script>
