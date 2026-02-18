<template>
    <div>
        <h2 class="mb-3">Gestión de Cursos</h2>
        <CourseForm ref="cForm" @course-added="refresh" />
        <hr>
        <CoursesList ref="cList" @edit-course="editC" @course-deleted="refresh" />
    </div>
</template>

<script>
import CourseForm from '../components/CourseForm.vue';
import CoursesList from '../components/CoursesList.vue';

export default {
    components: { CourseForm, CoursesList },
    methods: {
        refresh() { this.$refs.cList.getCourses(); },
        editC(course) {
            this.$refs.cForm.form = { ...course };
            this.$refs.cForm.editing = true;
        }
    }
}
</script>