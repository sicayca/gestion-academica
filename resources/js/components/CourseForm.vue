<template>
    <div class="card p-3 mb-4 shadow-sm border-primary">
        <h3>{{ editing ? 'Editar Curso' : 'Nuevo Curso' }}</h3>

        <div v-if="errorMessage" class="alert alert-danger">
            {{ errorMessage }}
        </div>

        <form @submit.prevent="submitForm">
            <div class="mb-2">
                <label>Nombre:</label>
                <input v-model="form.name" type="text" class="form-control" required>
                <small class="text-muted">No puede haber dos cursos iguales.</small>
            </div>
            
            <div class="mb-2">
                <label>Descripción:</label>
                <textarea v-model="form.description" class="form-control"></textarea>
            </div>

            <button type="submit" :class="editing ? 'btn btn-warning' : 'btn btn-success'">
                {{ editing ? 'Actualizar' : 'Guardar Curso' }}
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
            errorMessage: '', // Variable para el error
            form: { id: null, name: '', description: '' }
        }
    },
    methods: {
        async submitForm() {
            this.errorMessage = ''; // Limpiar errores previos

            try {
                if (this.editing) {
                    await axios.put(`/api/courses/${this.form.id}`, this.form);
                } else {
                    await axios.post('/api/courses', this.form);
                }
                this.cancelEdit();
                this.$emit('course-added'); 
            } catch (error) {
                // Capturar el error 422 (Nombre duplicado)
                if (error.response && error.response.status === 422) {
                    this.errorMessage = "Error: Ya existe un curso con ese nombre.";
                } else {
                    this.errorMessage = "Ocurrió un error inesperado.";
                }
            }
        },
        cancelEdit() {
            this.editing = false;
            this.errorMessage = '';
            this.form = { id: null, name: '', description: '' };
        }
    }
}
</script>