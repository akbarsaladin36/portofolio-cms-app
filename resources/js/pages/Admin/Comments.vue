<template>
    <h1>Comments</h1>
    <DataTable
        :value="comments"
        showGridlines
        :paginator="true"
        :rows="5"
        class="mt-5"
    >
        <div class="mb-5 d-flex justify-end">
            <Button
                label="Create Comments"
                severity="info"
                @click.prevent="openCreateCommentModal"
            ></Button>
        </div>
        <Column field="no" header="No" :rowNumber="true"></Column>
        <Column field="post_code" header="Post Title" :rowNumber="true"></Column>
        <Column field="title" header="Title"></Column>
        <Column field="description" header="Content"></Column>
        <Column field="status" header="Status"></Column>
        <Column header="Actions">
            <template #body="slotProps">
                <div>
                    <v-btn color="success" class="mx-1" @click.prevent="openEditCommentModal(slotProps.data.code)">Edit</v-btn>
                    <v-btn color="black" class="mx-1" @click.prevent="openEditCommentStatusModal(slotProps.data.code)">Process</v-btn>
                    <v-btn color="red" class="mx-1" @click.prevent="handleDeleteComment(slotProps.data.code)">Delete</v-btn>
                </div>
            </template>
        </Column>
    </DataTable>

    <!-- CREATE COMMENT MODAL DIALOG -->
    <Dialog v-model:visible="createCommentModal" modal header="Create Comments" :style="{ width: '25rem' }">
        <v-form @submit.prevent="handleCreateComment">
            <v-select v-model="createCommentForm.postCode" :items="listSelectComments" item-title="title" item-value="code" label="Pilih Postingan" variant="outlined" class="mt-3"></v-select>
            <v-text-field variant="outlined" label="Title" v-model="createCommentForm.title" name="title" type="text" placeholder="Isi judul postingan" :rules="rules.title" class="mt-3"></v-text-field>
            <v-textarea variant="outlined" label="Description" v-model="createCommentForm.description" name="description" type="text" placeholder="Isi deskripsi postingan" :rules="rules.description" class="mt-3"></v-textarea>
            <div class="d-flex justify-end mt-3">
                <Button type="button" class="mx-2" label="Cancel" severity="secondary" @click.prevent="closeCreateCommentModal"></Button>
                <Button type="submit" label="Create" severity="success" :loading="commentsStore.isLoading"></Button>
            </div>
        </v-form>
    </Dialog>

    <!-- EDIT COMMENT MODAL DIALOG -->
    <Dialog v-model:visible="editCommentModal" modal header="Edit Comment" :style="{ width: '25rem' }">
        <v-form @submit.prevent="handleUpdateComment(commentCode)">
            <v-text-field variant="outlined" label="Title" v-model="editCommentForm.title" name="title" type="text" placeholder="Isi judul postingan" :rules="rules.title" class="mt-3"></v-text-field>
            <v-textarea variant="outlined" label="Description" v-model="editCommentForm.description" name="description" type="text" placeholder="Isi deskripsi postingan" :rules="rules.description" class="mt-3"></v-textarea>
            <div class="d-flex justify-end mt-3">
                <Button type="button" class="mx-2" label="Cancel" severity="secondary" @click.prevent="closeEditCommentModal"></Button>
                <Button type="submit" label="Update" severity="success" :loading="commentsStore.isLoading"></Button>
            </div>
        </v-form>
    </Dialog>

    <!-- EDIT COMMENT STATUS MODAL DIALOG -->
    <Dialog v-model:visible="editCommentStatusModal" modal header="Edit Comment Status" :style="{ width: '25rem' }">
        <v-form @submit.prevent="handleUpdateCommentStatus(commentCode)">
            <v-select v-model="editCommentStatusForm.status" :items="listSelectCommentsStatus"  label="Pilih Status" variant="outlined" class="mt-3"></v-select>
            <div class="d-flex justify-end mt-3">
                <Button type="button" class="mx-2" label="Cancel" severity="secondary" @click.prevent="closeEditCommentStatusModal"></Button>
                <Button type="submit" label="Update" severity="success" :loading="commentsStore.isLoading"></Button>
            </div>
        </v-form>
    </Dialog>

