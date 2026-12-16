// Colores disponibles para hm-table-badge (resources/sass/_utils.scss)
const badge_colors = ['coral', 'oak', 'gold', 'slate', 'plum', 'plate'];

// Clase de color fija por departamento, para que cada uno se vea igual en todas las tablas
export const department_badge_class = (department_id) => `hm-table-badge-color-${badge_colors[(Number(department_id) - 1) % badge_colors.length] ?? badge_colors[0]}`;
