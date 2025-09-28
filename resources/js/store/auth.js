import { defineStore } from "pinia"
import axiosApiInstance from "../utils"

export const useAuthStore = defineStore('auth', {
    state: () => ({
        isLoading: false,
        userRole: null,
    }),
    actions: {
        register(credentials) {
            this.isLoading = true
            axiosApiInstance.post('/auth/register', credentials)
            .then((response) => {
                this.isLoading = false
            })
            .catch((error) => {
                this.isLoading = false
                console.error(error)
            })
        },
        async login(credentials) {
            this.isLoading = true
            try {
                const response = await axiosApiInstance.post('/auth/login', credentials)
                this.isLoading = false
                const res = response.data.data
                return res
            } catch(error) {
                this.isLoading = false
                throw error
            }
        }
    }
})