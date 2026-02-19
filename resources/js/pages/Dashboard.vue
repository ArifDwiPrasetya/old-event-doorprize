<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";
import { Swiper, SwiperSlide } from "swiper/vue";
import "swiper/css";
import "swiper/css/effect-cards";
import { Autoplay, EffectCards } from "swiper/modules";
import { IconCalendarX } from "@tabler/icons-vue";

// Modal Success Handle
import SuccessModal from "../components/ModalHandleRegister.vue";

const dataModal = ref(null);
const dataEvent = ref(null);
const loading = ref(true);

const form = ref({
    fullname: "",
    nik: "",
    phone_number: "",
    address: "",
});

onMounted(() => {
    fetchEvent();
});

const fetchEvent = async () => {
    try {
        const response = await axios.get("/api/event-ongoing");
        if (response.data.length > 0) {
            dataEvent.value = response.data[0];
        }
    } catch (error) {
        console.error("Gagal mengambil data", error);
    } finally {
        loading.value = false;
    }
};

const sendData = async () => {
    // Validasi sederhana
    if (
        form.value.fullname.trim() === "" ||
        form.value.nik.length < 16 ||
        form.value.phone_number.length < 11
    ) {
        iziToast.error({
            title: "Error",
            message: "Data pendaftaran tidak valid!",
            position: "topRight",
        });
        return;
    }

    try {
        const response = await axios.post(
            `/api/registration/${dataEvent.value.id}`,
            form.value,
        );
        dataModal.value.open(response.data);
        // Reset Form
        Object.keys(form.value).forEach((key) => (form.value[key] = ""));
    } catch (error) {
        console.error("Request error:", error);
    }
};

const sanitizeInput = (type, val) => {
    form.value[type] = val.replace(/[^0-9]/g, "");
};
</script>

<template>
    <div v-if="loading" class="loader-container">
        <div class="spinner-border text-teal" role="status"></div>
    </div>

    <main
        v-else-if="dataEvent"
        class="register-wrapper"
        :style="{ backgroundImage: `url(${dataEvent.image_url})` }"
    >
        <SuccessModal ref="dataModal" />

        <div class="bg-overlay"></div>

        <div class="container content-container">
            <div class="row min-vh-100 align-items-center g-5">
                <div class="col-lg-7 text-white info-section">
                    <div class="badge-live mb-3">ONGOING EVENT</div>
                    <h1 class="display-3 fw-black mb-3">
                        {{ dataEvent.title }}
                    </h1>
                    <p class="lead mb-5 opacity-75">
                        {{ dataEvent.description }}
                    </p>

                    <div class="prize-display">
                        <h6
                            class="text-uppercase fw-bold mb-4 letter-spacing-2"
                        >
                            Hadiah Menarik:
                        </h6>
                        <Swiper
                            :modules="[Autoplay, EffectCards]"
                            effect="cards"
                            :grab-cursor="true"
                            :autoplay="{ delay: 3000 }"
                            class="prize-swiper"
                        >
                            <SwiperSlide
                                v-for="prize in dataEvent.prizes"
                                :key="prize.id"
                            >
                                <div class="prize-card">
                                    <img :src="prize.image_url" alt="Prize" />
                                    <div class="prize-name">
                                        {{ prize.prize_name }}
                                    </div>
                                </div>
                            </SwiperSlide>
                        </Swiper>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="glass-form-card">
                        <div class="text-center mb-4">
                            <img
                                src="../assets/Logo.png"
                                alt="Logo"
                                class="form-logo"
                            />
                            <h4 class="fw-bold mt-3">Pendaftaran Peserta</h4>
                            <p class="text-muted small">
                                Silahkan lengkapi data diri Anda
                            </p>
                        </div>

                        <div class="form-body">
                            <div class="form-floating mb-3">
                                <input
                                    v-model="form.fullname"
                                    type="text"
                                    class="form-control"
                                    id="name"
                                    placeholder="Nama Lengkap"
                                />
                                <label for="name">Nama Lengkap</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input
                                    v-model="form.nik"
                                    @input="
                                        sanitizeInput(
                                            'nik',
                                            $event.target.value,
                                        )
                                    "
                                    maxlength="16"
                                    type="text"
                                    class="form-control"
                                    id="nik"
                                    placeholder="NIK (16 Digit)"
                                />
                                <label for="nik">NIK KTP</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input
                                    v-model="form.phone_number"
                                    @input="
                                        sanitizeInput(
                                            'phone_number',
                                            $event.target.value,
                                        )
                                    "
                                    maxlength="13"
                                    type="text"
                                    class="form-control"
                                    id="hp"
                                    placeholder="No HP"
                                />
                                <label for="hp">Nomor WhatsApp</label>
                            </div>
                            <div class="form-floating mb-4">
                                <textarea
                                    v-model="form.address"
                                    class="form-control"
                                    id="addr"
                                    placeholder="Alamat"
                                    style="height: 100px"
                                ></textarea>
                                <label for="addr">Alamat Domisili</label>
                            </div>

                            <button
                                @click="sendData"
                                class="btn-submit-premium"
                            >
                                DAFTAR SEKARANG
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div v-else class="no-event">
        <div class="no-event-content">
            <div class="no-event-icon">
                <IconCalendarX size="64" />
            </div>
            <h3>Belum Ada Event</h3>
            <p>
                Maaf, saat ini tidak ada event aktif yang tersedia untuk
                pendaftaran. Silakan cek kembali nanti!
            </p>
        </div>
    </div>
