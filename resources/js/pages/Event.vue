<script setup>
import { ref, onMounted, computed } from "vue";
import { IconPlus } from "@tabler/icons-vue";
import { usePrizeData } from "../stores/addPrize";
import axios from "axios";

const prizeStore = usePrizeData();

import CardEvent from "../components/CardEvent.vue";
import ModalAddEvent from "../components/ModalAddEvent.vue";

onMounted(() => {
    fetchEvents();
});

const allEvents = ref([]);
const eventPending = ref([]);
const eventOnGoing = ref([]);
const eventEnded = ref([]);

const fetchEvents = async () => {
    try {
        const response = await axios.get("/api/event");
        allEvents.value = response.data.data;
        console.log(allEvents.value);
        eventPending.value = allEvents.value.filter(
            (event) => event.status === "pending",
        );
        eventOnGoing.value = allEvents.value.filter(
            (event) => event.status === "onGoing",
        );
        eventEnded.value = allEvents.value.filter(
            (event) => event.status === "ended",
        );
    } catch (error) {
        const errorMessage = ref("");
        errorMessage.value =
            error.response?.data?.message || "Gagal memuat data event";
        console.error(error);
    }
};

const postEvent = (data) => {
    const dataHadiah = prizeStore.prizes.flat();
    const length = dataHadiah.length;

    if (Array.isArray(dataHadiah) && length === 0) {
        iziToast.error({
            title: "Error",
            message: "Hadiah tidak boleh kosong!",
            position: "topRight",
        });
        return;
    }

    const formData = new FormData();

    formData.append("title", data.title);
    formData.append("description", data.description);
    dataHadiah.forEach((item, index) => {
        formData.append(`hadiah[${index}][name]`, item.nama);
        formData.append(`hadiah[${index}][qty]`, item.kuota);
        if (item.image) {
            formData.append(`hadiah[${index}][image]`, item.image);
        }
    });

    if (data.image !== null) {
        formData.append("background", data.image);
    }

    sendData(formData);
};

const sendData = async (formData) => {
    try {
        const response = await axios.post("/api/event", formData, {
            headers: {
                // Biarkan axios otomatis mengatur Content-Type untuk FormData
                Accept: "application/json",
            },
        });

        console.log("Berhasil kirim data:", response.data);
        iziToast.success({
            title: "Event",
            message: "Berhasil ditambahkan!",
            position: "topRight",
        });
        prizeStore.resetPrize();
        fetchEvents();
        showModal.value = false;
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

const updateStatus = async (dataEvent) => {
    try {
        const response = await axios.put(
            `/api/event-status/${dataEvent.id}`,
            {
                status: dataEvent.status,
            },
            {
                headers: {
                    Accept: "application/json",
                },
            },
        );
        fetchEvents();
        console.log("Berhasil kirim data:", response.data);
    } catch (error) {
        if (
            error.response &&
            error.response.data &&
            error.response.data.message
        ) {
            iziToast.error({
                title: "Gagal Lauching",
                message: "Sedang Ada Event Yang Berlangsung!",
                position: "topRight",
            });
            console.error("Error dari server:", error.response.data.message);
        } else {
            console.error("Request error:", error);
        }
    }
};

const deleteEvent = async (idEvent) => {
    try {
        const response = await axios.delete(`/api/event/${idEvent}`, {
            headers: {
                Accept: "application/json",
            },
        });

        fetchEvents();
        console.log("Berhasil kirim data:", response.data);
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

const showModal = ref(false);
</script>
<template>
    <Transition name="fade">
        <ModalAddEvent
            @closeModal="showModal = false"
            v-if="showModal"
            @dataEvent="postEvent"
        />
    </Transition>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark m-0">Manajemen Event</h4>
            <p class="text-muted small">
                Kelola dan pantau semua event doorprize Anda
            </p>
        </div>
        <button @click="showModal = true" class="btn-add-modern">
            <IconPlus size="20" stroke="2.5" />
            <span>Buat Event Baru</span>
        </button>
    </div>

    <div class="row g-4 m-0 p-0">
        <div class="col-lg-8">
            <div class="section-card">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="status-indicator pending"></div>
                    <h6 class="fw-bold m-0 text-uppercase letter-spacing-1">
                        Event Menunggu
                    </h6>
                    <span class="badge-count">{{ eventPending.length }}</span>
                </div>
                <div class="row g-3 scroll-container-v">
                    <div
                        v-for="event in eventPending"
                        :key="event.id"
                        class="col-md-6"
                    >
                        <CardEvent
                            :dataEvent="event"
                            @updateStatus="updateStatus"
                            @delete="deleteEvent"
                        />
                    </div>
                    <div v-if="eventPending.length === 0" class="empty-state">
                        Tidak ada event pending
                    </div>
                </div>
            </div>

            <div class="section-card mt-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="status-indicator ended"></div>
                    <h6 class="fw-bold m-0 text-uppercase letter-spacing-1">
                        Riwayat Event
                    </h6>
                </div>
                <div class="row g-3">
                    <div
                        v-for="event in eventEnded"
                        :key="event.id"
                        class="col-md-4"
                    >
                        <CardEvent :dataEvent="event" @delete="deleteEvent" />
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="section-card h-100 highlight-card">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <div class="status-indicator ongoing pulse"></div>
                    <h6
                        class="fw-bold m-0 text-uppercase letter-spacing-1 text-white"
                    >
                        Sedang Berlangsung
                    </h6>
                </div>
                <div v-if="eventOnGoing.length !== 0">
                    <CardEvent
                        :dataEvent="eventOnGoing[0]"
                        @updateStatus="updateStatus"
                    />
                </div>
                <div v-else class="empty-state text-white-50">
                    Belum ada event yang aktif
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.section-card {
    background: #ffffff;
    border-radius: 20px;
    padding: 24px;
    border: 1px solid #edf2f7;
}

.highlight-card {
    background: linear-gradient(135deg, #0e8e77 0%, #065f46 100%);
    border: none;
}

.status-indicator {
    width: 10px;
    height: 10px;
    border-radius: 50%;
}
.status-indicator.pending {
    background: #f59e0b;
}
.status-indicator.ongoing {
    background: #10b981;
}
.status-indicator.ended {
    background: #64748b;
}

.badge-count {
    background: #f1f5f9;
    padding: 2px 10px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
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
    box-shadow: 0 4px 12px rgba(14, 142, 119, 0.2);
    transition: all 0.3s;
}

.btn-add-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(14, 142, 119, 0.3);
}

.scroll-container-v {
    max-height: 500px;
    overflow-y: auto;
    padding-right: 5px;
}

.letter-spacing-1 {
    letter-spacing: 0.5px;
    font-size: 0.85rem;
    color: #475569;
}

.pulse {
    animation: shadow-pulse 2s infinite;
}
@keyframes shadow-pulse {
    0% {
        box-shadow: 0 0 0 0px rgba(16, 185, 129, 0.4);
    }
    100% {
        box-shadow: 0 0 0 10px rgba(16, 185, 129, 0);
    }
}

.empty-state {
    padding: 40px;
    text-align: center;
    color: #94a3b8;
    font-style: italic;
}
</style>
