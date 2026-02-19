<script setup>
import { onMounted, ref, watch } from "vue";
import FormEditBG from "../components/FormEditBG.vue";
import FormEditIMG from "../components/FormEditIMG.vue";
import { useRoute } from "vue-router";
import {
    IconFileTypePdf,
    IconUserFilled,
    IconGiftFilled,
} from "@tabler/icons-vue";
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
            },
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
            },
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
    { immediate: true },
);
watch(
    () => dataEvent.value?.event?.description,
    (newTitle) => {
        if (newTitle !== undefined) {
            eventDescription.value = newTitle;
        }
    },
    { immediate: true },
);
</script>
<template>
    <div class="detail-container">
        <header class="detail-header">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div v-if="dataEvent.event">
                    <h3 class="fw-bold text-dark m-0">
                        {{ dataEvent.event.title }}
                    </h3>
                    <p class="text-muted small m-0">
                        Detail manajemen event, peserta, dan pemenang
                    </p>
                </div>

                <div class="header-actions">
                    <button
                        v-if="!display"
                        @click="display = !display"
                        class="btn-modern btn-edit-mode"
                    >
                        Edit Event
                    </button>
                    <div v-else class="d-flex gap-2">
                        <button
                            @click="reload"
                            class="btn-modern btn-cancel-mode"
                        >
                            Batal
                        </button>
                        <button
                            @click="updateDetail"
                            class="btn-modern btn-save-mode"
                        >
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>

            <ul class="nav nav-pills-modern" id="myTab" role="tablist">
                <li class="nav-item">
                    <button
                        class="nav-link active"
                        id="detail-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#detail"
                        type="button"
                        role="tab"
                    >
                        Informasi Utama
                    </button>
                </li>
                <li class="nav-item">
                    <button
                        class="nav-link"
                        id="participant-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#peserta"
                        type="button"
                        role="tab"
                    >
                        Daftar Peserta
                    </button>
                </li>
                <li class="nav-item">
                    <button
                        class="nav-link"
                        id="winner-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#pemenang"
                        type="button"
                        role="tab"
                    >
                        Daftar Pemenang
                    </button>
                </li>
            </ul>
        </header>

        <div class="tab-content mt-4" id="myTabContent">
            <div class="tab-pane fade show active" id="detail" role="tabpanel">
                <div v-if="dataEvent.event" class="info-grid">
                    <div class="form-card shadow-sm">
                        <div v-if="!display" class="edit-overlay"></div>
                        <h6 class="fw-bold mb-4">Pengaturan Dasar</h6>

                        <div class="mb-4">
                            <label class="custom-label">Judul Event</label>
                            <input
                                v-model="eventTitle"
                                type="text"
                                class="form-control-modern"
                                :readonly="!display"
                            />
                        </div>

                        <div class="mb-4">
                            <label class="custom-label">Deskripsi</label>
                            <textarea
                                v-model="eventDescription"
                                class="form-control-modern"
                                rows="4"
                                :readonly="!display"
                            ></textarea>
                        </div>

                        <FormEditBG
                            :image="dataEvent.event.image_url"
                            :display="display"
                            v-model:updateBG="updateBG"
                        />
                    </div>

                    <div class="prize-card shadow-sm">
                        <h6 class="fw-bold mb-4">Hadiah & Inventori</h6>
                        <FormEditIMG
                            :display="display"
                            :dataPrizes="dataEvent.event.prizes"
                            v-model:updatePrize="updatePrize"
                            v-model:loadPrize="loadPrize"
                        />
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="peserta" role="tabpanel">
                <div class="table-card shadow-sm">
                    <div
                        class="d-flex justify-content-between align-items-center mb-4 px-2"
                    >
                        <h6 class="fw-bold m-0">Manajemen Peserta</h6>

                        <button
                            v-if="participantList.length > 0"
                            class="btn-export-modern"
                            @click="exportPdf(participantList)"
                        >
                            <IconFileTypePdf size="18" />
                            <span>Export PDF</span>
                        </button>
                    </div>

                    <div
                        v-if="participantList.length > 0"
                        class="modern-table-wrapper"
                    >
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Peserta</th>
                                    <th>Nik</th>
                                    <th>No HP</th>
                                    <th>Alamat</th>
                                    <th>Kupon</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(peserta, index) in participantList"
                                    :key="index"
                                >
                                    <td>{{ index + 1 }}</td>
                                    <td>{{ peserta.participant.fullname }}</td>
                                    <td>{{ peserta.participant.nik }}</td>
                                    <td>
                                        {{ peserta.participant.phone_number }}
                                    </td>
                                    <td>{{ peserta.participant.address }}</td>
                                    <td>{{ peserta.coupon_code }}</td>
                                    <td>
                                        <span class="d-block text-center">{{
                                            peserta.status
                                        }}</span>
                                        <div
                                            class="form-check form-switch d-flex justify-content-center"
                                        >
                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                :id="'switch-' + index"
                                                :checked="
                                                    peserta.status === 'active'
                                                "
                                                @change="updateStatus(index)"
                                            />
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-else class="empty-state-wrapper">
                        <div class="empty-icon-box">
                            <IconUserFilled
                                size="48"
                                class="text-muted opacity-25"
                            />
                        </div>
                        <h5>Belum Ada Peserta</h5>
                        <p>
                            Klik tombol launching di halaman daftar event untuk
                            mulai menerima pendaftaran.
                        </p>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="pemenang" role="tabpanel">
                <div class="table-card shadow-sm">
                    <div
                        class="d-flex justify-content-between align-items-center mb-4 px-2"
                    >
                        <h6 class="fw-bold m-0">Daftar Pemenang Beruntung</h6>

                        <button
                            v-if="winnerList.length > 0"
                            class="btn-export-modern"
                            @click="exportPdf(winnerList)"
                        >
                            <IconFileTypePdf size="18" />
                            <span>Export PDF</span>
                        </button>
                    </div>

                    <div
                        v-if="winnerList.length > 0"
                        class="modern-table-wrapper"
                    >
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Peserta</th>
                                    <th>Nik</th>
                                    <th>No HP</th>
                                    <th>Alamat</th>
                                    <th>Kupon</th>
                                    <th>Hadiah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(pemenang, index) in winnerList"
                                    :key="index"
                                >
                                    <td>{{ index + 1 }}</td>
                                    <td>{{ pemenang.name }}</td>
                                    <td>{{ pemenang.nik }}</td>
                                    <td>{{ pemenang.phone_number }}</td>
                                    <td>{{ pemenang.address }}</td>
                                    <td>{{ pemenang.coupon_code }}</td>
                                    <td>{{ pemenang.prize_name }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-else class="empty-state-wrapper">
                        <div class="empty-icon-box prize-theme">
                            <IconGiftFilled
                                size="48"
                                class="text-muted opacity-25"
                            />
                        </div>
                        <h5>Belum Ada Pemenang</h5>
                        <p>
                            Lakukan pengundian di halaman Pengundian untuk
                            menentukan pemenang event ini.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.detail-container {
    padding: 10px;
}

/* Tab Modern Styling */
.nav-pills-modern {
    display: flex;
    gap: 10px;
    background: #f1f5f9;
    padding: 6px;
    border-radius: 14px;
    width: fit-content;
    border: none;
}

.nav-pills-modern .nav-link {
    border: none;
    background: transparent;
    color: #64748b;
    font-weight: 600;
    padding: 8px 20px;
    border-radius: 10px;
    transition: all 0.3s;
}

.nav-pills-modern .nav-link.active {
    background: #ffffff;
    color: #0e8e77;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

/* Button & Actions */
.btn-modern {
    padding: 10px 24px;
    border-radius: 12px;
    font-weight: 700;
    font-size: 0.9rem;
    border: none;
    transition: all 0.2s;
}

.btn-edit-mode {
    background: #e0f2fe;
    color: #0369a1;
}
.btn-cancel-mode {
    background: #f1f5f9;
    color: #64748b;
}
.btn-save-mode {
    background: #0e8e77;
    color: white;
    box-shadow: 0 4px 12px rgba(14, 142, 119, 0.2);
}

.btn-export-modern {
    background: #fef2f2;
    color: #ef4444;
    border: 1px solid #fee2e2;
    padding: 8px 16px;
    border-radius: 10px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Cards & Layout */
.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}

.form-card,
.table-card,
.prize-card {
    background: white;
    border-radius: 20px;
    padding: 24px;
    position: relative;
    border: 1px solid #edf2f7;
}

.edit-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.3);
    z-index: 5;
    border-radius: 20px;
    cursor: not-allowed;
}

