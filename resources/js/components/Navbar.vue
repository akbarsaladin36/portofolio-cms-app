<template>
    <div>
        <v-app-bar v-if="userData.role == 'user'">
            <v-app-bar-nav-icon></v-app-bar-nav-icon>
            <v-container class="d-flex justify-end">
                <v-toolbar-title class="mt-1">CMS-APP</v-toolbar-title>
                <v-btn variant="text" to="#">Profile</v-btn>
                <v-btn variant="text" @click.prevent="handleLogout"
                    >Logout</v-btn
                >
            </v-container>
        </v-app-bar>
        <v-app-bar v-else-if="userData.role == 'admin'">
            <v-app-bar-nav-icon></v-app-bar-nav-icon>
            <v-container class="d-flex justify-end">
                <v-toolbar-title class="mt-1 cursor-pointer" @click.prevent="toDashboardPage">CMS-APP</v-toolbar-title>
                <v-btn variant="text" to="/admin/profile">Profile</v-btn>
                <v-btn variant="text" @click.prevent="handleLogout"
                    >Logout</v-btn
                >
            </v-container>
        </v-app-bar>
        <v-app-bar v-else>
            <v-app-bar-nav-icon></v-app-bar-nav-icon>
            <v-container class="d-flex justify-end">
                <v-toolbar-title class="mt-1 cursor-pointer" @click.prevent="toIndexPage">CMS-APP</v-toolbar-title>
                <v-btn variant="text" to="/auth/login">Login</v-btn>
                <v-btn variant="text" to="/auth/register">Register</v-btn>
            </v-container>
        </v-app-bar>
    </div>
</template>
<script>
import { getUserData, removeToken, removeUserData } from "../utils/auth";

export default {
    name: "Navbar",
    data() {
        return {
            userData: getUserData() || {},
        };
    },
    methods: {
        toIndexPage() {
            this.$router.push("/");
        },
        toDashboardPage() {
            this.$router.push("/admin/dashboard");
        },
        handleLogout() {
            removeToken();
            removeUserData();
            this.userData = {};
            this.$router.push("/auth/login");
        },
    },
    watch: {
        $route() {
            this.userData = getUserData() || {};
        },
    },
};
</script>
