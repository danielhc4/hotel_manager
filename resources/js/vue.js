import './bootstrap';
import { createApp, ref } from 'vue';
import DepartmentComponent from './components/DepartmentsComponent.vue';
import ShiftsComponent from './components/ShiftsComponent.vue';
import EmployeesComponent from './components/EmployeesComponent.vue';
import ActivitiesComponent from './components/ActivitiesComponent.vue';
import CheckListComponent from './components/CheckListComponent.vue';
import AttendanceComponent from './components/AttendanceComponent.vue';
import BonusesTypesComponent from './components/BonusesTypesComponent.vue';
import HomeComponent from './components/HomeComponent.vue';
import ReminderToastsComponent from './components/ReminderToastsComponent.vue';


const app = createApp({
    setup() {
    }
});

app.component('departments-component', DepartmentComponent);
app.component('shifts-component', ShiftsComponent);
app.component('employees-component', EmployeesComponent);
app.component('activities-component', ActivitiesComponent);
app.component('checklist-component', CheckListComponent);
app.component('attendance-component', AttendanceComponent);
app.component('bonuses-types-component', BonusesTypesComponent);
app.component('home-component', HomeComponent);


app.mount('#app');

// App independiente para los avisos de recordatorios; el layout la incluye en todas las páginas
const reminderToastsElement = document.getElementById('reminder-toasts');
if (reminderToastsElement) {
    createApp(ReminderToastsComponent, {
        checklistUrl: reminderToastsElement.dataset.checklistUrl
    }).mount(reminderToastsElement);
}
