<script setup>
import { ref } from "vue";
import { defineEmits, defineProps } from "vue";
import { IconX } from "@tabler/icons-vue";

const { dataParticipants, dataPrize } = defineProps([
    "dataParticipants",
    "dataPrize",
]);
const emit = defineEmits(["closeModal", "addWinner"]);

const closeModal = () => {
    emit("closeModal");
};

const addWinner = () => {
    if (!winner.value) {
        iziToast.error({
            title: "Error",
            message: "Belum melakukan drawing!",
            position: "topRight",
        });
        return;
    }
    emit("addWinner", winner.value);
    emit("closeModal");
};

// Handle drawing
const drawing = ref(false);
let interval = null;
const winner = ref(null);

function startDrawing() {
    if (dataParticipants.length === 0) {
        iziToast.error({
            title: "Habis",
            message: "peserta undian habis!",
            position: "topRight",
        });
    } else {
        console.log(dataParticipants);
        drawing.value = true;
        interval = setInterval(() => {
            const randIdx = Math.floor(Math.random() * dataParticipants.length);
            winner.value = dataParticipants[randIdx];
        }, 50);
    }
}

function stopDrawing() {
    clearInterval(interval);
    drawing.value = false;
}
</script>

<template>
    <section class="modal-draw-overlay">
        <div class="glow-sphere"></div>

        <div class="draw-container shadow-lg">
            <div class="draw-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="live-dot"></div>
                    <span class="header-text">DRAWING IN PROGRESS</span>
                </div>
                <button class="btn-close-glass" @click="closeModal">
                    <IconX size="20" />
                </button>
            </div>

            <div class="draw-content">
                <div class="prize-spotlight">
                    <div class="prize-card-inner">
                        <img
                            :src="
                                dataPrize.image_url || '../assets/picture.jpg'
                            "
                            alt="prize"
                            class="img-prize-draw"
                        />
                        <div class="prize-label-overlay">
                            <h4>{{ dataPrize.prize_name }}</h4>
                        </div>
                    </div>
                </div>

                <div class="lottery-machine">
                    <h6 class="text-muted fw-bold mb-4 letter-spacing-2">
                        KUPON PEMENANG
                    </h6>

                    <div
                        class="coupon-display"
                        :class="{ 'is-drawing': drawing }"
                    >
                        <div v-if="winner" class="coupon-number">
                            {{ winner.coupon_code }}
                        </div>
                        <div v-else class="coupon-number placeholder">----</div>

                        <div v-if="drawing" class="scan-line"></div>
                    </div>

                    <div v-if="winner && !drawing" class="winner-name-reveal">
                        <p class="m-0">Selamat Kepada:</p>
                        <h3>{{ winner.participant.fullname }}</h3>
                    </div>
                </div>

                <div class="draw-actions">
                    <div class="control-group">
                        <button
                            v-if="!drawing"
                            @click="startDrawing"
                            class="btn-action-draw start"
                        >
                            START ROLL
                        </button>
                        <button
                            v-else
                            @click="stopDrawing"
                            class="btn-action-draw stop"
                        >
                            STOP
                        </button>
                    </div>

                    <button
                        @click="addWinner"
                        class="btn-confirm-winner"
                        :disabled="drawing || !winner"
                    >
                        KONFIRMASI PEMENANG
                    </button>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.modal-draw-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background-color: #0f172a;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

/* Background Glow Effect */
.glow-sphere {
    position: absolute;
    width: 600px;
    height: 600px;
    background: radial-gradient(
        circle,
        rgba(14, 142, 119, 0.15) 0%,
        transparent 70%
    );
    border-radius: 50%;
    filter: blur(80px);
    z-index: 0;
}

.draw-container {
    position: relative;
    width: 90%;
    max-width: 1000px;
    background: rgba(30, 41, 59, 0.7);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 40px;
    z-index: 1;
    overflow: hidden;
}

.draw-header {
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.live-dot {
    width: 10px;
    height: 10px;
    background: #ef4444;
    border-radius: 50%;
    box-shadow: 0 0 10px #ef4444;
    animation: blink 1s infinite;
}

.header-text {
    color: #94a3b8;
    font-weight: 800;
    font-size: 0.8rem;
    letter-spacing: 2px;
}

.draw-content {
    display: grid;
    grid-template-columns: 1fr 1.5fr 0.8fr;
    gap: 40px;
    padding: 60px 40px;
    align-items: center;
}

/* Prize Spotlight */
.img-prize-draw {
    width: 100%;
    aspect-ratio: 1;
    object-fit: contain;
    filter: drop-shadow(0 0 20px rgba(14, 142, 119, 0.3));
}

.prize-label-overlay h4 {
    color: white;
    font-weight: 900;
    margin-top: 20px;
    text-align: center;
}

/* Lottery Machine Display */
.coupon-display {
    position: relative;
    background: #0f172a;
    border: 2px solid #334155;
    border-radius: 20px;
    padding: 40px 20px;
    text-align: center;
    overflow: hidden;
    transition: all 0.3s;
}

.coupon-display.is-drawing {
    border-color: #0e8e77;
    box-shadow: 0 0 30px rgba(14, 142, 119, 0.3);
}

.coupon-number {
    font-size: 5rem;
    font-weight: 900;
    color: #ffffff;
    font-family: "Monaco", monospace;
    letter-spacing: 10px;
    text-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
}

.coupon-number.placeholder {
    color: #334155;
}

.scan-line {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: #0e8e77;
    box-shadow: 0 0 15px #0e8e77;
    animation: scan 2s linear infinite;
}

@keyframes scan {
    0% {
        top: 0%;
    }
    100% {
        top: 100%;
    }
}

.winner-name-reveal {
    margin-top: 30px;
    text-align: center;
    animation: fadeInUp 0.5s ease-out;
}

.winner-name-reveal p {
    color: #94a3b8;
    font-size: 0.9rem;
}
.winner-name-reveal h3 {
    color: #0e8e77;
    font-weight: 900;
    font-size: 2rem;
}

/* Buttons & Controls */
.draw-actions {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.btn-action-draw {
    width: 100%;
    padding: 24px;
    border-radius: 20px;
    font-size: 1.2rem;
    font-weight: 900;
    border: none;
    transition: all 0.3s;
}

.btn-action-draw.start {
    background: #0e8e77;
    color: white;
}
.btn-action-draw.stop {
    background: #ef4444;
    color: white;
    animation: shake 0.5s infinite;
}

.btn-confirm-winner {
    background: rgba(255, 255, 255, 0.05);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.1);
    padding: 15px;
    border-radius: 15px;
    font-weight: 700;
}

.btn-confirm-winner:not(:disabled):hover {
    background: white;
    color: #0f172a;
}

@keyframes blink {
    50% {
        opacity: 0;
    }
}
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
@keyframes shake {
    0% {
        transform: translate(1px, 1px) rotate(0deg);
    }
    20% {
        transform: translate(-1px, -2px) rotate(-1deg);
    }
    100% {
        transform: translate(1px, -1px) rotate(1deg);
    }
}

@media (max-width: 992px) {
    .draw-content {
        grid-template-columns: 1fr;
    }
}
</style>
