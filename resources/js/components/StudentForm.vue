<template>
    <div class="card p-3 mb-4 shadow-sm border-info">
        <h3>{{ editing ? 'Editar Alumno' : 'Nuevo Alumno' }}</h3>
        
        <div v-if="errorMessage" class="alert alert-danger">
            {{ errorMessage }}
        </div>

        <form @submit.prevent="submitForm">
            <div class="mb-2">
                <label>Nombre:</label>
                <input v-model="form.name" type="text" class="form-control" required>
            </div>
            
            <div class="mb-2">
                <label>Email:</label>
                <input v-model="form.email" type="email" class="form-control" required>
                <small class="text-muted">Debe ser único.</small>
            </div>

            <div class="mb-2">
                <label>Curso:</label>
                <select v-model="form.course_id" class="form-control" required>
                    <option v-for="c in courses" :key="c.id" :value="c.id">{{ c.name }}</option>
                </select>
            </div>

            <button type="submit" :class="editing ? 'btn btn-warning' : 'btn btn-info text-white'">
                {{ editing ? 'Actualizar Alumno' : 'Registrar Alumno' }}
            </button>
            <button v-if="editing" @click="cancelEdit" type="button" class="btn btn-secondary ms-2">Cancelar</button>
        </form>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    data() {
        return {
            editing: false,
            errorMessage: '', // 1. Variable para guardar el mensaje de error
            courses: [],
            form: { id: null, name: '', email: '', course_id: '' }
        }
    },
    mounted() { this.getCourses(); },
    methods: {
        async getCourses() {
            const res = await axios.get('/api/courses');
            this.courses = res.data;
        },
        async submitForm() {
            this.errorMessage = ''; // Limpiamos errores viejos antes de enviar

            try {
                if (this.editing) {
                    await axios.put(`/api/students/${this.form.id}`, this.form);
                } else {
                    await axios.post('/api/students', this.form);
                }
                
                this.cancelEdit();
                this.$emit('student-added');

            } catch (error) {
                // 2. Aquí capturamos el error 422 de Laravel
                if (error.response && error.response.status === 422) {
                    this.errorMessage = "Error: El correo electrónico ya existe o el formulario es inválido.";
                } else {
                    this.errorMessage = "Ocurrió un error inesperado en el servidor.";
                }
            }
        },
        cancelEdit() {
            this.editing = false;
            this.errorMessage = ''; // Limpiar error al cancelar
            this.form = { id: null, name: '', email: '', course_id: '' };
        }
    }
}
</script>