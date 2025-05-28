<script setup>
import { ref, nextTick, onMounted, onBeforeMount, onUnmounted } from "vue";
import axios from "axios";
import { Swiper, SwiperSlide } from "swiper/vue";
import "swiper/css";
import "swiper/css/navigation";
import "swiper/css/autoplay";

import { Navigation, Autoplay } from "swiper/modules";

//Handle Modal Success Register ==========
import SuccessModal from "../components/ModalHandleRegister.vue";

const dataModal = ref(null);
const registerResult = ref(null);

const showModal = (data) => {
    dataModal.value.open(data); // kirim data ke modal
};

//========================================

const dataEvent = ref("");
const prizes = ref([]);

const name = ref("");
const nik = ref("");
const hp = ref("");
const address = ref("");

onMounted(() => {
    fetchEvent();
});
const fetchEvent = () => {
    axios
        .get("/api/event-ongoing")
        .then((response) => {
            if (response.data.length > 0) {
                console.log(dataEvent.value);
                dataEvent.value = response.data[0];
                prizes.value = dataEvent.value.prizes || [];
            } else {
                dataEvent.value = null;
            }
        })
        .catch((error) => {
            console.error("Gagal mengambil data", error);
        });
};

const sendData = async (device) => {
    if (
        name.value.trim() === "" ||
        nik.value.length < 16 ||
        hp.value.length < 11 ||
        address.value === ""
    ) {
        iziToast.error({
            title: "Error",
            message: "Data Anda Tidak Valid!",
            position: "topRight",
        });
        return;
    }
    try {
        const response = await axios.post(
            `/api/registration/${dataEvent.value.id}`,
            {
                fullname: name.value,
                nik: nik.value,
                phone_number: hp.value,
                address: address.value,
            },
            {
                headers: {
                    Accept: "application/json",
                },
            }
        );
        console.log(response.data);
        registerResult.value = response.data;
        showModal(registerResult.value);
        registerResult.value = null;
        name.value = "";
        nik.value = "";
        hp.value = "";
        address.value = "";
        console.log(device);
        if (device !== "phone") toggle();
    } catch (error) {
        if (
            error.response &&
            error.response.data &&
            error.response.data.message
        ) {
            console.error("Error dari server:", error.response.data.message);
        } else {
            console.error("Request error:", error);
        }
    }
};

const sanitizeNik = (event) => {
    nik.value = event.target.value.replace(/[^0-9]/g, "").slice(0, 16);
};

const sanitizeHp = (event) => {
    hp.value = event.target.value.replace(/[^0-9]/g, "").slice(0, 13);
};

//Pengaturan Animasi
const isHalf = ref(false);
const showCard = ref(false);
const resizeMode = ref(""); // 'expanding' or 'shrinking'

function toggle() {
    if (isHalf.value) {
        // Akan ke full (melebar)
        resizeMode.value = "expanding";
        showCard.value = false; // sembunyikan card lebih dulu
    } else {
        // Akan ke half (menyempit)
        resizeMode.value = "shrinking";
    }

    isHalf.value = !isHalf.value;

    // Jika ke half, tampilkan card sedikit setelah resize mulai
    if (!isHalf.value) return; // skip jika bukan shrinking
    nextTick(() => {
        setTimeout(() => {
            showCard.value = true;
        }, 150); // waktu ini bisa disesuaikan
    });
}
</script>

