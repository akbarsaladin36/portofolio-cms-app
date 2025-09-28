import { defineStore } from "pinia";
import axiosApiInstance from "../utils";

export const useCommentsStore = defineStore("comments", {
    state: () => ({
        isLoading: false
    }),
    actions: {
        async GetComments() {
            try {
                const response = await axiosApiInstance.get("/admin/comments")
                const res = response.data.data
                return res
            } catch (error) {
                throw error
            }
        },
        async GetComment(commentCode) {
            try {
                const response = await axiosApiInstance.get(`/admin/comments/detail-comment/${commentCode}`)
                const res = response.data.data
                return res
            } catch (error) {
                throw error
            }
        },
        async CreateComment(credentials) {
            this.isLoading = true
            try {
                const response = await axiosApiInstance.post('/admin/comments', credentials)
                this.isLoading = false
                return response
            } catch (error) {
                this.isLoading = false
                throw error
            }
        },
        async UpdateComment(commentCode, credentials) {
            this.isLoading = true
            try {
                const response = await axiosApiInstance.patch(`/admin/comments/detail-comment/${commentCode}`, credentials)
                this.isLoading = false
                return response
            } catch (error) {
                this.isLoading = false
                throw error
            }
        },
        async DeleteComment(commentCode) {
            try {
                const response = await axiosApiInstance.delete(`/admin/comments/detail-comment/${commentCode}`)
                return response
            } catch(error) {
                throw error
            }
        }
    }
});