/* Modern Inputs */
.form-control-modern {
    width: 100%;
    padding: 12px 16px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
}

.form-control-modern:focus {
    outline: none;
    border-color: #0e8e77;
    background: white;
}

.custom-label {
    font-size: 0.8rem;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    margin-bottom: 8px;
    display: block;
}

/* Table Styling */
.modern-table-wrapper {
    overflow-x: auto;
}

.table thead th {
    background: #f8fafc;
    border: none;
    padding: 16px;
    color: #64748b;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.table tbody td {
    padding: 16px;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
}

.coupon-badge {
    background: #f1f5f9;
    padding: 4px 10px;
    border-radius: 6px;
    font-family: monospace;
    font-weight: 700;
    color: #0e8e77;
}

.status-pill {
    font-size: 0.65rem;
    font-weight: 800;
    text-transform: uppercase;
    padding: 2px 8px;
    border-radius: 20px;
}
.status-pill.active {
    background: #dcfce7;
    color: #166534;
}
.status-pill.inactive {
    background: #fee2e2;
    color: #991b1b;
}

.extra-small {
    font-size: 0.7rem;
}

/* Styling Empty State */
.empty-state-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 60px 20px;
    text-align: center;
}

.empty-icon-box {
    width: 100px;
    height: 100px;
    background: #f8fafc;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    border: 2px dashed #e2e8f0;
}

.empty-icon-box.prize-theme {
    background: #fffbeb; /* Kuning soft untuk hadiah */
    border-color: #fef3c7;
}

.empty-state-wrapper h5 {
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 8px;
}

.empty-state-wrapper p {
    color: #64748b;
    max-width: 400px;
    font-size: 0.9rem;
    line-height: 1.5;
}
</style>
