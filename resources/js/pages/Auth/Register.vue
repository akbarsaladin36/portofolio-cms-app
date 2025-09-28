<template>
    <div>
        <h1 class="text-center mt-5">Register</h1>
        <v-sheet class="mx-auto" width="300">
            <v-form @submit.prevent="handleRegister" class="mt-8">
                <v-text-field
                    name="username"
                    type="text"
                    v-model="formRegister.username"
                    :rules="rules.username"
                    label="Username"
                ></v-text-field>
                <v-text-field
                    name="email"
                    type="email"
                    v-model="formRegister.email"
                    :rules="rules.email"
                    label="E-mail"
                ></v-text-field>
                <v-text-field
                    name="password"
                    type="password"
                    v-model="formRegister.password"
                    :rules="rules.password"
                    label="Password"
                ></v-text-field>
                <v-btn class="mt-2" color="success" type="submit" block :loading="authStore.isLoading">Register</v-btn>
            </v-form>
        </v-sheet>
    </div>
</template>
<script>
import { useAuthStore } from '../../store/auth'
export default {
    name: 'Register',
    data() {
        return {
            authStore: useAuthStore(),
            formRegister: {
                username: '',
                email: '',
                password: ''
            },
            rules: {
                username: [
                    value => {
                        if(value) return true
                        return "Username tidak boleh kosong"
                    }
                ],
                email: [
                    value => {
                        if(value) return true
                        return "Email tidak boleh kosong"
                    }
                ],
                password: [
                    value => {
                        if(value) return true
                        return "Password tidak boleh kosong"
                    }
                ],
            }
        }
    },
    methods: {
        handleRegister() {
            const data = {
                username: this.formRegister.username,
                email: this.formRegister.email,
                password: this.formRegister.password,
            }
            this.authStore.register(data)
        }
    }
}
</script>