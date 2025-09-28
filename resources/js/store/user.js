import { defineStore } from "pinia";
import axiosApiInstance from "../utils";

export const useUsersStore = defineStore("user", {
    state: () => ({
        isLoading: false,
    }),
    actions: {
        async getUsers() {
            try {
                const response = await axiosApiInstance.get("/admin/users");
                const res = response.data.data;
                return res;
            } catch (error) {
                throw error;
            }
        },
        async getUser(username) {
            try {
                const response = await axiosApiInstance.get(
                    `/admin/users/detail-user/${username}`,
                );
                const res = response.data.data;
                return res;
            } catch (error) {
                throw error;
            }
        },
        async CreateUser(credentials) {
            this.isLoading = true;
            try {
                const response = await axiosApiInstance.post(
                    "/admin/users",
                    credentials,
                );
                this.isLoading = false;
                return response;
            } catch (error) {
                this.isLoading = false;
                throw error;
            }
        },
        async UpdateUser(username, credentials) {
            this.isLoading = true;
            try {
                const response = await axiosApiInstance.patch(
                    `/admin/users/detail-user/${username}`,
                    credentials,
                );
                this.isLoading = false;
                return response;
            } catch (error) {
                this.isLoading = false;
                throw error;
            }
        },
        async DeleteUser(username) {
            this.isLoading = true;
            try {
                const response = await axiosApiInstance.delete(
                    `/admin/users/detail-user/${username}`,
                );
                this.isLoading = false;
                return response;
            } catch (error) {
                this.isLoading = false;
                throw error;
            }
        },
    },
});
