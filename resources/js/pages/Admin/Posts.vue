<template>
    <h1>Posts</h1>
    <DataTable
        :value="posts"
        showGridlines
        :paginator="true"
        :rows="5"
        class="mt-5"
    >
        <div class="mb-5 d-flex justify-end">
            <Button
                label="Create Posts"
                severity="info"
                @click.prevent="openCreatePostModal"
            ></Button>
        </div>
        <Column field="no" header="No" :rowNumber="true"></Column>
        <Column field="title" header="Title"></Column>
        <Column field="description" header="Content"></Column>
        <Column field="status" header="Status"></Column>
        <Column header="Actions">
            <template #body="slotProps">
                <div>
                    <ButtonGroup>
                        <Button label="Edit" severity="success" @click.prevent="openEditPostModal(slotProps.data.postCode)"></Button>
                        <Button label="Process" severity="secondary" @click.prevent="openEditPostStatusModal(slotProps.data.postCode)"></Button>
                        <Button label="Delete" severity="danger" @click.prevent="handleDeletePost(slotProps.data.postCode)"></Button>
                    </ButtonGroup>
                </div>
            </template>
        </Column>
    </DataTable>
    
    <!-- Create Post Dialog  -->
    <v-dialog max-width="500" v-model="createPostModal" persistent>
        <v-card>
            <v-card-title>
                <span class="h5">Create Post</span>
            </v-card-title>
            <v-card-text>
                <v-form>
                    <v-text-field
                        label="Title"
                        v-model="formCreatePost.title"
                        name="title"
                        type="text"
                        placeholder="Isi judul postingan"
                        :rules="rules.title"
                    ></v-text-field>
                    <v-text-field
                        label="Description"
                        v-model="formCreatePost.description"
                        name="description"
                        type="text"
                        placeholder="Isi deskripsi postingan"
                        :rules="rules.description"
                    ></v-text-field>
                    <v-text-field
                        label="Tags"
                        v-model="formCreatePost.tags"
                        name="tags"
                        type="text"
                        placeholder="Isi tag postingan"
                        :rules="rules.tags"
                    ></v-text-field>
                </v-form>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn @click.prevent="closeCreatePostModal" color="gray"
                    >Close</v-btn
                >
                <v-btn
                    color="success"
                    :loading="postsStore.isLoading"
                    @click.prevent="handleCreatePost"
                    >Create</v-btn
                >
            </v-card-actions>
        </v-card>
    </v-dialog>

    <!-- Edit Post Dialog  -->
    <v-dialog max-width="500" v-model="editPostModal" persistent>
        <v-card>
            <v-card-title>
                <span class="h5">Edit Post</span>
            </v-card-title>
            <v-card-text>
                <v-form @submit.prevent="handleUpdatePost(postCode)">
                    <v-text-field
                        label="Title"
                        v-model="formEditPost.title"
                        name="editTitle"
                        type="text"
                        placeholder="Isi judul postingan"
                        :rules="rules.title"
                    ></v-text-field>
                    <v-text-field
                        label="Description"
                        v-model="formEditPost.description"
                        name="editDescription"
                        type="text"
                        placeholder="Isi deskripsi postingan"
                        :rules="rules.description"
                    ></v-text-field>
                    <v-text-field
                        label="Tags"
                        v-model="formEditPost.tags"
                        name="editTags"
                        type="text"
                        placeholder="Isi tag postingan"
                        :rules="rules.tags"
                    ></v-text-field>
                </v-form>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn @click.prevent="closeEditPostModal" color="gray" variant="tonal">Close</v-btn>
                <v-btn color="success" variant="tonal" :loading="postsStore.isLoading" @click.prevent="handleUpdatePost(postCode)">Update</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>

    <!-- Process Status Dialog -->
    <v-dialog max-width="500" v-model="editPostStatusModal" persistent>
        <v-card>
            <v-card-title>
                <span class="h5">Edit Post Status</span>
            </v-card-title>
            <v-card-text>
                <v-form @submit.prevent="handleUpdateStatusPost(postCode)">
                    <v-select label="Pilih Status" v-model="formEditStatusPost.status" :items="postStatusItems"></v-select>
                </v-form>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn @click.prevent="closeEditPostStatusModal" color="gray">Close</v-btn>
                <v-btn color="success" :loading="postsStore.isLoading" @click.prevent="handleUpdateStatusPost(postCode)">Update</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>
