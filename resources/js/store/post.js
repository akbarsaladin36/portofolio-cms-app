import { defineStore } from "pinia";
import axiosApiInstance from "../utils";

export const usePostsStore = defineStore("posts", {
    state: () => ({
        isLoading: false,
    }),
    actions: {
        async GetPosts() {
            try {
                const response = await axiosApiInstance.get("/admin/posts");
                const res = response.data.data;
                return res;
            } catch (error) {
                throw error;
            }
        },
        async GetPost(postCode) {
            try {
                const response = await axiosApiInstance.get(
                    `/admin/posts/detail-post/${postCode}`,
                );
                const res = response.data.data;
                return res;
            } catch (error) {
                throw error;
            }
        },
        async CreatePost(credentials) {
            this.isLoading = true;
            try {
                const response = await axiosApiInstance.post(
                    "/admin/posts",
                    credentials,
                );
                this.isLoading = false;
                return response;
            } catch (error) {
                this.isLoading = false;
                throw error;
            }
        },
        async UpdatePost(postCode, credentials) {
            this.isLoading = true;
            try {
                const response = await axiosApiInstance.patch(
                    `/admin/posts/detail-post/${postCode}`,
                    credentials,
                );
                this.isLoading = false;
                return response;
            } catch (error) {
                this.isLoading = false;
                throw error;
            }
        },
        async DeletePost(postCode) {
            try {
                const response = await axiosApiInstance.delete(
                    `/admin/posts/detail-post/${postCode}`,
                );
                return response;
            } catch (error) {
                throw error;
            }
        },
    },
});
