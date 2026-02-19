<script setup>
import { ref, watch, defineProps, defineEmits, onMounted } from "vue";
import { IconPlus, IconMinus, IconPencil } from "@tabler/icons-vue";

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
    { deep: true },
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
    },
);

// watch(
//   () => props.image,
//   (newVal, oldVal) => {
//     console.log('Image berubah dari', oldVal, 'menjadi', newVal)
//   }
// )
</script>
<template>
    <div class="prize-edit-manager">
        <div class="prize-container">
            <TransitionGroup name="list" tag="div">
                <div v-for="(hadiah, index) in hadiahList" :key="hadiah.id">
                    <div
                        v-if="hadiah.status !== 'deleted'"
                        class="prize-item-modern"
                    >
                        <div class="prize-image-box">
                            <label
                                class="image-upload-label"
                                :class="{ 'disabled-label': !display }"
                            >
                                <input
                                    type="file"
                                    class="d-none"
                                    :disabled="!display"
                                    @change="(e) => handleFileChange(e, index)"
                                    accept="image/*"
                                />
                                <div class="image-wrapper shadow-sm">
                                    <img
                                        v-if="hadiah.preview"
                                        :src="hadiah.preview"
                                        class="img-prize"
                                    />
                                    <img
                                        v-else-if="hadiah.default_image"
                                        :src="hadiah.default_image"
                                        class="img-prize"
                                    />
                                    <div v-else class="img-placeholder">
                                        <IconPlus size="20" color="#94a3b8" />
                                    </div>
                                    <div
                                        v-if="display"
                                        class="edit-badge pencil-theme"
                                    >
                                        <IconPencil
                                            size="12"
                                            stroke="2.5"
                                            color="white"
                                        />
                                    </div>
                                </div>
                            </label>
                        </div>

                        <div class="prize-details">
                            <div class="input-modern-group">
                                <span class="input-hint">Nama Hadiah</span>
                                <input
                                    type="text"
                                    class="input-modern"
                                    v-model="hadiah.nama"
                                    :readonly="!display"
                                    placeholder="Masukkan nama hadiah"
                                />
                            </div>
                            <div class="input-modern-group qty">
                                <span class="input-hint">Stok/Kuota</span>
                                <input
                                    type="number"
                                    class="input-modern"
                                    v-model="hadiah.kuota"
                                    :readonly="!display"
                                    min="0"
                                />
                            </div>
                        </div>

                        <div v-if="display" class="prize-actions">
                            <button
                                class="btn-remove-modern"
                                @click="removeRow(index)"
                            >
                                <IconMinus size="18" />
                            </button>
                        </div>
                    </div>
                </div>
            </TransitionGroup>
        </div>

        <button v-if="display" class="btn-add-dashed mt-3" @click="addRow">
            <IconPlus size="20" />
            <span>Tambah Hadiah Baru</span>
        </button>
    </div>
</template>

<style scoped>
.prize-edit-manager {
    width: 100%;
    padding: 10px;
}

.prize-item-modern {
    display: flex;
    align-items: center;
    gap: 20px;
    background: #ffffff;
    border: 1px solid #f1f5f9;
    padding: 12px 16px;
    border-radius: 16px;
    margin-bottom: 12px;
    transition: all 0.3s ease;
}

.prize-item-modern:hover {
    border-color: #e2e8f0;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
}

/* Image Styling */
.image-upload-label {
    cursor: pointer;
    position: relative;
}

.disabled-label {
    cursor: default;
}

.image-wrapper {
    width: 64px;
    height: 64px;
    border-radius: 12px;
    background: #f8fafc;
    border: 2px solid #ffffff;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.img-prize {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.edit-badge.pencil-theme {
    position: absolute;
    bottom: -4px;
    right: -4px;
    background: #f59e0b; /* Warna amber/orange yang identik dengan tombol edit */
    border-radius: 6px; /* Kotak dengan sudut melengkung (squircle) agar lebih modern */
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid white;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.image-upload-label:hover .edit-badge.pencil-theme {
    transform: scale(1.1);
    background: #d97706;
    transition: all 0.2s ease;
}

/* Inputs Styling */
.prize-details {
    display: flex;
    flex-grow: 1;
    gap: 15px;
}

.input-modern-group {
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.input-modern-group.qty {
    flex-grow: 0;
    width: 100px;
}

.input-hint {
    font-size: 0.7rem;
    font-weight: 700;
    color: #94a3b8;
    text-transform: uppercase;
    margin-bottom: 4px;
    margin-left: 4px;
}

.input-modern {
    background: #f1f5f9;
    border: 1px solid transparent;
    border-radius: 10px;
    padding: 8px 12px;
    font-size: 0.9rem;
    font-weight: 600;
    color: #1e293b;
    transition: all 0.2s;
}

.input-modern:focus {
    outline: none;
    background: white;
    border-color: #0e8e77;
    box-shadow: 0 0 0 3px rgba(14, 142, 119, 0.1);
}

.input-modern[readonly] {
    background: transparent;
    border-color: transparent;
    padding-left: 4px;
}

/* Actions */
.btn-remove-modern {
    background: #fee2e2;
    color: #ef4444;
    border: none;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.btn-remove-modern:hover {
    background: #ef4444;
    color: white;
}

.btn-add-dashed {
    width: 100%;
    padding: 14px;
    border: 2px dashed #cbd5e1;
    background: transparent;
    border-radius: 16px;
    color: #64748b;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.2s;
}

.btn-add-dashed:hover {
    border-color: #0e8e77;
    color: #0e8e77;
    background: rgba(14, 142, 119, 0.05);
}

/* Transition Group Animations */
.list-enter-active,
.list-leave-active {
    transition: all 0.4s ease;
}
.list-enter-from,
.list-leave-to {
    opacity: 0;
    transform: translateX(30px);
}
</style>
