<script setup>
import { onMounted, ref, watch } from "vue";
import FormEditBG from "../components/FormEditBG.vue";
import FormEditIMG from "../components/FormEditIMG.vue";
import { useRoute } from "vue-router";
import { IconFileTypePdf } from "@tabler/icons-vue";
import axios from "axios";

const route = useRoute();
const eventId = parseInt(route.params.id);

const dataEvent = ref([]);
const dataPrizes = ref([]);
const participantList = ref([]);
const winnerList = ref([]);

//Kebutuhan Edit data
const eventTitle = ref("");
const eventDescription = ref("");
const display = ref(false);
const updateBG = ref(null);
const updatePrize = ref([]);
const loadPrize = ref(false);

onMounted(() => {
    fetchEvent();
});
const fetchEvent = async () => {
    try {
        const response = await axios.get(`/api/event-detail/${eventId}`);
        dataEvent.value = response.data;
        dataPrizes.value = dataEvent.value.event.prizes;
        participantList.value = dataEvent.value.event.registrations;
        winnerList.value = dataEvent.value.winners;
        // console.log(response.data);
        console.log(dataEvent.value);
        console.log(participantList.value);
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

const updateDetail = () => {
    // console.log(updateBG.value);
    // return;
    for (const data of updatePrize.value) {
        if (
            eventTitle.value.trim() === "" ||
            eventDescription.value.trim() === "" ||
            (data.default_image === null && data.new_image === null) ||
            data.nama.trim() === "" ||
            data.kuota === "" ||
            data.kuota === null ||
            isNaN(data.kuota)
        ) {
            iziToast.error({
                title: "Error",
                message: "Data Hadiah Tidak Boleh Kosong!",
                position: "topRight",
            });
            return;
        }
    }

    const formData = new FormData();

    formData.append("title", eventTitle.value);
    formData.append("description", eventDescription.value);
    if (updateBG.value instanceof File) {
        formData.append("background", updateBG.value);
    }
    // formData.append("hadiah", JSON.stringify(dataHadiah.value));
    updatePrize.value.forEach((item, index) => {
        formData.append(`hadiah[${index}][id]`, item.id);
        formData.append(`hadiah[${index}][status]`, item.status);
        formData.append(`hadiah[${index}][name]`, item.nama);
        formData.append(`hadiah[${index}][qty]`, item.kuota);
        if (item.new_image instanceof File) {
            formData.append(`hadiah[${index}][new_image]`, item.new_image);
        }
    });

    sendData(formData);
};

const sendData = async (formData) => {
    try {
        const response = await axios.post(
            `/api/update-detail/${eventId}`,
            formData,
            {
                headers: {
                    // Biarkan axios otomatis mengatur Content-Type untuk FormData
                    Accept: "application/json",
                    "Content-Type": "multipart/form-data",
                },
            }
        );

        reload();

        console.log("Berhasil kirim data:", response.data);
        iziToast.success({
            title: "Berhasil",
            message: "menyimpan data!",
            position: "topRight",
        });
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

const reload = async () => {
    await fetchEvent(); // tunggu hingga data terisi biar ga race condition reload hadiahnya
    display.value = !display.value;
    eventTitle.value = dataEvent.value.event.title;
    eventDescription.value = dataEvent.value.event.description;
    updateBG.value = null;
    loadPrize.value = true; // sekarang aman
};

const exportPdf = async (dataList) => {
    try {
        console.log(dataList);
        const newTab = window.open("", "_blank");

        const response = await axios.post(
            "/api/export-peserta",
            {
                dataList: dataList,
                dataEvent: dataEvent.value,
            },
            {
                responseType: "blob", // Penting: pastikan format blob
            }
        );

        // Cek konten apakah benar PDF
        const contentType = response.headers["content-type"];
        if (contentType !== "application/pdf") {
            const reader = new FileReader();
            reader.onload = () => {
                const text = reader.result;
                console.error("Unexpected response:", text);
                newTab.close();
            };
            reader.readAsText(response.data);
            return;
        }

        const blob = new Blob([response.data], { type: "application/pdf" });
        const url = window.URL.createObjectURL(blob);

        // Tampilkan di tab baru
        newTab.location.href = url;
    } catch (error) {
        console.error("Gagal ekspor PDF:", error);
    }
};

const updateStatus = (index) => {
    const peserta = participantList.value[index];

    peserta.status === "active" ? "inactive" : "active";

    axios
        .put(`/api/participant/${peserta.id}`, {
            status: peserta.status,
        })
        .then((response) => {
            console.log("Status updated", response.data);
            iziToast.success({
                title: "Berhasil",
                message: "memperbarui status!",
                position: "topRight",
            });
            fetchEvent();
        })
        .catch((error) => {
            console.error("Error updating status", error);
            iziToast.error({
                title: "Gagal",
                message: "memperbarui status!",
                position: "topRight",
            });
        });
};

watch(
    () => dataEvent.value?.event?.title,
    (newTitle) => {
        if (newTitle !== undefined) {
            eventTitle.value = newTitle;
        }
    },
    { immediate: true }
);
watch(
    () => dataEvent.value?.event?.description,
    (newTitle) => {
        if (newTitle !== undefined) {
            eventDescription.value = newTitle;
        }
    },
    { immediate: true }
);
</script>

<template>
    <div class="box">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link active"
                    id="detail-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#detail"
                    type="button"
                    role="tab"
                    aria-controls="detail"
                    aria-selected="true"
                >
                    Detail Event
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link"
                    id="participant-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#peserta"
                    type="button"
                    role="tab"
                    aria-controls="peserta"
                    aria-selected="false"
                >
                    List Peserta
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link"
                    id="winner-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#pemenang"
                    type="button"
                    role="tab"
                    aria-controls="pemenang"
                    aria-selected="false"
                >
                    List Pemenang
                </button>
            </li>
        </ul>
        <div class="tab-content" id="myTabContent">
            <div
                class="tab-pane fade show active"
                id="detail"
                role="tabpanel"
                aria-labelledby="detail-tab"
            >
                <div v-if="dataEvent.event" class="box-content">
                    <div v-if="!display" class="layout-disable"></div>
                    <div class="top-content">
                        <span id="title">{{ dataEvent.event.title }}</span>
                        <button
                            class="btn-content btn-edit"
                            v-if="!display"
                            @click="display = !display"
                        >
                            Edit
                        </button>
                        <button
                            class="btn-content btn-batal"
                            v-if="display"
                            @click="reload"
                        >
                            Batal
                        </button>
                        <button
                            @click="updateDetail"
                            class="btn-content btn-simpan"
                            v-if="display"
                        >
                            Simpan
                        </button>
                    </div>
                    <div class="form-wrap mt-3 mb-5">
                        <div class="mb-3">
                            <label
                                for="exampleFormControlInput1"
                                class="form-label"
                                >Event Title</label
                            >
                            <input
                                v-model="eventTitle"
                                type="email"
                                class="form-control"
                                id="exampleFormControlInput1"
                            />
                        </div>
                        <div class="mb-3">
                            <label
                                for="exampleFormControlTextarea1"
                                class="form-label"
                                >Event Description</label
                            >
                            <textarea
                                v-model="eventDescription"
                                class="form-control"
                                id="exampleFormControlTextarea1"
                                rows="2"
                            ></textarea>
                        </div>
                        <FormEditBG
                            :image="dataEvent.event.image_url"
                            :display="display"
                            v-model:updateBG="updateBG"
                        />
                    </div>
                    <span class="form-label d-block ms-5 mb-3"
                        >Hadiah Event</span
                    >
                    <FormEditIMG
                        :display="display"
                        :dataPrizes="dataEvent.event.prizes"
                        v-model:updatePrize="updatePrize"
                        v-model:loadPrize="loadPrize"
                    />
                </div>
            </div>
            <div
                class="tab-pane fade"
                id="peserta"
                role="tabpanel"
                aria-labelledby="participant-tab"
            >
                <div class="box-content">
                    <span id="title">Data Peserta</span>
                    <div class="d-flex justify-content-end pe-5 me-5">
                        <button
                            class="btn-export"
                            @click="exportPdf(participantList)"
                        >
                            <IconFileTypePdf size="20" stroke="1.5" />Export
                        </button>
                    </div>
                    <div class="table-container">
                        <div class="row table-header grid-table">
                            <div>No</div>
                            <div>Nama Peserta</div>
                            <div>Nik</div>
                            <div>No HP</div>
                            <div>Alamat</div>
                            <div>Kupon</div>
                            <div>Status</div>
                        </div>
                        <div
                            class="row table-row grid-table"
                            v-for="(peserta, index) in participantList"
                            :key="index"
                        >
                            <div>{{ index + 1 }}</div>
                            <div>
                                {{ peserta.participant.fullname }}
                            </div>
                            <div>
                                {{ peserta.participant.nik }}
                            </div>
                            <div>
                                {{ peserta.participant.phone_number }}
                            </div>
                            <div>
                                {{ peserta.participant.address }}
                            </div>
                            <div>
                                {{ peserta.coupon_code }}
                            </div>
                            <!-- <div>
                                {{ peserta.status }}
                            </div> -->
                            <div>
                                <span class="d-block">{{
                                    peserta.status
                                }}</span>
                                <div
                                    class="form-check form-switch d-flex justify-content-center"
                                >
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        :id="'switch-' + index"
                                        :checked="peserta.status === 'active'"
                                        @change="updateStatus(index)"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div
                class="tab-pane fade"
                id="pemenang"
                role="tabpanel"
                aria-labelledby="winner-tab"
            >
                <div class="box-content">
                    <span id="title">Data Pemenang</span>
                    <div class="d-flex justify-content-end pe-5 me-5">
                        <button
                            class="btn-export"
                            @click="exportPdf(winnerList)"
                        >
                            <IconFileTypePdf size="20" stroke="1.5" />Export
                        </button>
                    </div>
                    <div class="table-container">
                        <div class="row table-header grid-table">
                            <div>No</div>
                            <div>Nama Peserta</div>
                            <div>Nik</div>
                            <div>No HP</div>
                            <div>Alamat</div>
                            <div>Kupon</div>
                            <div>Haidah</div>
                        </div>
                        <div
                            class="row table-row grid-table"
                            v-for="(peserta, index) in winnerList"
                            :key="index"
                        >
                            <div>{{ index + 1 }}</div>
                            <div>{{ peserta.fullname }}</div>
                            <div>{{ peserta.nik }}</div>
                            <div>{{ peserta.phone_number }}</div>
                            <div>{{ peserta.address }}</div>
                            <div>{{ peserta.coupon_code }}</div>
                            <div>{{ peserta.prize_name }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.nav-link {
    color: rgb(6, 160, 78);
    font-weight: 500;
}
.tab-content {
    min-height: 100vh;
    background-color: #ffffff;
}

.box-content {
    padding: 1%;
}

.layout-disable {
    position: absolute;
    z-index: 1;
    width: 80%;
    height: 100%;
    margin-top: 5%;
    background-color: rgba(0, 0, 0, 0);
}

.top-content {
    width: 100%;
    display: flex;
    align-items: flex-end;
}
#title {
    width: 70%;
    font-size: 2em;
    font-weight: bolder;
    margin-left: 1%;
}

.btn-content {
    width: 7%;
    padding: 0.2em 0;
    margin-left: 1em;
    border-radius: 5px;
    color: white;
    font-weight: 700;
    border: none;
    transition: background 0.3s ease, transform 0.2s ease;
}

.btn-edit {
    background-color: rgb(214, 132, 10);
}
.btn-edit:active {
    background-color: rgb(237, 166, 59);
    transform: scale(0.9);
}
.btn-batal {
    background-color: rgb(159, 41, 11);
}
.btn-batal:active {
    background-color: rgb(198, 70, 38);
    transform: scale(0.9);
}
.btn-simpan {
    background-color: rgb(46, 49, 245);
}
.btn-simpan:active {
    background-color: rgb(96, 99, 246);
    transform: scale(0.9);
}

.btn-export {
    background-color: #e63946;
    color: whitesmoke;
    font-weight: bold;
    border-radius: 10px;
    border: 1px solid rgb(129, 129, 129);
    padding: 0.2em 0.5em;
    display: block;
    position: relative;
    right: auto;
}

.btn-export:hover {
    background-color: #d62839;
}

.btn-export:active {
    background-color: #b71c32;
    transform: scale(0.95);
}

.form-wrap {
    width: 70%;
    margin-left: 5%;
}

.form-label {
    font-weight: 600;
    color: rgb(81, 80, 80);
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
    display: grid;
    grid-template-columns:
        0.5fr /* No */
        2fr /* Nama Peserta */
        1.5fr /* NIK */
        1fr /* No HP */
        2fr /* Alamat */
        1fr /* Kupon */
        1fr; /* Hadiah */
    padding: 0.75em 1em;
    align-items: center;
    text-align: center;
    gap: 0.5em;
}

.table-header {
    /* background-color: #0d47a1; */
    background-color: rgb(0, 110, 92);
    color: white;
    font-weight: bold;
    font-size: 0.95em;
    border-bottom: 2px solid rgb(0, 110, 102);
}

.table-row:nth-child(even) {
    background-color: #f9f9f9;
}

.table-row:hover {
    background-color: #f1f7ff;
    transition: background 0.2s ease;
}

.table-row div {
    font-size: 0.92em;
    color: #000000;
}
</style>
