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
            JSON.stringify(dataEvent.value.registrations)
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
        (data) => data.id === winner.id
    );
    if (index !== -1) {
        dataParticipants.value.splice(index, 1);
    }
}

function resetWinner() {
    winnerList.value = [];
    dataParticipants.value = JSON.parse(
        JSON.stringify(dataEvent.value.registrations)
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
            (item) => item.id === prizeId
        );
        lockedPrizeWinner.value = selectedPrizeData.value.winners;
    } catch (error) {
        console.error(
            "Gagal mengirim data:",
            error.response?.data || error.message
        );
    }
};

watch(selectedPrize, (newId) => {
    selectedPrizeData.value = dataPrizes.value.find(
        (item) => item.id === newId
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
    <div v-if="dataPrizes.length > 0" class="box-content">
        <span id="title">Pengundian Hadiah Event</span>
        <span id="event-title">{{ dataEvent.title }}</span>
        <select
            v-model="selectedPrize"
            class="form-select form-select-lg mt-3 mb-5 ms-5 w-50"
            aria-label=".form-select-lg example"
        >
            <option disabled value="">-- Pilih Hadiah Undian --</option>
            <option
                v-for="prize in dataPrizes"
                :key="prize.id"
                :value="prize.id"
            >
                {{ prize.prize_name }}
            </option>
        </select>

        <div v-if="selectedPrizeData" class="table-container">
            <div class="row table-header grid-table">
                <div class="col-3">Hadiah</div>
                <div class="col-2">Jumlah</div>
                <div class="col-2">Aksi</div>
                <div class="col-5">Pemenang</div>
            </div>
            <div class="row table-row grid-table">
                <div class="col-3">
                    <span id="prize-name">{{
                        selectedPrizeData.prize_name
                    }}</span>
                    <img
                        :src="
                            selectedPrizeData.image_url ||
                            '../assets/picture.jpg'
                        "
                        alt="Gambar Hadiah"
                    />
                </div>
                <div class="col-2 quantity">
                    {{ selectedPrizeData.quantity }}
                </div>
                <div
                    v-if="lockedPrizeWinner.length === 0"
                    class="col-2 btn-wrap"
                >
                    <button
                        class="button btn-undi"
                        @click="showModal = true"
                        v-if="winnerList.length !== selectedPrizeData.quantity"
                    >
                        Undi
                    </button>
                    <button @click="resetWinner" class="button btn-stop">
                        Reset
                    </button>
                </div>
                <div v-else class="btn col-2 fs-1">✅</div>
                <div class="col-5 winner">
                    <div
                        v-if="lockedPrizeWinner.length > 0"
                        v-for="data in lockedPrizeWinner"
                        class="row row-winner"
                    >
                        <div class="col">
                            {{ data.registration.participant.fullname }}
                        </div>
                        <div class="col">
                            {{ data.registration.coupon_code }}
                        </div>
                    </div>
                    <div
                        v-else-if="winnerList.length > 0"
                        v-for="data in winnerList"
                        class="row row-winner"
                    >
                        <div class="col">{{ data.participant.fullname }}</div>
                        <div class="col">{{ data.coupon_code }}</div>
                    </div>
                    <div v-else class="text-muted pt-5 pb-5">
                        <h1>Belum melakukan pengundian</h1>
                    </div>
                    <button
                        v-if="winnerList.length === selectedPrizeData.quantity"
                        class="button mt-3 btn-lock"
                        @click="lockWinner"
                    >
                        Kunci Pemenang
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
img {
    width: 80%;
    object-fit: cover;
    border-radius: 0.75rem;
    border: 1px solid #cbc8c8;
    margin-top: 1em;
}

#title {
    display: block;
    font-size: 2em;
    font-weight: bolder;
    margin-left: 3%;
}
#event-title {
    font-size: 2em;
    font-weight: bolder;
    margin-left: 3%;
}

/* STYLE TABLE PESERTA */

.table-container {
    width: 90%;
    margin: 1.5em auto;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    font-family: "Segoe UI", sans-serif;
}

.grid-table {
    padding: 0.75em 1em;
    align-items: center;
}

.table-header {
    background-color: rgb(0, 110, 92);
    color: white;
    font-weight: bold;
    text-align: center;
    font-size: 0.95em;
    border-bottom: 2px solid rgb(0, 110, 102);
}

.table-row div {
    text-align: center;
    color: #333;
}

#prize-name {
    display: block;
    font-size: 2em;
    font-weight: bolder;
}
.quantity {
    font-size: 5em;
    font-weight: 2em;
}

.btn-wrap {
    height: 100%;
    display: flex;
    flex-direction: column;
    padding: 0 1em;
}

/* Style dasar untuk tombol */
.button {
    padding: 0.5em;
    border: none;
    border-radius: 8px;
    color: white;
    cursor: pointer;
    font-size: 1em;
    font-weight: bold;
    letter-spacing: 1px;
    margin-bottom: 1em;
    transition: background 0.3s ease, transform 0.2s ease;
}

.btn-undi {
    background-color: #e68139;
}

.btn-undi:hover {
    background-color: #ce6113;
}

.btn-undi:active {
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

.btn-lock {
    background-color: #c0a331;
}

.btn-lock:hover {
    background-color: #ac8d11;
}

.btn-lock:active {
    background-color: #8e740a;
    transform: scale(0.95);
}

/* ========================= WINNER */

.winner {
    align-self: flex-start;
    background-color: whitesmoke;
}
.row-winner div {
    background-color: #fff;
    margin: 1%;
}

/* =================== FADE TRANSITION ============== */
.fade-enter-from {
    opacity: 0;
    transform: translateY(-50px);
}
.fade-enter-to {
    opacity: 1;
    transform: translateY(0);
}
.fade-enter-active {
    transition: all 0.3s ease-out;
}

@media (min-width: 1440px) {
    #title,
    #event-title {
        font-size: 3em;
    }
}
</style>