</template>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap");

.register-wrapper {
    padding-bottom: 50px;
    min-height: 100vh;
    background-size: cover;
    background-position: center;
    position: relative;
    font-family: "Plus Jakarta Sans", sans-serif;
}

.bg-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to right,
        rgba(0, 0, 0, 0.555),
        rgba(0, 0, 0, 0.4)
    );
    z-index: 0;
}

.content-container {
    position: relative;
    z-index: 1;
}

.fw-black {
    font-weight: 800;
}

.badge-live {
    display: inline-block;
    padding: 5px 15px;
    background: #0e8e77;
    color: white;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 1px;
}

/* Swiper Styles */
.prize-swiper {
    width: 320px;
    height: 320px;
}

.prize-card {
    background: white;
    border-radius: 18px;
    padding: 10px;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.prize-card img {
    width: 100%;
    height: 80%;
    object-fit: cover;
    border-radius: 12px;
}

.prize-name {
    color: #1e293b;
    font-weight: 700;
    text-align: center;
    margin-top: 10px;
}

/* Glassmorphism Form */
.glass-form-card {
    background: rgba(255, 255, 255, 0.647);
    backdrop-filter: blur(10px);
    border-radius: 30px;
    padding: 40px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
}

.form-logo {
    height: 50px;
}

.form-control {
    border-radius: 12px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
}

.btn-submit-premium {
    width: 100%;
    padding: 16px;
    background: #0e8e77;
    color: white;
    border: none;
    border-radius: 15px;
    font-weight: 800;
    letter-spacing: 1px;
    transition: all 0.3s;
}

.btn-submit-premium:hover {
    background: #0c7a66;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(14, 142, 119, 0.3);
}

.no-event {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 80px 20px;
    background: #f8fafc; /* Abu-abu sangat muda */
    border-radius: 20px;
    border: 10px dashed #e2e8f0;
    text-align: center;
    margin: 20px 0;
}

.no-event-content {
    max-width: 400px;
}

.no-event-icon {
    color: #94a3b8; /* Warna Slate */
    margin-bottom: 20px;
    display: inline-flex;
    padding: 20px;
    background: white;
    border-radius: 50%;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
}

.no-event h3 {
    color: #1e293b;
    font-weight: 700;
    margin-bottom: 10px;
    font-size: 1.25rem;
}

.no-event p {
    color: #64748b;
    font-size: 0.95rem;
    line-height: 1.6;
}

/* Responsive */
@media (max-width: 991px) {
    .bg-overlay {
        background: rgba(0, 0, 0, 0.7);
    }
    .info-section {
        text-align: center;
        padding-top: 50px;
    }
    .prize-display {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
}

.loader-container {
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.text-teal {
    color: #0e8e77;
}
</style>