<script>
import { Button, ButtonGroup, DataTable } from "primevue";
import Column from "primevue/column";
import { usePostsStore } from "../../store/post";
export default {
    name: "Posts",
    components: {
        Button,
        ButtonGroup,
        DataTable,
        Column,
    },
    data() {
        return {
            postCode: "",
            postStatusItems: ['pending', 'posted'],
            postsStore: usePostsStore(),
            formCreatePost: {
                title: "",
                description: "",
                tags: "",
            },
            formEditPost: {
                title: "",
                description: "",
                tags: "",
            },
            formEditStatusPost: {
                status: ""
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
                ],
                tags: [
                    (value) => {
                        if (value) return true;
                        return "tags tidak boleh kosong";
                    },
                ],
            },
            posts: [],
            createPostModal: false,
            editPostModal: false,
            editPostStatusModal: false
        };
    },
    methods: {
        getPosts() {
            this.postsStore.GetPosts().then((res) => {
                this.posts = res.map((item, index) => {
                    return {
                        no: index + 1,
                        postCode: item.code,
                        title: item.title,
                        description: item.description,
                        status: item.status,
                    };
                });
            });
        },
        openCreatePostModal() {
            this.createPostModal = true;
        },
        closeCreatePostModal() {
            this.createPostModal = false;
            this.formCreatePost = {
                title: "",
                description: "",
                tags: "",
            };
        },
        handleCreatePost() {
            const data = {
                title: this.formCreatePost.title,
                description: this.formCreatePost.description,
                tags: this.formCreatePost.tags,
            };
            this.postsStore
                .CreatePost(data)
                .then((res) => {
                    this.$toast.add({
                        severity: "success",
                        summary: "Sukses!",
                        detail: res.data.message,
                        life: 3000,
                    });
                    this.createPostModal = false;
                    this.getPosts();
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
        openEditPostModal(postCode) {
            this.editPostModal = true;
            this.postsStore.GetPost(postCode).then((res) => {
                this.postCode = postCode;
                this.formEditPost = {
                    title: res.title,
                    description: res.description,
                    tags: res.tags,
                };
            });
        },
        closeEditPostModal() {
            this.editPostModal = false;
        },
        handleUpdatePost(postCode) {
            const data = {
                title: this.formEditPost.title,
                description: this.formEditPost.description,
                tags: this.formEditPost.tags,
            }
            this.postsStore.UpdatePost(postCode, data)
            .then((res) => {
                this.$toast.add({
                    severity: "success",
                    summary: "Sukses!",
                    detail: res.data.message,
                    life: 3000,
                });
                this.editPostModal = false;
                this.getPosts();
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
        openEditPostStatusModal(postCode) {
            this.editPostStatusModal = true;
            this.postsStore.GetPost(postCode).then((res) => {
                this.postCode = postCode;
                this.formEditStatusPost = {
                    status: res.status
                }
            });
        },
        closeEditPostStatusModal() {
            this.editPostStatusModal = false;
        },
        handleUpdateStatusPost(postCode) {
            const data = {
                status: this.formEditStatusPost.status
            }
            console.log(data)
            this.postsStore.UpdatePost(postCode, data)
            .then((res) => {
                this.$toast.add({
                    severity: "success",
                    summary: "Sukses!",
                    detail: "Status post anda sudah berhasil diubah!",
                    life: 3000,
                });
                this.editPostStatusModal = false;
                this.getPosts();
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
        handleDeletePost(postCode) {
            this.postsStore.DeletePost(postCode)
            .then((res) => {
                this.$toast.add({
                    severity: "success",
                    summary: "Sukses!",
                    detail: res.data.message,
                    life: 3000,
                });
                this.getPosts()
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
    },
    created() {
        this.getPosts();
    },
};
</script>
