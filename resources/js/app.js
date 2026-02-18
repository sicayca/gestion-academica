import './bootstrap';
import { createApp } from 'vue';
import App from './App.vue';
import router from './router'; // <-- Importante

createApp(App)
    .use(router) // <-- Importante
    .mount('#app');