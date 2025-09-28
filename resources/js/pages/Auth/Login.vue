<template>
    <div>
        <h1 class="text-center mt-5">Login</h1>
        <v-sheet class="mx-auto" width="300">
            <v-form @submit.prevent="handleLogin" class="mt-8">
                <v-text-field
                    name="username"
                    type="text"
                    v-model="formLogin.username"
                    :rules="rules.username"
                    label="Username"
                ></v-text-field>
                <v-text-field
                    name="password"
                    type="password"
                    v-model="formLogin.password"
                    :rules="rules.password"
                    label="Password"
                ></v-text-field>
                <v-btn
                    class="mt-2"
                    color="primary"
                    type="submit"
                    block
                    :loading="authStore.isLoading"
                    >Login</v-btn
                >
            </v-form>
        </v-sheet>
    </div>
</template>
<script>
import Sidebar from "../../components/Sidebar.vue";
import { useAuthStore } from "../../store/auth";
import { setToken, setUserData } from "../../utils/auth";
export default {
    name: "Login",
    components: {
        Sidebar,
    },
    data() {
        return {
            authStore: useAuthStore(),
            formLogin: {
                username: "",
                password: "",
            },
            rules: {
                username: [
                    (value) => {
                        if (value) return true;
                        return "Username tidak boleh kosong";
                    },
                ],
                password: [
                    (value) => {
                        if (value) return true;
                        return "Password tidak boleh kosong";
                    },
                ],
            },
        };
    },
    methods: {
        handleLogin() {
            const data = {
                username: this.formLogin.username,
                password: this.formLogin.password,
            };
            this.authStore
                .login(data)
                .then((res) => {
                    // console.log(res)
                    const userData = {
                        uuid: res.uuid,
                        email: res.email,
                        username: res.username,
                        role: res.role,
                    };
                    setToken(res.token);
                    setUserData(userData);
                    if (userData.role == "admin") {
                        this.$router.push({ path: "/admin/dashboard" });
                    } else {
                        this.$router.push({ path: "/user/home" });
                    }
                })
                .catch((error) => {
                    console.error(error);
                });
        },
    },
};
</script>
