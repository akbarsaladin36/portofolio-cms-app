<template>
    <div>
        <v-navigation-drawer>
            <v-list nav v-if="userData.role == 'user'">
                <v-list-item>Home</v-list-item>
                <v-list-item>Posts</v-list-item>
                <v-list-item>Comments</v-list-item>
                <v-list-item>Messages</v-list-item>
                <v-list-item @click.prevent="handleLogout">Logout</v-list-item>
            </v-list>
            <v-list nav v-else-if="userData.role == 'admin'">
                <v-list-item to="/admin/dashboard" color="primary">Dashboard</v-list-item>
                <v-list-item to="/admin/users" color="primary">Users</v-list-item>
                <v-list-item to="/admin/posts" color="primary">Posts</v-list-item>
                <v-list-item to="/admin/comments" color="primary">Comments</v-list-item>
                <!-- <v-list-item color="primary">Messages</v-list-item> -->
                <v-list-item @click.prevent="handleLogout">Logout</v-list-item>
            </v-list>
        </v-navigation-drawer>
    </div>
</template>
<script>
import { Drawer } from "primevue";
import { getUserData, removeToken, removeUserData } from "../utils/auth";
export default {
    name: "Sidebar",
    components: {
        Drawer
    },
    data() {
        return {
            userData: getUserData() || {},
            showSidebar: false,
        };
    },
    methods: {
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
