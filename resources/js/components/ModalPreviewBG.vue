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
    <section class="modal-preview">
        <button class="close-btn" @click="closeModal"><IconX /></button>
        <div class="cover">
            <img v-if="previewUrl" :src="previewUrl" class="preview-img" />
            <img
                v-else
                src="../assets/no-image.png"
                class="preview-img"
                alt="placeholder"
            />
        </div>
    </section>
</template>

<style scoped>
.modal-preview {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    min-height: 120%;
    background-color: rgb(0, 0, 0);
    z-index: 12;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cover {
    max-width: 70%;
    object-fit: cover;
    display: flex;
}
img {
    width: 100%;
}

.close-btn {
    position: absolute;
    top: 16px;
    right: 16px;
    background: rgba(255, 255, 255, 0.1);
    border: none;
    border-radius: 50%;
    padding: 8px;
    cursor: pointer;
    color: white;
    transition: background 0.2s ease;
}

.close-btn:hover {
    background: rgba(255, 255, 255, 0.3);
}
</style>
