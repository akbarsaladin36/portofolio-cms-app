<template>
    <div id="app">
        <v-app>
            <v-layout class="border">
                <Navbar/>
                <Toast/>
                <ConfirmDialog/>
                <v-main>
                    <v-container>
                        <router-view></router-view>
                    </v-container>
                </v-main>
            </v-layout>
        </v-app>
    </div>
</template>

<script>
import { Toast } from 'primevue';
import ConfirmDialog from 'primevue/confirmdialog';
import Navbar from './components/Navbar.vue';
export default {
    name: 'App',
    components: {
        Navbar,
        Toast,
        ConfirmDialog
    },
    data() {
        return {
            isAuthenticated: false
        }
    }
}
</script>