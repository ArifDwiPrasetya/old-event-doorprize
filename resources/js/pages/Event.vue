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
    <div class="row outer-row">
        <div class="col-8 event-pending">
            <div class="lable-pending">
                Event Pending
                <button @click="showModal = true" class="add-button">
                    <div class="icon-circle">
                        <IconPlus size="18" stroke="2" color="#3b873e" />
                    </div>
                    <span>Add Event</span>
                </button>
            </div>
            <div class="row">
                <div v-for="event in eventPending" class="col-6">
                    <CardEvent
                        :dataEvent="event"
                        @updateStatus="updateStatus"
                        @delete="deleteEvent"
                    />
                </div>
            </div>
        </div>
        <div class="col-4 event-ongoing">
            <div class="lable-ongoing">Event On Going</div>
            <div class="row">
                <div v-if="eventOnGoing.length !== 0" class="col-12">
                    <CardEvent
                        :dataEvent="eventOnGoing[0]"
                        @updateStatus="updateStatus"
                    />
                </div>
            </div>
        </div>
    </div>
    <div class="row outer-row">
        <div class="col-12 event-ended">
            <div class="lable-history mt-3">Event History</div>
            <div class="row">
                <div v-for="event in eventEnded" class="col-4">
                    <CardEvent :dataEvent="event" @delete="deleteEvent" />
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.row {
    width: 100%;
    overflow-y: hidden;
    overflow-x: hidden;
}
.outer-row {
    width: 100%;
    min-height: 50%;
    margin: 0;
    padding: 0;
}
.col {
    background-color: rgb(255, 255, 255);
}

.event-pending {
    border-right: 1px solid #0e8e77;
    max-height: 320px;
    overflow-y: auto;
    padding-right: 0.5rem;
    padding-bottom: 1em;
}

.event-ended {
    border-top: 1px solid #0e8e77;
}

.lable-pending {
    background-color: rgb(0, 110, 102);
    color: white;
    border-radius: 0.3em;
    padding: 0.24em;
    font-weight: bold;
    display: flex;
}
.lable-ongoing,
.lable-history {
    background-color: rgb(0, 110, 102);
    color: white;
    border-radius: 0.3em;
    padding: 0.4em;
    font-weight: bold;
}

.add-button {
    font-size: 0.8em;
    display: inline-flex;
    align-items: center;
    gap: 0.4em;
    background-color: #4caf50;
    color: white;
    font-weight: bold;
    padding: 0.2em 0.5em 0.2em 0.2em;
    border: none;
    border-radius: 10em;
    cursor: pointer;
    margin-left: 65%;
}

.add-button:hover {
    background-color: #45a049;
}

.icon-circle {
    background-color: white;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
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

/* ============== */
@media (min-width: 1440px) {
    .event-pending {
        max-height: 500px;
    }
    .add-button {
        margin-left: 70%;
        padding-right: 1%;
    }
}
</style>
