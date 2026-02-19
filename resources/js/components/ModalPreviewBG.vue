<script setup>
import { ref, computed } from "vue";
import { defineEmits, defineProps } from "vue";
import { IconX } from "@tabler/icons-vue";

const { file } = defineProps(["file"]);
const emit = defineEmits(["closeModal"]);
const previewUrl = computed(() => (file ? URL.createObjectURL(file) : null));
const closeModal = () => {
    emit("closeModal");
};
</script>

<template>
    <section class="modal-preview-overlay">
        <div class="preview-container">
            <button class="btn-close-preview" @click="closeModal">
                <IconX />
            </button>
            <div class="image-wrapper shadow-lg">
                <img
                    v-if="previewUrl"
                    :src="previewUrl"
                    class="img-fluid rounded-4"
                />
                <div v-else class="no-image-state">
                    <img src="../assets/no-image.png" alt="No image" />
                    <p>Belum ada gambar terpilih</p>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.modal-preview-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background: rgba(0, 0, 0, 0.85);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px;
}

.preview-container {
    position: relative;
    max-width: 900px;
    width: 100%;
}

.btn-close-preview {
    position: absolute;
    top: 20px;
    right: 20px;
    background: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.image-wrapper {
    background: #1e293b;
    border-radius: 20px;
    overflow: hidden;
    display: flex;
    justify-content: center;
}

.no-image-state {
    padding: 100px;
    text-align: center;
    color: #94a3b8;
}
</style>