<template>
    <div v-if="dataEvent === ''">Loading</div>
    <main v-else-if="dataEvent">
        <SuccessModal ref="dataModal" />
        <!-- Container -->
        <div
            @click="checkClose"
            :class="['container-fluid', isHalf ? 'half' : 'full', resizeMode]"
            :style="`background-image:url(${dataEvent.image_url}`"
        >
            <div id="title">{{ dataEvent.title }}</div>
            <div id="description">{{ dataEvent.description }}</div>

            <div class="swiper-section">
                <Swiper
                    v-if="prizes.length >= 1"
                    :modules="[Navigation, Autoplay]"
                    :slides-per-view="3"
                    :centered-slides="true"
                    :space-between="30"
                    :loop="true"
                    :autoplay="{ delay: 2500, disableOnInteraction: false }"
                    navigation
                    class="swiper-container custom-swiper"
                >
                    <SwiperSlide
                        v-for="prize in prizes"
                        :key="prize.id"
                        class="custom-slide"
                    >
                        <div class="prize-box">
                            <img :src="prize.image_url" alt="Prize" />
                        </div>
                    </SwiperSlide>
                </Swiper>
            </div>
            <button v-if="!isHalf" @click="toggle" class="btn-register">
                Daftar Sekarang
            </button>
        </div>

        <!-- Tampilan HP -->
        <div
            class="phone-interface"
            :style="`background-image:url(${dataEvent.image_url}`"
        >
            <div id="title">{{ dataEvent.title }}</div>
            <div class="logo">
                <img src="../assets/Logo.png" alt="Logo Event" />
            </div>
            <div class="form">
                <div class="form-floating mb-3">
                    <input
                        v-model="name"
                        type="text"
                        class="form-control"
                        id="floatingInput"
                        placeholder="Nama"
                    />
                    <label for="floatingInput">Nama</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        v-model="nik"
                        type="text"
                        class="form-control"
                        id="floatingNik"
                        placeholder="Nik"
                        maxlength="16"
                        @input="sanitizeNik"
                    />
                    <label for="floatingNik">Nik</label>
                </div>
                <div class="form-floating mb-3 sm">
                    <input
                        v-model="hp"
                        type="text"
                        class="form-control"
                        id="floatingHP"
                        placeholder="Nomor HP"
                        maxlength="13"
                        @input="sanitizeHp"
                    />
                    <label for="floatingHP">Nomor HP</label>
                </div>

                <div class="form-floating">
                    <textarea
                        v-model="address"
                        class="form-control"
                        placeholder="Alamat"
                        id="floatingTextarea"
                    ></textarea>
                    <label for="floatingTextarea">Alamat</label>
                </div>
            </div>
            <button @click="sendData('phone')" class="btn-form">Daftar</button>
        </div>

        <!-- Card muncul jika showCard -->
        <Transition name="fade-slide">
            <div v-if="showCard" class="side">
                <div class="logo">
                    <img src="../assets/Logo.png" alt="Logo Event" />
                </div>
                <div class="form">
                    <div class="form-floating mb-3">
                        <input
                            v-model="name"
                            type="text"
                            class="form-control"
                            id="floatingInput"
                            placeholder="Nama"
                        />
                        <label for="floatingInput">Nama</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input
                            v-model="nik"
                            type="text"
                            class="form-control"
                            id="floatingNik"
                            placeholder="Nik"
                            maxlength="16"
                            @input="sanitizeNik"
                        />
                        <label for="floatingNik">Nik</label>
                    </div>
                    <div class="form-floating mb-3 sm">
                        <input
                            v-model="hp"
                            type="text"
                            class="form-control"
                            id="floatingHP"
                            placeholder="Nomor HP"
                            maxlength="13"
                            @input="sanitizeHp"
                        />
                        <label for="floatingHP">Nomor HP</label>
                    </div>

                    <div class="form-floating">
                        <textarea
                            v-model="address"
                            class="form-control"
                            placeholder="Alamat"
                            id="floatingTextarea"
                        ></textarea>
                        <label for="floatingTextarea">Alamat</label>
                    </div>
                </div>
                <button @click="sendData" class="btn-form">Daftar</button>
            </div>
        </Transition>
    </main>
    <div v-else>
        <h1>Tidak Ada Event Berjalan</h1>
    </div>
</template>

<style scoped>
/* GREEN dem to dark green */
/* rgb(20, 166, 158) */
/* #0e8e77 */
/* rgb(110, 186, 172) */
/* rgb(0, 110, 102) */

/* #ffffff */
/* #f8f9fa */

* {
    box-sizing: border-box;
    font-family: "Poppins", "Segoe UI", Roboto, "Helvetica Neue", Arial,
        sans-serif;
}

/* Container utama */
.container-fluid {
    background-image: url("../assets/bg3.png");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    height: 100vh;
    /* background-color: #f8f9fa; */
    position: absolute;
    left: 0;
    top: 0;
    overflow: hidden;
    transition-property: width;
}

#title {
    margin: 5% 0 0 5%;
    font-size: 3em;
    font-weight: bolder;
}
#description {
    margin: 1% 0 0 7%;
    font-size: 2em;
    font-weight: bold;
}

