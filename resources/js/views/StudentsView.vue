<template>
    <div>
        <h2 class="mb-3">Gestión de Estudiantes</h2>
        <StudentForm ref="sForm" @student-added="refresh" />
        <hr>
        <StudentsList ref="sList" @edit-student="editS" />
    </div>
</template>

<script>
import StudentForm from '../components/StudentForm.vue';
import StudentsList from '../components/StudentsList.vue';

export default {
    components: { StudentForm, StudentsList },
    methods: {
        refresh() { this.$refs.sList.getStudents(); this.$refs.sForm.getCourses(); },
        editS(student) {
            this.$refs.sForm.form = { ...student };
            this.$refs.sForm.editing = true;
        }
    }
}
</script>