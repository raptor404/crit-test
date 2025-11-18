
import { createApp } from 'vue';
// import the root component App from a single-file component.
import App from './base.vue';

import 'bootstrap/dist/css/bootstrap.css';

const app = createApp(App);

app.mount('#app');
