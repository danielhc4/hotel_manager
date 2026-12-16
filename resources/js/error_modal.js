import { Modal } from 'bootstrap';

const escape_html = (value) => String(value ?? '')
	.replaceAll('&', '&amp;')
	.replaceAll('<', '&lt;')
	.replaceAll('>', '&gt;')
	.replaceAll('"', '&quot;')
	.replaceAll("'", '&#039;');

// Muestra el modal de error del layout (#modal-error) con el detalle de un error de axios.
// Si no hubo respuesta del servidor (sin conexión, tiempo agotado) lo indica en lugar de fallar.
export function show_error_modal(title, error, description = 'Al guardar el registro se presentó un problema. Intente nuevamente y en caso de persistir reporte el problema.') {
	const response = error?.response;
	const code = response
		? `${response.status} ${response.statusText ?? ''}`
		: 'Sin respuesta del servidor';
	const message = response?.data?.message ?? error?.message ?? 'Error desconocido';

	document.getElementById('modal-error-title').textContent = title;
	document.getElementById('modal-error-description').textContent = description;
	document.getElementById('modal-error-code').innerHTML = [
		`<b class="hm-text-dark">Tipo:</b> HTTP`,
		`<b class="hm-text-dark">Código:</b> ${escape_html(code)}`,
		`<b class="hm-text-dark">Descripción:</b> ${escape_html(message)}`,
	].join('<br>');

	Modal.getOrCreateInstance('#modal-error', {
		backdrop: true,
		focus: true,
		keyboard: true
	}).show();
}
