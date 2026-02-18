import { createRouter, createWebHistory } from 'vue-router';
import CoursesView from './views/CoursesView.vue';
import StudentsView from './views/StudentsView.vue';

const routes = [
    { path: '/', redirect: '/cursos' },
    { path: '/cursos', component: CoursesView },
    { path: '/estudiantes', component: StudentsView },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;