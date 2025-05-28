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
    <section class="modal-preview">
        <span class="close-btn" @click="closeModal"><IconX /></span>
        <div class="wrap-draw">
            <div class="top-box"></div>
            <div class="main-box row">
                <div class="col-4 text-center fw-bold prize-wrap">
                    <h3>{{ dataPrize.prize_name }}</h3>
                    <img
                        :src="dataPrize.image_url || '../assets/picture.jpg'"
                        alt="gambar hadiah"
                    />
                </div>
                <div
                    class="col-6 drawer-code d-flex-column justify-content-center align-items-center text-center"
                >
                    <h3>🎉Kode Kupon🎉</h3>
                    <span v-if="winner" :class="['code', { glow: drawing }]">{{
                        winner.coupon_code
                    }}</span>
                    <span v-else class="code"></span>
                </div>
                <div class="col-2 btn-wrap">
                    <button
                        @click="startDrawing"
                        class="btn-draw"
                        v-if="!drawing"
                    >
                        Draw
                    </button>
                    <button @click="stopDrawing" class="btn-stop" v-else>
                        Stop
                    </button>
                    <button @click="addWinner" class="btn-simpan">
                        Simpan
                    </button>
                </div>
            </div>
            <div class="bottom-box"></div>
        </div>
    </section>
</template>

<style scoped>
.modal-preview {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    padding: 10% 0 15% 0;
    background-color: rgb(242, 246, 250);
    z-index: 12;
    display: flex;
    align-items: center;
    justify-content: center;
}

.wrap-draw {
    width: 60%;
    margin: auto;
}

.top-box {
    padding: 3%;
    border-top-left-radius: 5em;
    border-top-right-radius: 5em;
    background: linear-gradient(
        rgb(32, 219, 188),
        rgb(11, 153, 129),
        rgb(0, 110, 91),
        rgb(0, 110, 91),
        rgb(2, 95, 80)
    );
    box-shadow: 0 -8px 15px 5px rgba(0, 0, 0, 0.2);
}

.main-box {
    width: 90%;
    margin: auto;
    padding: 5% 2%;
    background-color: rgb(255, 255, 255);
    box-shadow: -8px 0 15px 5px rgba(0, 0, 0, 0.2),
        8px 0 15px 5px rgba(0, 0, 0, 0.2);
}

.code {
    display: block;
    background-color: rgb(242, 246, 250);
    /* background-color: rgb(245, 245, 245); */
    border: 5px solid rgb(165, 163, 163);
    border-style: groove;
    font-size: 3em;
    font-weight: bolder;
    border-radius: 10px;
    margin-top: 0.5em;
    padding-top: 5%;
    height: 50%;
    width: 100%;
}

.bottom-box {
    padding: 3%;
    border-bottom-left-radius: 5em;
    border-bottom-right-radius: 5em;
    background: linear-gradient(
        rgb(2, 95, 80),
        rgb(0, 110, 91),
        rgb(0, 110, 91),
        rgb(11, 153, 129),
        rgb(32, 219, 188)
    );
    box-shadow: 0 10px 15px 5px rgba(0, 0, 0, 0.2);
}

img {
    width: 90%;
    object-fit: cover;
    border-radius: 0.75rem;
    border: 1px solid #cbc8c8;
    margin-top: 1em;
}

.btn-wrap {
    display: flex;
    flex-direction: column;
    justify-content: space-evenly;
    align-items: center;
}

.close-btn {
    position: absolute;
    top: 16px;
    right: 16px;
    background: rgba(255, 255, 255, 0.511);
    border: none;
    border-radius: 50%;
    padding: 8px;
    cursor: pointer;
    color: black;
    transition: background 0.2s ease;
}

.close-btn:hover {
    background: rgba(255, 255, 255, 0.594);
}

/* Style dasar untuk tombol */
button {
    display: block;
    width: 100%;
    padding: 0.5em;
    border: none;
    border-radius: 8px;
    color: white;
    cursor: pointer;
    font-size: 1em;
    font-weight: bold;
    letter-spacing: 1px;
    transition: background 0.3s ease, transform 0.2s ease;
}

.btn-draw {
    background-color: #e68139;
}

.btn-draw:hover {
    background-color: #ce6113;
}

.btn-draw:active {
    background-color: #ad4c06;
    transform: scale(0.95);
}

/* Tombol merah*/
.btn-stop {
    background-color: #e63946;
}

.btn-stop:hover {
    background-color: #d62839;
}

.btn-stop:active {
    background-color: #b71c32;
    transform: scale(0.95);
}

/* Tombol hijau*/
.btn-simpan {
    background-color: #2a9d8f;
}

.btn-simpan:hover {
    background-color: #21867a;
}

.btn-simpan:active {
    background-color: #1b6b62;
    transform: scale(0.95);
}

.glow {
    color: rgb(14, 125, 106);
    box-shadow: 0 0 10px rgba(0, 255, 255, 0.8), 0 0 20px rgba(0, 255, 255, 0.6),
        0 0 40px rgba(0, 255, 255, 0.4), 0 0 80px rgba(0, 255, 255, 0.2);
    animation: pulse-glow 2s infinite ease-in-out;
}

@keyframes pulse-glow {
    0%,
    100% {
        box-shadow: 0 0 10px rgba(30, 214, 183, 0.8),
            0 0 20px rgba(30, 214, 183, 0.6), 0 0 40px rgba(30, 214, 183, 0.4),
            0 0 80px rgba(30, 214, 183, 0.2);
    }
    50% {
        box-shadow: 0 0 20px rgba(30, 214, 183, 1),
            0 0 40px rgba(30, 214, 183, 0.8), 0 0 60px rgba(30, 214, 183, 0.6),
            0 0 100px rgba(30, 214, 183, 0.4);
    }
}

@media (min-width: 1440px) {
    .code {
        font-size: 5em;
        margin-top: 0.5em;
        height: 60%;
    }
}
</style>