</template>
<script>
import { Button, ButtonGroup, DataTable } from "primevue";
import Column from "primevue/column";
import Dialog from 'primevue/dialog';
import { useCommentsStore } from "../../store/comment";
import { usePostsStore } from "../../store/post";
export default {
    name: 'Comments',
    components: {
        Button,
        ButtonGroup,
        DataTable,
        Column,
        Dialog
    },
    data() {
        return {
            comments: [],
            listSelectComments: [],
            listSelectCommentsStatus: ['active','non-active'],
            commentCode: '',
            commentsStore: useCommentsStore(),
            postsStore: usePostsStore(),
            createCommentForm: {
                postCode: '',
                title: '',
                description: ''
            },
            editCommentForm: {
                title: '',
                description: ''
            },
            editCommentStatusForm: {
                status: ''
            },
            rules: {
                title: [
                    (value) => {
                        if (value) return true;
                        return "Title tidak boleh kosong";
                    },
                ],
                description: [
                    (value) => {
                        if (value) return true;
                        return "Description tidak boleh kosong";
                    },
                ]
            },
            createCommentModal: false,
            editCommentModal: false,
            editCommentStatusModal: false
        }
    },
    methods: {
        getComments() {
            this.commentsStore.GetComments()
            .then((res) => {
                this.comments = res.map((item,index) => {
                    return {
                        no: index + 1,
                        ...item
                    }
                })
            })
        },
        openCreateCommentModal() {
            this.createCommentModal = true
            this.postsStore.GetPosts()
            .then((res) => {
                this.listSelectComments = res.map((item,index) => {
                    return {
                        title: item.title,
                        code: item.code
                    }
                })
            })
        },
        closeCreateCommentModal() {
            this.createCommentForm = {
                postCode: '',
                title: '',
                description: ''
            }
            this.createCommentModal = false
        },
        handleCreateComment() {
            const data = {
                postCode: this.createCommentForm.postCode,
                title: this.createCommentForm.title,
                description: this.createCommentForm.description
            }
            this.commentsStore.CreateComment(data)
            .then((res) => {
                this.$toast.add({
                    severity: "success",
                    summary: "Sukses!",
                    detail: res.data.message,
                    life: 3000,
                });
                this.createCommentModal = false;
                this.getComments()
            })
            .catch((error) => {
                this.$toast.add({
                    severity: "danger",
                    summary: "Gagal!",
                    detail: error,
                    life: 3000,
                });
            })
        },
        openEditCommentModal(commentCode) {
            this.editCommentModal = true
            this.commentsStore.GetComment(commentCode)
            .then((res) => {
                this.commentCode = commentCode
                this.editCommentForm = {
                    title: res.title,
                    description: res.description
                }
            })
            .catch((error) => {
                this.$toast.add({
                    severity: "danger",
                    summary: "Gagal!",
                    detail: error,
                    life: 3000,
                });
            })
        },
        closeEditCommentModal() {
            this.editCommentModal = false
        },
        handleUpdateComment(commentCode) {
            const data = {
                title: this.editCommentForm.title,
                description: this.editCommentForm.description
            }
            this.commentsStore.UpdateComment(commentCode, data)
            .then((res) => {
                this.$toast.add({
                    severity: "success",
                    summary: "Sukses!",
                    detail: res.data.message,
                    life: 3000,
                });
                this.editCommentModal = false;
                this.getComments()
            })
            .catch((error) => {
                this.$toast.add({
                    severity: "danger",
                    summary: "Gagal!",
                    detail: error,
                    life: 3000,
                });
            })
        },
        openEditCommentStatusModal(commentCode) {
            this.editCommentStatusModal = true
            this.commentsStore.GetComment(commentCode)
            .then((res) => {
                this.commentCode = commentCode
                this.editCommentStatusForm = {
                    status: res.status
                }
            })
            .catch((error) => {
                this.$toast.add({
                    severity: "danger",
                    summary: "Gagal!",
                    detail: error,
                    life: 3000,
                });
            })
        },
        closeEditCommentStatusModal() {
            this.editCommentStatusModal = false
        },
        handleUpdateCommentStatus(commentCode) {
            const data = {
                status: this.editCommentStatusForm.status
            }
            this.commentsStore.UpdateComment(commentCode, data)
            .then((res) => {
                this.$toast.add({
                    severity: "success",
                    summary: "Sukses!",
                    detail: res.data.message,
                    life: 3000,
                });
                this.editCommentStatusModal = false;
                this.getComments()
            })
            .catch((error) => {
                this.$toast.add({
                    severity: "danger",
                    summary: "Gagal!",
                    detail: error,
                    life: 3000,
                });
            })
        },
        handleDeleteComment(commentCode) {
            this.$confirm.require({
                message: 'Apakah kamu ingin menghapus data ini ?',
                header: 'Peringatan!',
                icon: 'pi pi-info-circle',
                rejectProps: {
                    label: 'Cancel',
                    severity: 'secondary',
                    outlined: true
                },
                acceptProps: {
                    label: 'Delete',
                    severity: 'danger'
                },
                accept: () => {
                    this.commentsStore.DeleteComment(commentCode)
                    .then((res) => {
                        this.$toast.add({
                            severity: "success",
                            summary: "Sukses!",
                            detail: res.data.message,
                            life: 3000,
                        });
                        this.getComments()
                    })
                    .catch((error) => {
                        this.$toast.add({
                            severity: "danger",
                            summary: "Gagal!",
                            detail: error,
                            life: 3000,
                        });
                    })
                }
            });
        }
    },
    created() {
        this.getComments()
    }
}
</script>