<template>
    <div>
        <h1>Users</h1>
        <DataTable
            :value="users"
            showGridlines
            :paginator="true"
            :rows="5"
            class="mt-5"
        >
            <div class="mb-5 d-flex justify-end">
                <Button
                    label="Create User"
                    severity="info"
                    @click.prevent="openCreateUserModal"
                ></Button>
            </div>
            <Column field="no" header="No" :rowNumber="true"></Column>
            <Column field="nama" header="Nama"></Column>
            <Column field="email" header="Email"></Column>
            <Column field="role" header="Role"></Column>
            <Column header="Actions">
                <template #body="slotProps">
                    <div>
                        <ButtonGroup>
                            <Button
                                label="Edit"
                                severity="success"
                                @click.prevent="
                                    openEditUserModal(slotProps.data.nama)
                                "
                            ></Button>
                            <Button
                                label="Delete"
                                severity="danger"
                                :loading="usersStore.isLoading"
                                @click.prevent="deleteUser(slotProps.data.nama)"
                            ></Button>
                        </ButtonGroup>
                    </div>
                </template>
            </Column>
        </DataTable>

        <!-- Dialog Create User -->
        <v-dialog max-width="500" v-model="createUserModal" persistent>
            <v-card>
                <v-card-title>
                    <span class="h5">Create User</span>
                </v-card-title>
                <v-card-text>
                    <v-form @submit.prevent="handleCreateUser">
                        <v-text-field
                            label="Username"
                            v-model="formCreateUser.username"
                            name="username"
                            type="text"
                            placeholder="Isi nama username"
                            :rules="rules.username"
                        ></v-text-field>
                        <v-text-field
                            label="Email"
                            v-model="formCreateUser.email"
                            name="email"
                            type="email"
                            placeholder="Isi emai"
                            :rules="rules.email"
                        ></v-text-field>
                        <v-text-field
                            label="Password"
                            v-model="formCreateUser.password"
                            name="password"
                            type="password"
                            placeholder="Isi password"
                            :rules="rules.password"
                        ></v-text-field>
                        <v-text-field
                            label="Confirm Password"
                            v-model="formCreateUser.confirmPassword"
                            name="confirmPassword"
                            type="password"
                            placeholder="Isi konfirmasi password"
                            :rules="rules.confirmPassword"
                        ></v-text-field>
                    </v-form>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn
                        @click.prevent="closeCreateUserModal"
                        severity="secondary"
                        >Close</v-btn
                    >
                    <v-btn
                        color="success"
                        :loading="usersStore.isLoading"
                        @click.prevent="handleCreateUser"
                        >Create</v-btn
                    >
                </v-card-actions>
            </v-card>
        </v-dialog>

        <!-- Dialog Edit User -->
        <v-dialog max-width="500" v-model="editUserModal" persistent>
            <v-card>
                <v-card-title>
                    <span class="h5">Edit User</span>
                </v-card-title>
                <v-card-text>
                    <v-form @submit.prevent="handleUpdateUser">
                        <v-text-field
                            label="First Name"
                            v-model="formEditUser.first_name"
                            name="first_name"
                            type="text"
                            placeholder="Isi nama awal"
                            :rules="rules.first_name"
                        ></v-text-field>
                        <v-text-field
                            label="Last Name"
                            v-model="formEditUser.last_name"
                            name="last_name"
                            type="text"
                            placeholder="Isi nama akhir"
                            :rules="rules.last_name"
                        ></v-text-field>
                        <v-text-field
                            label="Address"
                            v-model="formEditUser.address"
                            name="address"
                            type="text"
                            placeholder="Isi alamat"
                            :rules="rules.address"
                        ></v-text-field>
                        <v-text-field
                            label="Phone Number"
                            v-model="formEditUser.phone_number"
                            name="phone_number"
                            type="text"
                            placeholder="Isi no hp"
                            :rules="rules.phone_number"
                        ></v-text-field>
                    </v-form>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn
                        @click.prevent="closeEditUserModal"
                        severity="secondary"
                        >Close</v-btn
                    >
                    <v-btn
                        color="success"
                        :loading="usersStore.isLoading"
                        @click.prevent="handleUpdateUser(username)"
                        >Update</v-btn
                    >
                </v-card-actions>
            </v-card>
        </v-dialog>
    </div>
