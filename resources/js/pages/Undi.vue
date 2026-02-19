<script setup>
import { watch, onMounted, ref } from "vue";
import axios from "axios";
import ModalDrawing from "../components/ModalDrawing.vue";

onMounted(() => {
    fetchEvent();
});

const dataEvent = ref([]);
const dataPrizes = ref([]);
const dataParticipants = ref([]);
const winnerList = ref([]);
const lockedPrizeWinner = ref([]);

const selectedPrize = ref("");
const selectedPrizeData = ref(null);

const fetchEvent = async () => {
    try {
        const response = await axios.get(`/api/registration`);
        dataEvent.value = response.data.event[0];
        dataPrizes.value = response.data.prizes;
        // dataParticipants.value = dataEvent.value.registrations;
        dataParticipants.value = JSON.parse(
            JSON.stringify(dataEvent.value.registrations),
        );
        selectedPrizeData.value = dataPrizes.value[0];
        lockedPrizeWinner.value = selectedPrizeData.value.winners;

        // console.log(lockedPrizeWinner.value);
        // console.log(dataEvent.value);
        // console.log(dataPrizes.value);
        console.log(dataParticipants.value);
        // console.log(selectedPrizeData.value);
    } catch (error) {
        const errorMessage = ref("");
        errorMessage.value =
            error.response?.data?.message || "Gagal memuat data event";
        console.error(error);
    }
    // finally {
    //     // isLoading.value = false;
    // }
};

function addWinner(winner) {
    winnerList.value.push(winner);
    console.log(winnerList.value);
    const index = dataParticipants.value.findIndex(
        (data) => data.id === winner.id,
    );
    if (index !== -1) {
        dataParticipants.value.splice(index, 1);
    }
}

function resetWinner() {
    winnerList.value = [];
    dataParticipants.value = JSON.parse(
        JSON.stringify(dataEvent.value.registrations),
    );
    console.log(dataEvent.value.registrations);
}

const lockWinner = async () => {
    let prizeId = selectedPrizeData.value.id;

    const transformedWinners = winnerList.value.map((item) => ({
        registration_id: item.id,
    }));

    try {
        const response = await axios.post(`/api/prize-winners/${prizeId}`, {
            winners: transformedWinners,
        });

        console.log("Data berhasil dikirim:", response.data);
        iziToast.success({
            title: "Berhasil",
            message: "menyimpan data pemenang!",
            position: "topRight",
        });

        await fetchEvent(); // Tunggu fetch dulu
        winnerList.value = [];

        selectedPrizeData.value = dataPrizes.value.find(
            (item) => item.id === prizeId,
        );
        lockedPrizeWinner.value = selectedPrizeData.value.winners;
    } catch (error) {
        console.error(
            "Gagal mengirim data:",
            error.response?.data || error.message,
        );
    }
};

watch(selectedPrize, (newId) => {
    selectedPrizeData.value = dataPrizes.value.find(
        (item) => item.id === newId,
    );
    lockedPrizeWinner.value = selectedPrizeData.value.winners;
    resetWinner();
});

const showModal = ref(false);
</script>

<template>
    <Transition name="fade">
        <ModalDrawing
            v-if="showModal"
            @closeModal="showModal = false"
            :dataPrize="selectedPrizeData"
            :dataParticipants="dataParticipants"
            @addWinner="addWinner"
        />
    </Transition>

    <div v-if="dataPrizes.length > 0" class="drawing-page">
        <div class="header-section mb-5">
            <h5
                class="text-primary-teal fw-bold text-uppercase letter-spacing-2"
            >
                Event Drawing Center
            </h5>
            <h2 class="fw-black text-dark display-5">{{ dataEvent.title }}</h2>
            <div class="divider-glow"></div>
        </div>

        <div class="row justify-content-center mb-5">
            <div class="col-lg-6">
                <div class="selector-card shadow-sm">
                    <label class="custom-label"
                        >Pilih Hadiah Untuk Diundi</label
                    >
                    <select v-model="selectedPrize" class="form-select-modern">
                        <option disabled value="">
                            -- Klik untuk memilih hadiah --
                        </option>
                        <option
                            v-for="prize in dataPrizes"
                            :key="prize.id"
                            :value="prize.id"
                        >
                            {{ prize.prize_name }}
                        </option>
                    </select>
                </div>
            </div>
        </div>

        <div v-if="selectedPrizeData" class="row g-4">
            <div class="col-lg-5">
                <div class="spotlight-card h-100">
                    <div class="prize-tag">Reward Spotlight</div>
                    <img
                        :src="
                            selectedPrizeData.image_url ||
                            '../assets/picture.jpg'
                        "
                        class="prize-image-large"
                    />
                    <div class="prize-info-box mt-4 text-center">
                        <h1 class="prize-name-display">
                            {{ selectedPrizeData.prize_name }}
                        </h1>
                        <div class="qty-badge">
                            <span class="qty-num">{{
                                selectedPrizeData.quantity
                            }}</span>
                            <span class="qty-text">Total Unit</span>
                        </div>
                    </div>

                    <div class="action-buttons mt-5">
                        <div
                            v-if="lockedPrizeWinner.length === 0"
                            class="d-grid gap-3"
                        >
                            <button
                                v-if="
                                    winnerList.length !==
                                    selectedPrizeData.quantity
                                "
                                class="btn-main-drawing"
                                @click="showModal = true"
                            >
                                <div class="draw-icon">🎲</div>
                                MULAI UNDI
                            </button>
                            <button
                                @click="resetWinner"
                                class="btn-reset-light"
                            >
                                Reset List
                            </button>
                        </div>
                        <div v-else class="locked-status">
                            <div class="success-check">✓</div>
                            <span class="fw-bold">Pengundian Selesai</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="winner-board h-100">
                    <div class="board-header">
                        <h6 class="m-0 fw-bold">Live Winner Board</h6>
                        <span class="badge-live">LIVE</span>
                    </div>

                    <div class="winner-list-container">
                        <div
                            v-if="lockedPrizeWinner.length > 0"
                            class="winners-grid"
                        >
                            <div
                                v-for="(data, index) in lockedPrizeWinner"
                                :key="index"
                                class="winner-item locked"
                            >
                                <div class="winner-rank">{{ index + 1 }}</div>
                                <div class="winner-info">
                                    <div class="winner-name">
                                        {{
                                            data.registration.participant
                                                .fullname
                                        }}
                                    </div>
                                    <div class="winner-coupon">
                                        {{ data.registration.coupon_code }}
                                    </div>
                                </div>
                                <div class="status-icon">🏆</div>
                            </div>
                        </div>

                        <div
                            v-else-if="winnerList.length > 0"
                            class="winners-grid"
                        >
                            <div
                                v-for="(data, index) in winnerList"
                                :key="index"
                                class="winner-item latest"
                            >
                                <div class="winner-rank">{{ index + 1 }}</div>
                                <div class="winner-info">
                                    <div class="winner-name">
                                        {{ data.participant.fullname }}
                                    </div>
                                    <div class="winner-coupon">
                                        {{ data.coupon_code }}
                                    </div>
                                </div>
                            </div>
                            <button
                                class="btn-lock-final mt-4"
                                @click="lockWinner"
                            >
                                KONFIRMASI & KUNCI PEMENANG
                            </button>
                        </div>

                        <div v-else class="winner-empty">
                            <div class="empty-placeholder">
                                <p>
                                    Silahkan tekan tombol "Undi" untuk mulai
                                    menarik pemenang
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.drawing-page {
    padding: 20px;
    background: #f8fafc;
}