.full {
    width: 100%;
}

.half {
    width: 65%;
}

/* Mode transisi arah */
.expanding {
    transition-duration: 0.3s;
    transition-timing-function: ease-out;
}

.shrinking {
    transition-duration: 0.6s;
    transition-timing-function: ease-in;
}

/* ============= SIDE FORM STYLE  ================= */
.side {
    background-color: #ffffff;
    height: 100vh;
    width: 35%;
    position: absolute;
    right: 0;
    top: 0;
    overflow: hidden;
    box-shadow: -8px 0 15px 5px rgba(0, 0, 0, 0.2);
}

.logo {
    width: 50%;
    margin: 5% auto;
    background-color: #ffffff;
}

.form {
    margin: 0 15% 5% 15%;
    padding: 5%;
    border: 0.2em solid rgb(20, 166, 158);
    border-left: none;
    border-right: none;
}

.btn-form {
    display: block;
    margin: auto;
    padding: 1% 0;
    background-color: rgb(20, 166, 158);
    border: none;
    border-radius: 10px;
    width: 50%;
}
.btn-form:hover {
    background-color: rgb(110, 186, 172);
}

/* ===================== ANIMATION STYLE ==================== */
.fade-slide-enter-active,
.fade-slide-leave-active {
    transition: all 0.6s ease;
    will-change: transform, opacity;
}

.fade-slide-enter-from {
    opacity: 0;
    transform: translateX(100%);
}

.fade-slide-enter-to {
    opacity: 1;
    transform: translateX(0%);
}

.fade-slide-leave-from {
    opacity: 1;
    transform: translateX(0%);
}

.fade-slide-leave-to {
    opacity: 0;
    transform: translateX(100%);
}

/* SWIPER STYLE */

.swiper-section {
    max-width: 70%;
    margin: auto;
}

.swiper-container {
    margin: 5% auto;
    /* background: rgba(20, 166, 159, 0.251); */
    padding: 1% 2% 4% 5%;
    border-radius: 10px;
    max-width: 100%;
    overflow: hidden;
}

.custom-slide {
    align-self: center;
    transition: transform 0.3s ease, opacity 0.3s ease;
    transform: scale(0.8);
    /* opacity: 0.6; */
}

.swiper-slide-active {
    transform: scale(1.05) !important;
    opacity: 1 !important;
    z-index: 2;
}

.prize-box {
    /* width: fit-content; */
    width: 100%;
}

img {
    max-width: 100%;
    border-radius: 10%;
    height: auto;
    display: block;
    margin: 0 auto;
}

.btn-register {
    display: block;
    margin: auto;
    padding: 1% 0;
    background-color: rgb(20, 166, 158);
    border: none;
    border-radius: 10px;
    width: 30%;
}

/* Ukuran laptop standar, yg atas monitor */
@media (max-width: 1440px) {
    #title {
        margin: 2% 0 0 5%;
    }
    #description {
        margin: 1% 0 2% 6%;
    }
    .swiper-container {
        margin: 0;
        padding: 5% 5% 4% 5%;
    }

    .logo {
        width: 40%;
        margin: auto;
        background-color: #ffffff;
    }

    .form {
        margin: 0 15% 5% 15%;
        padding: 5%;
        border: 0.2em solid rgb(20, 166, 158);
        border-left: none;
        border-right: none;
    }

    .form-floating {
        font-size: 0.8em;
        font-weight: bold;
    }
    .btn-form {
        padding: 1% 0;
    }
}

.phone-interface {
    display: none;
}

@media (max-width: 480px) {
    /* Gaya khusus HP */
    .container-fluid {
        display: none;
    }
    .phone-interface {
        display: block;
        background-size: cover;
        background-position: center;
        width: 100%;
        height: 100vh;
    }
    #title {
        margin: 5% 0 0 0;
        font-size: 2.5em;
        font-weight: bolder;
    }
    .logo {
        background-color: rgba(255, 255, 255, 0.744);
        border-radius: 50%;
    }
    .form {
        margin: 5%;
    }
    .btn-form {
        font-weight: bolder;
        padding: 2% 0;
    }
}
</style>
