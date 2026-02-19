<script setup>
import { ref } from "vue";
import { IconUserPlus, IconX, IconDeviceFloppy } from "@tabler/icons-vue";
import axios from "axios";

const modal = ref(null);
const emit = defineEmits(["close", "refresh"]);

const form = ref({
    username: "",
    email: "",
    password: "",
    role: "admin",
});

const open = () => {
    modal.value?.showModal();
};

const close = () => {
    modal.value?.close();
    emit("close");
};

const submitUser = async () => {
    // Validasi sederhana
    if (!form.value.username || !form.value.email || !form.value.password) {
        iziToast.error({
            title: "Error",
            message: "Harap isi semua kolom!",
            position: "topRight",
        });
        return;
    }

    try {
        await axios.post("/api/users", form.value);
        iziToast.success({
            title: "Berhasil",
            message: "User baru telah ditambahkan",
            position: "topRight",
            zindex: 9999,
        });
        emit("refresh");
        close();
    } catch (error) {
        modal.value?.close();
        iziToast.error({
            title: "Gagal",
            message: error.response?.data?.message || "Terjadi kesalahan",
            position: "topRight",
        });
    }
};

defineExpose({ open });
</script>
<template>
    <dialog ref="modal" class="custom-modal-container">
        <form @submit.prevent="submitUser" class="user-modal-card">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-box-teal">
                        <IconUserPlus size="22" stroke="2.5" />
                    </div>
                    <div>
                        <h5 class="fw-bold m-0 text-dark">Tambah User</h5>
                        <p class="text-muted small m-0">
                            Administrator Akses Sistem
                        </p>
                    </div>
                </div>
                <button type="button" @click="close" class="btn-close-x">
                    <IconX size="18" />
                </button>
            </div>

            <div class="modal-body p-4">
                <div class="form-section">
                    <label class="section-label">Identitas Akun</label>
                    <div class="form-floating mb-3">
                        <input
                            v-model="form.username"
                            type="text"
                            class="form-control custom-input"
                            id="userName"
                            placeholder="Username"
                            required
                        />
                        <label for="userName">Username</label>
                    </div>
                    <div class="form-floating mb-4">
                        <input
                            v-model="form.email"
                            type="email"
                            class="form-control custom-input"
                            id="userEmail"
                            placeholder="Email"
                            required
                        />
                        <label for="userEmail">Alamat Email</label>
                    </div>

                    <label class="section-label">Otoritas & Keamanan</label>
                    <div class="form-floating mb-3">
                        <input
                            v-model="form.password"
                            type="password"
                            class="form-control custom-input"
                            id="userPass"
                            placeholder="Password"
                            required
                        />
                        <label for="userPass">Password</label>
                    </div>
                    <div class="form-floating mb-2">
                        <select
                            v-model="form.role"
                            class="form-select custom-input"
                            id="userRole"
                        >
                            <option value="admin">
                                Admin (Event & Undian)
                            </option>
                            <option value="superadmin">
                                Superadmin (Akses Penuh)
                            </option>
                        </select>
                        <label for="userRole">Hak Akses</label>
                    </div>
                </div>
            </div>

            <div class="modal-footer-custom">
                <button type="button" @click="close" class="btn-link-muted">
                    Batal
                </button>
                <button type="submit" class="btn-save-teal shadow-sm">
                    <IconDeviceFloppy size="18" />
                    <span>Simpan User</span>
                </button>
            </div>
        </form>
    </dialog>
</template>

<style scoped>
/* 1. Reset Dialog: Menghilangkan gaya bawaan browser */
.custom-modal-container {
    border: none;
    border-radius: 24px;
    padding: 0;
    outline: none;
    background: transparent;
}

/* Memastikan modal benar-benar di tengah layar */
.custom-modal-container::backdrop {
    background: rgba(15, 23, 42, 0.7);
    backdrop-filter: blur(8px);
}

/* 2. Card Wrapper */
.user-modal-card {
    background: #ffffff;
    width: 420px;
    max-width: 95vw;
    border-radius: 24px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow:
        0 20px 25px -5px rgba(0, 0, 0, 0.1),
        0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

/* 3. Header Styling */
.modal-header {
    padding: 20px 24px;
    background: #f8fafc;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.icon-box-teal {
    background: #e6f4f1;
    color: #0e8e77;
    padding: 10px;
    border-radius: 12px;
}

.btn-close-x {
    background: transparent;
    border: none;
    color: #94a3b8;
    transition: 0.2s;
}

.btn-close-x:hover {
    color: #ef4444;
}

/* 4. Input & Label Styling */
.section-label {
    display: block;
    font-size: 0.65rem;
    font-weight: 800;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 15px;
}

.custom-input {
    border: 1px solid #e2e8f0 !important;
    background-color: #f8fafc !important;
    border-radius: 12px !important;
    font-size: 0.9rem !important;
}

.custom-input:focus {
    background-color: #ffffff !important;
    border-color: #0e8e77 !important;
    box-shadow: 0 0 0 4px rgba(14, 142, 119, 0.1) !important;
}

/* 5. Footer Styling */
.modal-footer-custom {
    padding: 16px 24px 24px;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 15px;
    background: #ffffff;
}

.btn-link-muted {
    background: transparent;
    border: none;
    color: #64748b;
    font-weight: 600;
    font-size: 0.9rem;
}

.btn-save-teal {
    background: #0e8e77;
    color: white;
    border: none;
    padding: 10px 24px;
    border-radius: 12px;
    font-weight: 700;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: 0.3s;
}

.btn-save-teal:hover {
    background: #0c7a66;
    transform: translateY(-2px);
}
</style>