/* Typography & Glow */
.text-primary-teal {
    color: #0e8e77;
}
.letter-spacing-2 {
    letter-spacing: 2px;
}
.fw-black {
    font-weight: 900;
}
.divider-glow {
    width: 100px;
    height: 4px;
    background: linear-gradient(90deg, #0e8e77, transparent);
    border-radius: 2px;
}

/* Selector Card */
.selector-card {
    background: white;
    padding: 20px;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
}

.form-select-modern {
    width: 100%;
    padding: 12px 16px;
    border-radius: 12px;
    border: 2px solid #f1f5f9;
    font-weight: 600;
    color: #1e293b;
    cursor: pointer;
    transition: all 0.2s;
}

.form-select-modern:focus {
    border-color: #0e8e77;
    outline: none;
    box-shadow: 0 0 0 4px rgba(14, 142, 119, 0.1);
}

/* Spotlight Card (Hadiah) */
.spotlight-card {
    background: white;
    border-radius: 24px;
    padding: 40px;
    position: relative;
    border: 1px solid #edf2f7;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.prize-tag {
    position: absolute;
    top: 20px;
    left: 20px;
    background: #f1f5f9;
    padding: 4px 12px;
    border-radius: 8px;
    font-size: 0.7rem;
    font-weight: 800;
    color: #64748b;
    text-transform: uppercase;
}

.prize-image-large {
    width: 100%;
    max-width: 300px;
    aspect-ratio: 1;
    object-fit: contain;
    filter: drop-shadow(0 20px 30px rgba(0, 0, 0, 0.1));
}

.prize-name-display {
    font-weight: 900;
    color: #1e293b;
    margin: 0;
}

.qty-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #f8fafc;
    padding: 8px 24px;
    border-radius: 50px;
    margin-top: 15px;
}

.qty-num {
    font-size: 2rem;
    font-weight: 900;
    color: #0e8e77;
}
.qty-text {
    font-size: 0.8rem;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
}

/* Winner Board */
.winner-board {
    background: #1e293b; /* Gelap agar terlihat pro */
    border-radius: 24px;
    padding: 30px;
    color: white;
}

.board-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 25px;
}

.badge-live {
    background: #ef4444;
    padding: 2px 10px;
    border-radius: 4px;
    font-size: 0.7rem;
    font-weight: 900;
    animation: blink 1.5s infinite;
}

@keyframes blink {
    0% {
        opacity: 1;
    }
    50% {
        opacity: 0.4;
    }
    100% {
        opacity: 1;
    }
}

.winner-item {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 15px 20px;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 20px;
    transition: transform 0.3s;
}

.winner-item.latest {
    background: rgba(14, 142, 119, 0.2);
    border-color: #0e8e77;
    transform: scale(1.02);
}

.winner-rank {
    font-size: 1.2rem;
    font-weight: 900;
    color: #0e8e77;
}

.winner-name {
    font-weight: 700;
    font-size: 1.1rem;
}
.winner-coupon {
    font-family: monospace;
    color: #94a3b8;
    letter-spacing: 2px;
}

/* Buttons */
.btn-main-drawing {
    background: linear-gradient(135deg, #0e8e77, #10b981);
    color: white;
    border: none;
    padding: 20px;
    border-radius: 16px;
    font-size: 1.2rem;
    font-weight: 900;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    box-shadow: 0 10px 20px -5px rgba(14, 142, 119, 0.4);
}

.btn-lock-final {
    width: 100%;
    background: #f59e0b;
    border: none;
    color: white;
    padding: 15px;
    border-radius: 12px;
    font-weight: 900;
}

.locked-status {
    text-align: center;
    color: #0e8e77;
}

.success-check {
    font-size: 3rem;
    line-height: 1;
}

.winner-empty {
    height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px dashed rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    color: #64748b;
    text-align: center;
}
</style>
