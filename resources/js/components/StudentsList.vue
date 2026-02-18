<template>
    <div class="card p-3 shadow-sm">
        <h3>Lista de Estudiantes</h3>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Curso</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="student in students" :key="student.id">
                    <td>{{ student.name }}</td>
                    <td>{{ student.email }}</td>
                    <td>
                        <span class="badge bg-secondary">
                            {{ student.course ? student.course.name : 'Sin curso' }}
                        </span>
                    </td>
                    <td>
                        <button @click="$emit('edit-student', student)" class="btn btn-warning btn-sm me-2">
                            Editar
                        </button>
                        <button @click="deleteStudent(student.id)" class="btn btn-danger btn-sm">
                            Eliminar
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
        <p v-if="students.length === 0" class="text-center text-muted">No hay estudiantes registrados.</p>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    data() {
        return {
            students: []
        }
    },
    mounted() {
        this.getStudents();
    },
    methods: {
        async getStudents() {
            try {
                const res = await axios.get('/api/students');
                this.students = res.data;
            } catch (error) {
                console.error("Error al obtener estudiantes", error);
            }
        },
        async deleteStudent(id) {
            if(confirm('¿Estás seguro de eliminar a este estudiante?')) {
                try {
                    await axios.delete(`/api/students/${id}`);
                    this.getStudents(); // Refrescamos la lista tras borrar
                } catch (error) {
                    alert('Error al eliminar');
                }
            }
        }
    }
}
</script>