<script setup>
import { onMounted, ref } from "vue";
import FormEditBG from "../components/FormEditBG.vue";
import FormEditIMG from "../components/FormEditIMG.vue";
import { useRoute } from "vue-router";
import axios from "axios";

const route = useRoute();
const eventId = parseInt(route.params.id);

const dataEvent = ref([]);
const pesertaList = ref([]);
const display = ref(false);
const updatePrize = ref([]);

onMounted(() => {
    fetchEvent();
});
const fetchEvent = async () => {
    try {
        const response = await axios.get(`/api/event-detail/${eventId}`);
        dataEvent.value = response.data;
        console.log(response.data);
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

const check = () => {
    // const checkUpdatePrize = updatePrize.value.some(
    //     (item) =>
    //         ((item.status === "new" || item.status === "old") &&
    //             (item.new_image || item.default_image) &&
    //             item.nama.trim() !== "" &&
    //             item.kuota !== "") ||
    //         item.kuota !== 0
    // );
    if (
        !updatePrize.value.some(
            (item) => item.status === "new" || item.status === "old"
        ) ||
        (updatePrize.value.new_image === null &&
            updatePrize.value.default_image === null) ||
        updatePrize.value.nama.trim() === "" ||
        updatePrize.value.kuota === "" ||
        updatePrize.value.kuota !== 0
    ) {
        iziToast.error({
            title: "Error",
            message: "Data Hadiah Tidak Boleh Kosong!",
            position: "topRight",
        });
        return;
    }
    console.log(updatePrize.value);
};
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
                            @click="display = !display"
                        >
                            Batal
                        </button>
                        <button
                            @click="check"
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
                                type="email"
                                class="form-control"
                                id="exampleFormControlInput1"
                                :value="dataEvent.event.title"
                            />
                        </div>
                        <div class="mb-3">
                            <label
                                for="exampleFormControlTextarea1"
                                class="form-label"
                                >Event Description</label
                            >
                            <textarea
                                class="form-control"
                                id="exampleFormControlTextarea1"
                                rows="2"
                                >{{ dataEvent.event.description }}</textarea
                            >
                        </div>
                        <FormEditBG
                            :image="dataEvent.event.image_url"
                            :display="display"
                        />
                    </div>
                    <span class="form-label d-block ms-5 mb-3"
                        >Hadiah Event</span
                    >
                    <FormEditIMG
                        :display="display"
                        :dataPrizes="dataEvent.event.prizes"
                        v-model:updatePrize="updatePrize"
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

                    <div class="table-container">
                        <div class="row table-header grid-table">
                            <div class="col-1">No</div>
                            <div class="col-3">Nama Peserta</div>
                            <div class="col-2">Nik</div>
                            <div class="col-2">No HP</div>
                            <div class="col-3">Alamat</div>
                            <div class="col-1">Kupon</div>
                        </div>
                        <div
                            class="row table-row grid-table"
                            v-for="(peserta, index) in pesertaList"
                            :key="index"
                        >
                            <div class="col-1">{{ index + 1 }}</div>
                            <div class="col-3">{{ peserta.nama }}</div>
                            <div class="col-2">{{ peserta.nik }}</div>
                            <div class="col-2">{{ peserta.hp }}</div>
                            <div class="col-3">{{ peserta.alamat }}</div>
                            <div class="col-1">xxxxxxxx</div>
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

                    <div class="table-container">
                        <div class="row table-header grid-table">
                            <div class="col-1">No</div>
                            <div class="col-2">Nama Peserta</div>
                            <div class="col-2">Nik</div>
                            <div class="col-2">No HP</div>
                            <div class="col-3">Alamat</div>
                            <div class="col-1">Kupon</div>
                            <div class="col-1">Haidah</div>
                        </div>
                        <div
                            class="row table-row grid-table"
                            v-for="(peserta, index) in pesertaList"
                            :key="index"
                        >
                            <div class="col-1">{{ index + 1 }}</div>
                            <div class="col-2">{{ peserta.nama }}</div>
                            <div class="col-2">{{ peserta.nik }}</div>
                            <div class="col-2">{{ peserta.hp }}</div>
                            <div class="col-3">{{ peserta.alamat }}</div>
                            <div class="col-1">xxxxxxxx</div>
                            <div class="col-1">Motor</div>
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
    padding: 0.75em 1em;
    align-items: center;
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
    color: #333;
}
</style>
