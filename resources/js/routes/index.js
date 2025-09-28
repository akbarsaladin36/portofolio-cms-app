import { createRouter, createWebHistory } from "vue-router";
import Index from "../pages/Index.vue";
import About from "../pages/About.vue";
import Login from "../pages/Auth/Login.vue";
import Register from "../pages/Auth/Register.vue";

import MainAdmin from "../pages/Admin/MainAdmin.vue";
import Dashboard from "../pages/Admin/Dashboard.vue";
import AdminProfile from "../pages/Admin/Profile.vue";
import AdminUsers from "../pages/Admin/Users.vue";
import AdminPosts from "../pages/Admin/Posts.vue";
import AdminComments from "../pages/Admin/Comments.vue";

import {
    getToken,
    getUserData,
    removeToken,
    removeUserData,
} from "../utils/auth";


const routes = [
    {
        path: "/",
        component: Index,
    },
    {
        path: "/about",
        component: About,
    },
    {
        path: "/auth",
        children: [
            {
                path: "register",
                name: "Register",
                component: Register,
            },
            {
                path: "login",
                name: "Login",
                component: Login,
            },
        ],
    },
    {
        path: "/admin",
        component: MainAdmin,
        meta: { requireAuth: true, roles: "admin" },
        children: [
            {
                path: "dashboard",
                name: "Dashboard",
                component: Dashboard,
                meta: { requireAuth: true, roles: "admin" },
            },
            {
                path: "profile",
                name: "Profile",
                component: AdminProfile,
                meta: { requireAuth: true, roles: "admin" },
            },
            {
                path: "users",
                name: "Users",
                component: AdminUsers,
                meta: { requireAuth: true, roles: "admin" },
            },
            {
                path: "posts",
                name: "Posts",
                component: AdminPosts,
                meta: { requireAuth: true, roles: "admin" },
            },
            {
                path: "comments",
                name: "Comments",
                component: AdminComments,
                meta: { requireAuth: true, roles: "admin" },
            }
        ],
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach(async (to, from) => {
    const token = getToken();
    const userData = getUserData();

    if (to.meta.requireAuth && !token) {
        return { name: "Login" };
    }

    if (to.meta.requireAuth && userData?.role != to.meta.roles) {
        removeToken();
        removeUserData();
        return { name: "Login" };
    }

    return true;
});

export default router;
