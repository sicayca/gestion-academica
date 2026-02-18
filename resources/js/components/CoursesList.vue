<template>
    <div class="card p-3 shadow-sm">
        <h3>Lista de Cursos</h3>
        <ul class="list-group">
            <li v-for="c in courses" :key="c.id" class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <strong>{{ c.name }}</strong>
                    <p class="mb-0 small text-muted">{{ c.description }}</p>
                </div>
                <div>
                    <button @click="$emit('edit-course', c)" class="btn btn-outline-warning btn-sm me-1">Editar</button>
                    <button @click="deleteCourse(c.id)" class="btn btn-outline-danger btn-sm">Borrar</button>
                </div>
            </li>
        </ul>
    </div>
</template>

<script>
import axios from 'axios';
export default {
    data() { return { courses: [] } },
    mounted() { this.getCourses(); },
    methods: {
        async getCourses() {
            const res = await axios.get('/api/courses');
            this.courses = res.data;
        },
        async deleteCourse(id) {
            if (confirm('¿Borrar curso? Se eliminarán también sus alumnos.')) {
                await axios.delete(`/api/courses/${id}`);
                this.getCourses();
                this.$emit('course-deleted');
            }
        }
    }
}
</script>