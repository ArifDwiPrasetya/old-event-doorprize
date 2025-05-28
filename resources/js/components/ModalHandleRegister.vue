<template>
    <dialog ref="modal" class="custom-modal">
        <div class="modal-card">
            <!-- Emoji Header -->
            <div class="confetti">🎉🎊🎈</div>

            <!-- Title -->
            <h1
                v-if="registerResult.message == 'Sudah terdaftar'"
                class="modal-title"
            >
                {{ registerResult.fullname }} 🎉
            </h1>
            <h1 v-else class="modal-title">
                Selamat {{ registerResult.fullname }}! 🎉
            </h1>

            <!-- Description -->
            <p class="modal-text">Anda telah terdaftar dalam event ini!</p>

            <!-- Kupon -->
            <div class="coupon-box">
                Kode Kupon: <span>{{ registerResult.coupon_code }}</span>
            </div>
            <p class="info">*Silahkan <b>screenshot</b> kode kupon anda</p>
            <!-- Tombol -->
            <button @click="close">Tutup</button>
        </div>
    </dialog>
</template>

<script setup>
import { ref } from "vue";

const modal = ref(null);
const registerResult = ref([]);

const open = (data) => {
    registerResult.value = data;
    modal.value?.showModal();
};
const close = () => {
    modal.value?.close();
};

defineExpose({ open });
</script>

<style scoped>
/* backdrop blur */
dialog::backdrop {
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(6px);
}

/* modal container */
.custom-modal {
    padding: 0;
    border: none;
    background: transparent;
    animation: fadeIn 0.3s ease;
}

.modal-card {
    background: white;
    border-radius: 1rem;
    padding: 2rem;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    max-width: 400px;
    width: 100%;
    margin: auto;
    font-family: "Segoe UI", sans-serif;
    position: relative;
}

/* confetti section */
.confetti {
    font-size: 1.5rem;
    margin-bottom: 1rem;
}

/* title style */
.modal-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: #16a34a; /* Tailwind green-600 */
    margin-bottom: 0.5rem;
}

/* description text */
.modal-text {
    font-size: 1.3rem;
    color: #333;
    margin-bottom: 1.5rem;
}

.info {
    font-size: 1rem;
    color: #f40b0bc5;
}

/* kupon box */
.coupon-box {
    font-size: 1.5rem;
    font-family: monospace;
    background: #f3f4f6; /* Tailwind gray-100 */
    border: 1px dashed #d1d5db;
    padding: 1rem;
    border-radius: 0.5rem;
    margin-bottom: 1.5rem;
    color: #1f2937; /* Tailwind gray-800 */
}

.coupon-box span {
    font-weight: bold;
    color: #111827; /* Tailwind gray-900 */
}

/* close button */
button {
    background-color: #16a34a;
    padding: 0.5rem 1.25rem;
    border-radius: 0.375rem;
    font-size: 1rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #15803d;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(0.98);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

@media (max-width: 480px) {
    .modal-card {
        padding: 1.25rem;
        font-size: 0.95rem;
    }

    .modal-title {
        font-size: 1.5rem;
    }
    .modal-text {
        font-size: 1rem;
    }

    .coupon-box {
        font-size: 1.5rem;
        padding: 0.75rem;
    }

    .btn-close {
        width: 100%;
    }
}
</style>
