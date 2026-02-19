<script setup>
import { ref } from "vue";

const modal = ref(null);
const registerResult = ref(null);

const open = (data) => {
    registerResult.value = data;
    modal.value?.showModal();
};

const close = () => {
    modal.value?.close();
};

defineExpose({ open });
</script>

<template>
    <dialog ref="modal" class="custom-modal">
        <div v-if="registerResult" class="ticket-card shadow-lg">
            <div class="ticket-edge-top"></div>

            <div class="ticket-body">
                <div class="confetti-icon">🎊</div>

                <h2 class="visitor-name">
                    {{
                        registerResult.message === "Sudah terdaftar"
                            ? ""
                            : "Selamat, "
                    }}
                    <span>{{ registerResult.fullname }}!</span>
                </h2>

                <p class="status-text">
                    {{
                        registerResult.message === "Sudah terdaftar"
                            ? "Anda sudah terdaftar sebelumnya"
                            : "Registrasi Berhasil"
                    }}
                </p>

                <div class="ticket-divider">
                    <div class="hole left"></div>
                    <div class="line"></div>
                    <div class="hole right"></div>
                </div>

                <div class="coupon-section">
                    <label>KODE KUPON UNDIAN</label>
                    <div class="coupon-code">
                        {{ registerResult.coupon_code }}
                    </div>
                </div>

                <div class="instruction-box">
                    <p>
                        📸 Silahkan <b>Screenshot</b> layar ini sebagai bukti
                        pendaftaran anda.
                    </p>
                </div>

                <button @click="close" class="btn-ticket-close">
                    OKE, SAYA MENGERTI
                </button>
            </div>

            <div class="ticket-edge-bottom"></div>
        </div>
    </dialog>
</template>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap");

dialog::backdrop {
    background: rgba(15, 23, 42, 0.8);
    backdrop-filter: blur(8px);
}

.custom-modal {
    padding: 0;
    border: none;
    background: transparent;
    overflow: visible;
    font-family: "Plus Jakarta Sans", sans-serif;
}

.ticket-card {
    background: white;
    width: 380px;
    max-width: 95vw;
    border-radius: 24px;
    overflow: hidden;
    position: relative;
    animation: ticketPop 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.ticket-body {
    padding: 40px 30px;
    text-align: center;
}

.confetti-icon {
    font-size: 3rem;
    margin-bottom: 15px;
}

.visitor-name {
    font-size: 1.2rem;
    color: #475569;
    margin-bottom: 5px;
}

.visitor-name span {
    display: block;
    font-size: 1.8rem;
    font-weight: 800;
    color: #1e293b;
}

.status-text {
    font-weight: 600;
    color: #0e8e77;
    margin-bottom: 30px;
}

/* Ticket Divider Styling */
.ticket-divider {
    position: relative;
    height: 20px;
    margin: 0 -30px 30px -30px;
    display: flex;
    align-items: center;
}

.ticket-divider .line {
    width: 100%;
    height: 2px;
    border-top: 2px dashed #e2e8f0;
}

.ticket-divider .hole {
    width: 30px;
    height: 30px;
    background: rgba(15, 23, 42, 1); /* Harus sama dengan warna backdrop */
    border-radius: 50%;
    position: absolute;
}

.ticket-divider .left {
    left: -15px;
}
.ticket-divider .right {
    right: -15px;
}

/* Coupon Section */
.coupon-section label {
    display: block;
    font-size: 0.75rem;
    font-weight: 800;
    letter-spacing: 2px;
    color: #94a3b8;
    margin-bottom: 10px;
}

.coupon-code {
    font-family: "Monaco", monospace;
    font-size: 2.5rem;
    font-weight: 800;
    color: #0e8e77;
    background: #f1f5f9;
    padding: 15px;
    border-radius: 16px;
    letter-spacing: 5px;
    margin-bottom: 25px;
}

.instruction-box {
    background: #fffbeb;
    padding: 12px;
    border-radius: 12px;
    border: 1px solid #fef3c7;
    margin-bottom: 30px;
}

.instruction-box p {
    margin: 0;
    font-size: 0.85rem;
    color: #92400e;
}

.btn-ticket-close {
    width: 100%;
    background: #1e293b;
    color: white;
    border: none;
    padding: 16px;
    border-radius: 14px;
    font-weight: 700;
    transition: all 0.3s;
}

.btn-ticket-close:hover {
    background: #0f172a;
    transform: translateY(-2px);
}

@keyframes ticketPop {
    from {
        opacity: 0;
        transform: translateY(50px) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}
</style>
