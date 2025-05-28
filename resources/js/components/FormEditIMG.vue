<script setup>
import { ref, watch, defineProps, defineEmits, onMounted } from "vue";
import { IconPlus, IconMinus } from "@tabler/icons-vue";

const emit = defineEmits(["update:updatePrize", "update:loadPrize"]);

const props = defineProps({
    display: Boolean,
    loadPrize: Boolean,
    dataPrizes: Object,
});

onMounted(() => {
    joinData();
});
const hadiahList = ref([]);

const joinData = () => {
    props.dataPrizes.forEach((data) => {
        hadiahList.value.push({
            id: data.id,
            nama: data.prize_name,
            new_image: null,
            preview: "",
            kuota: data.quantity,
            status: "old",
            default_image: data.image_url,
        });
    });
};

const addRow = () => {
    hadiahList.value.push({
        id: Date.now() + Math.random(),
        nama: "",
        new_image: null,
        preview: "",
        kuota: "",
        status: "new",
        default_image: null,
    });
};

const removeRow = (index) => {
    if (hadiahList.value.length === 1) {
        iziToast.error({
            title: "Error",
            message: "Data Hadiah Tidak Boleh Kosong!",
            position: "topRight",
        });
        return;
    }
    if (hadiahList.value[index].status === "new")
        hadiahList.value.splice(index, 1);
    else if (hadiahList.value[index].status === "old")
        hadiahList.value[index].status = "deleted";
    console.log(hadiahList.value);
};

const handleFileChange = (e, index) => {
    const file = e.target.files[0];
    hadiahList.value[index].new_image = file;
    hadiahList.value[index].preview = URL.createObjectURL(file);
    console.log("masuk gambar");
};

// Fungsi untuk filter dan kirim data valid ke parent
function sendPrize() {
    const validHadiah = hadiahList.value;
    emit("update:updatePrize", validHadiah);
}

// Watcher dengan `deep: true` untuk mendeteksi perubahan apapun
watch(
    hadiahList,
    () => {
        sendPrize();
    },
    { deep: true }
);

watch(
    () => props.loadPrize,
    (value) => {
        if (value === true) {
            hadiahList.value = [];
            joinData();
            console.log("load");
            // console.log(props.dataPrizes);
            console.log(hadiahList.value);
            emit("update:loadPrize", false);
        }
    }
);

// watch(
//   () => props.image,
//   (newVal, oldVal) => {
//     console.log('Image berubah dari', oldVal, 'menjadi', newVal)
//   }
// )
</script>

<template>
    <div class="form-wrap">
        <div class="hadiah-form">
            <TransitionGroup name="list" tag="div">
                <div v-for="(hadiah, index) in hadiahList" :key="hadiah.id">
                    <div v-if="hadiah.status !== 'deleted'" class="input-row">
                        <div class="image-preview">
                            <label class="image-label">
                                <input
                                    type="file"
                                    class="d-none"
                                    @change="(e) => handleFileChange(e, index)"
                                    accept="image/*"
                                />
                                <img
                                    v-if="hadiah.preview"
                                    :src="hadiah.preview"
                                    class="preview-img"
                                />
                                <img
                                    v-else-if="hadiah.default_image"
                                    :src="hadiah.default_image"
                                    class="preview-img"
                                    alt="placeholder"
                                />
                                <img
                                    v-else
                                    src="../assets/camera-icon.png"
                                    class="preview-img"
                                    alt="placeholder"
                                />
                            </label>
                        </div>

                        <div class="form-floating">
                            <input
                                type="text"
                                class="form-control form-control-sm"
                                v-model="hadiah.nama"
                                placeholder="Nama Hadiah"
                            />
                            <label>Nama Hadiah</label>
                        </div>
                        <div class="form-floating">
                            <input
                                type="number"
                                class="form-control"
                                min="0"
                                v-model="hadiah.kuota"
                                placeholder="Kuota"
                            />
                            <label>Kuota</label>
                        </div>

                        <button
                            v-if="display"
                            class="button btn-remove"
                            @click="removeRow(index)"
                        >
                            <IconMinus size="25" color="white" />
                        </button>
                    </div>
                </div>
            </TransitionGroup>
        </div>

        <div>
            <button v-if="display" class="button btn-add" @click="addRow">
                <IconPlus size="24" />
            </button>
        </div>
    </div>
</template>

<style scoped>
.form-wrap {
    width: 100%;
    display: flex;
    align-items: flex-start;
}
.hadiah-form {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative; /* Diperlukan untuk posisi animasi */
}
.input-row {
    display: flex;
    align-items: center;
    gap: 0.5em;
    margin: 0.5em 0;
    border: 2px dotted gray;
    padding: 0.5em;
    border-radius: 0.5em;
}

input[type="text"],
input[type="number"] {
    padding: 0.5em;
    border-radius: 0.5em;
    border: 1px solid #444;
}

.image-preview {
    width: 70px;
    height: 50px;
    overflow: hidden;
}
.image-label {
    cursor: pointer;
}
.preview-img {
    width: 70px;
    height: 50px;
    object-fit: cover;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.button {
    display: flex;
    justify-content: center;
    align-items: center;
    border: none;
    padding: 0.3em 0.3em;
    cursor: pointer;
    border-radius: 50%;
}
.btn-remove {
    background-color: rgb(166, 17, 17);
    border: 1px solid transparent;
    border-style: groove;
}
.btn-add {
    background-color: green;
    color: white;
    margin-top: 30px;
    margin-left: 50px;
    border: 1px solid transparent;
    border-style: groove;
}

.button:hover {
    transform: scale(1.1);
    transition: transform 0.2s ease;
}
.btn-add:active {
    transform: scale(0.9);
}

/* Transisi animasi */
.list-enter-from {
    opacity: 0.6;
    transform: scale(0.6);
}
.list-enter-to {
    opacity: 1;
    transform: scale(1);
}
.list-enter-active {
    transition: all 0.5s ease;
}
.list-leave-from {
    opacity: 1;
    transform: scale(1);
}
.list-leave-to {
    opacity: 0;
    transform: scale(0);
}
.list-leave-active {
    transition: all 0.5s ease;
    position: absolute;
}
.list-move {
    transition: all 0.5s ease;
}
</style>