</template>
<script>
import { Button, ButtonGroup, DataTable } from "primevue";
import Column from "primevue/column";
import { useUsersStore } from "../../store/user";
export default {
    name: "Users",
    components: {
        DataTable,
        Column,
        ButtonGroup,
        Button,
    },
    data() {
        return {
            usersStore: useUsersStore(),
            users: [],
            username: "",
            formCreateUser: {
                username: "",
                email: "",
                password: "",
                confirmPassword: "",
            },
            formEditUser: {
                first_name: "",
                last_name: "",
                address: "",
                phone_number: "",
            },
            rules: {
                username: [
                    (value) => {
                        if (value) return true;
                        return "Username tidak boleh kosong";
                    },
                ],
                email: [
                    (value) => {
                        if (value) return true;
                        return "Email tidak boleh kosong";
                    },
                ],
                password: [
                    (value) => {
                        if (value) return true;
                        return "Password tidak boleh kosong";
                    },
                ],
                confirmPassword: [
                    (value) => {
                        if (value) return true;
                        return "Konfirmasi password tidak boleh kosong";
                    },
                ],
                first_name: [
                    (value) => {
                        if (value) return true;
                        return "First name tidak boleh kosong";
                    },
                ],
                last_name: [
                    (value) => {
                        if (value) return true;
                        return "Last name tidak boleh kosong";
                    },
                ],
                address: [
                    (value) => {
                        if (value) return true;
                        return "Address tidak boleh kosong";
                    },
                ],
                phone_number: [
                    (value) => {
                        if (value) return true;
                        return "No HP tidak boleh kosong";
                    },
                ],
            },
            createUserModal: false,
            editUserModal: false,
            usersPage: 1,
            usersPerPage: 5,
        };
    },
    methods: {
        getUsers() {
            this.usersStore
                .getUsers()
                .then((res) => {
                    this.users = res.map((item, index) => {
                        return {
                            no: index + 1,
                            nama: item.username,
                            email: item.email,
                            role: item.role,
                            status: item.status,
                        };
                    });
                })
                .catch((error) => {
                    console.error(error);
                });
        },
        openCreateUserModal() {
            this.createUserModal = true;
        },
        closeCreateUserModal() {
            this.createUserModal = false;
            this.formCreateUser = {
                username: "",
                email: "",
                password: "",
                confirmPassword: "",
            };
        },
        handleCreateUser() {
            const data = {
                username: this.formCreateUser.username,
                email: this.formCreateUser.email,
                password: this.formCreateUser.password,
            };
            this.usersStore
                .CreateUser(data)
                .then((res) => {
                    this.$toast.add({
                        severity: "success",
                        summary: "Sukses!",
                        detail: "User baru sudah berhasil ditambahkan!",
                        life: 3000,
                    });
                    this.createUserModal = false;
                    this.getUsers();
                })
                .catch((error) => {
                    this.$toast.add({
                        severity: "danger",
                        summary: "Gagal!",
                        detail: error,
                        life: 3000,
                    });
                });
        },
        openEditUserModal(username) {
            this.editUserModal = true;
            this.usersStore
                .getUser(username)
                .then((res) => {
                    this.username = username;
                    this.formEditUser = {
                        first_name: res.first_name,
                        last_name: res.last_name,
                        address: res.address,
                        phone_number: res.phone_number,
                    };
                })
                .catch((error) => {
                    this.$toast.add({
                        severity: "error",
                        summary: "Gagal!",
                        detail: error,
                        life: 3000,
                    });
                });
        },
        closeEditUserModal() {
            this.editUserModal = false;
        },
        handleUpdateUser(username) {
            const data = {
                first_name: this.formEditUser.first_name,
                last_name: this.formEditUser.last_name,
                address: this.formEditUser.address,
                phone_number: this.formEditUser.phone_number,
            };
            this.usersStore
                .UpdateUser(username, data)
                .then((res) => {
                    this.$toast.add({
                        severity: "success",
                        summary: "Sukses!",
                        detail: "Data user tersebut sudah berhasil dihapus!",
                        life: 3000,
                    });
                    this.editUserModal = false;
                    this.getUsers();
                })
                .catch((error) => {
                    this.$toast.add({
                        severity: "error",
                        summary: "Gagal!",
                        detail: error,
                        life: 3000,
                    });
                });
        },
        deleteUser(username) {
            this.usersStore
                .DeleteUser(username)
                .then((res) => {
                    this.$toast.add({
                        severity: "success",
                        summary: "Sukses!",
                        detail: "Data user tersebut sudah berhasil dihapus!",
                        life: 3000,
                    });
                    this.getUsers();
                })
                .catch((error) => {
                    // this.$toast.add({ severity: 'warning', summary: 'Gagal!', detail: error, life: 3000 });
                    this.$toast.add({
                        severity: "error",
                        summary: "Gagal!",
                        detail: error,
                        life: 3000,
                    });
                });
        },
    },
    created() {
        this.getUsers();
    },
    computed: {
        pageCount() {
            // console.log('Jumlah total data :', this.users)
            return Math.ceil(this.users.length / this.usersPerPage);
        },
    },
};
</script>
