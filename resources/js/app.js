import { createApp } from 'vue'
import { createPinia } from 'pinia'
import 'vuetify/styles'
import { createVuetify } from 'vuetify'
import * as components from 'vuetify/components'
import * as directives from 'vuetify/directives'
import PrimeVue from 'primevue/config';
import Aura from '@primeuix/themes/aura';
import ToastService from 'primevue/toastservice';
import ConfirmationService from 'primevue/confirmationservice';
import 'primeicons/primeicons.css'
import App from './App.vue'
import routes from './routes'

// Buat instance Pinia
const pinia = createPinia()
const vuetify = createVuetify({
    components,
    directives,
})
// Buat aplikasi Vue
const app = createApp(App)

// Gunakan Pinia
app.use(pinia)
app.use(vuetify)
app.use(PrimeVue, {
    theme: {
        preset: Aura,
        options: {
            prefix: 'p',
            darkModeSelector: 'system',
            cssLayer: false
        }
    }
})
app.use(ToastService)
app.use(ConfirmationService)
app.use(routes)

// Mount aplikasi
app.mount('#app')