<template>
    <div>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
            <div class="container">
                <a class="navbar-brand" href="#">🎓 Mi Escuela</a>
                <div class="navbar-nav">
                    <router-link to="/cursos" class="nav-link">Cursos</router-link>
                    <router-link to="/estudiantes" class="nav-link">Estudiantes</router-link>
                </div>
            </div>
        </nav>
        <div class="container">
            <router-view></router-view>
        </div>
    </div>
</template>

<style>
/* Pone el enlace activo en blanco brillante */
.router-link-active { color: white !important; font-weight: bold; }
</style>