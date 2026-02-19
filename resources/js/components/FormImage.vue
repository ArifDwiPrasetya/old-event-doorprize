<script setup>
import { ref, watch } from "vue";
import { IconPlus, IconMinus } from "@tabler/icons-vue";
import { usePrizeData } from "../stores/addPrize";

const prizeStore = usePrizeData();

const hadiahList = ref([
    { id: Date.now(), image: null, preview: "", nama: "", kuota: "" },
]);

const addRow = () => {
    hadiahList.value.push({
        id: Date.now() + Math.random(),
        image: null,
        preview: "",
        nama: "",
        kuota: "",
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
    hadiahList.value.splice(index, 1);
};

const handleFileChange = (e, index) => {
    const file = e.target.files[0];
    hadiahList.value[index].image = file;
    hadiahList.value[index].preview = URL.createObjectURL(file);
};

// Fungsi untuk filter dan kirim data valid ke parent
function updateFile() {
    const validHadiah = hadiahList.value.filter(
        (item) => item.image && item.nama.trim() !== "" && item.kuota !== "",
    );
    if (validHadiah.length !== 0) {
        prizeStore.resetPrize();
        prizeStore.addPrize(validHadiah);
        // console.log(prizeStore.prizes);
    }
}

// Watcher dengan `deep: true` untuk mendeteksi perubahan apapun
watch(
    hadiahList,
    () => {
        updateFile();
    },
    { deep: true },
);
</script>
<template>
    <div class="prize-manager">
        <TransitionGroup name="list" tag="div" class="prize-list">
            <div
                v-for="(hadiah, index) in hadiahList"
                :key="hadiah.id"
                class="prize-row-modern"
            >
                <div class="prize-image-upload">
                    <label class="prize-image-label">
                        <input
                            type="file"
                            class="d-none"
                            @change="(e) => handleFileChange(e, index)"
                            accept="image/*"
                        />
                        <div class="image-inner shadow-sm">
                            <img v-if="hadiah.preview" :src="hadiah.preview" />
                            <div v-else class="placeholder-icon">
                                <IconPlus size="20" color="#94a3b8" />
                            </div>
                        </div>
                    </label>
                </div>

                <div class="prize-inputs">
                    <input
                        type="text"
                        v-model="hadiah.nama"
                        placeholder="Nama Hadiah"
                        class="prize-input"
                    />
                    <div class="qty-wrapper">
                        <input
                            type="number"
                            v-model="hadiah.kuota"
                            placeholder="Qty"
                            class="prize-input qty"
                        />
                    </div>
                </div>

                <button class="btn-remove-prize" @click="removeRow(index)">
                    <IconMinus size="18" />
                </button>
            </div>
        </TransitionGroup>

        <button class="btn-add-prize-dashed" @click="addRow">
            <IconPlus size="18" />
            <span>Tambah Baris Hadiah</span>
        </button>
    </div>
</template>

<style scoped>
.prize-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 16px;
}

.prize-row-modern {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 12px;
    background: #f8fafc;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
}

.prize-image-label {
    cursor: pointer;
}

.image-inner {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 2px dashed #cbd5e1;
}

.image-inner img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.prize-inputs {
    display: flex;
    flex-grow: 1;
    gap: 12px;
}

.prize-input {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    padding: 8px 12px;
    border-radius: 10px;
    font-size: 0.9rem;
    width: 100%;
}

.prize-input.qty {
    width: 80px;
}

.btn-remove-prize {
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

.btn-remove-prize:hover {
    background: #ef4444;
    color: white;
}

.btn-add-prize-dashed {
    width: 100%;
    padding: 12px;
    border: 2px dashed #cbd5e1;
    background: transparent;
    border-radius: 16px;
    color: #64748b;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s;
}

.btn-add-prize-dashed:hover {
    border-color: #0e8e77;
    color: #0e8e77;
    background: rgba(14, 142, 119, 0.05);
}

/* Animations remain the same as your code but feel smoother on these shapes */
</style>
