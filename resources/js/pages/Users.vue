<script setup>
import { ref, onMounted, nextTick } from "vue";
import axios from "axios";
import { IconPlus, IconPencil, IconTrash } from "@tabler/icons-vue";
import ModalAddUser from "@/components/ModalAddUser.vue";
import ModalEditUser from "@/components/ModalEditUser.vue";

const userList = ref([]);
const loading = ref(false);

const showAddModal = ref(false);
const modalAddUser = ref(null);
const showEditModal = ref(false);
const modalEditUser = ref(null);

const fetchUsers = () => {
    loading.value = true;
    axios
        .get("/api/users")
        .then((response) => {
            userList.value = response.data;
        })
        .catch((error) => {
            console.error("Error fetching users:", error);
        })
        .finally(() => {
            loading.value = false;
        });
};

const openAddModal = async () => {
    showAddModal.value = true;
    // Tunggu sampai Vue selesai merender ModalAddUser ke DOM
    await nextTick();
    // Baru panggil fungsi open() yang di-expose oleh modal
    modalAddUser.value?.open();
};

const openEditModal = async (data) => {
    showEditModal.value = true;
    await nextTick();
    modalEditUser.value?.open(data);
};

onMounted(() => {
    fetchUsers();
});

const confirmDelete = (id) => {
    iziToast.question({
        color: "red",
        title: "Hapus User",
        message: "Apakah Anda yakin?",
        position: "center",
        buttons: [
            [
                "<button><b>HAPUS</b></button>",
                async (instance, toast) => {
                    try {
                        await axios.delete(`/api/users/${id}`);
                        iziToast.success({
                            title: "Berhasil",
                            message: "User dihapus",
                            position: "topRight",
                        });
                        fetchUsers();
                    } catch (error) {
                        iziToast.error({
                            title: "Gagal",
                            message:
                                error.response?.data?.message ||
                                "Gagal menghapus",
                            position: "topRight",
                        });
                    }
                    instance.hide(
                        { transitionOut: "fadeOut" },
                        toast,
                        "button",
                    );
                },
                true,
            ],
            [
                "<button>BATAL</button>",
                (instance, toast) => {
                    instance.hide(
                        { transitionOut: "fadeOut" },
                        toast,
                        "button",
                    );
                },
            ],
        ],
    });
};
</script>
<template>
    <div class="users-page">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark m-0">Manajemen Users</h4>
                <p class="text-muted small">
                    Kelola hak akses dan akun administrator sistem
                </p>
            </div>
            <button @click="openAddModal()" class="btn-add-modern">
                <IconPlus size="20" stroke="2.5" />
                <span>Tambah User</span>
            </button>
        </div>

        <div class="table-card shadow-sm">
            <div class="modern-table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>User Info</th>
                            <th>Role</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="user in userList" :key="user.id">
                            <td>
                                <div class="fw-bold text-dark">
                                    {{ user.username }}
                                </div>
                                <div class="text-muted small">
                                    {{ user.email }}
                                </div>
                            </td>
                            <td>
                                <span class="role-badge" :class="user.role">
                                    {{ user.role }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div
                                    class="d-flex justify-content-center gap-2"
                                >
                                    <button
                                        @click="openEditModal(user)"
                                        class="btn-icon-action edit"
                                    >
                                        <IconPencil size="18" />
                                    </button>
                                    <button
                                        @click="confirmDelete(user.id)"
                                        class="btn-icon-action delete"
                                    >
                                        <IconTrash size="18" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <ModalAddUser
            ref="modalAddUser"
            v-if="showAddModal"
            @close="showAddModal = false"
            @refresh="fetchUsers"
        />
        <ModalEditUser
            ref="modalEditUser"
            v-if="showEditModal"
            @close="showEditModal = false"
            @refresh="fetchUsers"
        />
    </div>
</template>

<style scoped>
.role-badge {
    padding: 4px 12px;
    border-radius: 8px;
    font-size: 0.7rem;
    font-weight: 800;
    text-transform: uppercase;
}
.role-badge.superadmin {
    background: #fee2e2;
    color: #991b1b;
}
.role-badge.admin {
    background: #e0f2fe;
    color: #0369a1;
}

.btn-icon-action {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}
.btn-icon-action.edit {
    background: #fef3c7;
    color: #92400e;
}
.btn-icon-action.delete {
    background: #fee2e2;
    color: #ef4444;
}

.btn-icon-action:hover {
    transform: translateY(-2px);
}

.btn-add-modern {
    background: #0e8e77;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
}
</style>
