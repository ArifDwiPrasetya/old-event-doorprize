<script setup>
import { ref, watch, onBeforeUnmount, defineProps, defineEmits } from "vue";
import { IconX, IconPlus } from "@tabler/icons-vue";

const { image, display } = defineProps(["image", "display"]);
const emit = defineEmits(["update:updateBG"]);
const show = ref(false);
const previewDialog = ref(null);

const fileImage = ref(null);
const inputImage = ref(null);
let currentObjectUrl = null;

const handleFileChange = (e) => {
    const file = e.target.files[0];
    fileImage.value = file;
    emit("update:updateBG", fileImage.value);
    if (file) {
        // Hapus URL sebelumnya jika ada
        if (currentObjectUrl) {
            URL.revokeObjectURL(currentObjectUrl);
        }

        // Buat URL baru dan simpan
        currentObjectUrl = URL.createObjectURL(file);
        inputImage.value = currentObjectUrl;
    }
};

watch(show, (value) => {
    if (value) {
        previewDialog.value.showModal();
    } else {
        previewDialog.value.close();
    }
});

watch(
    () => display,
    (value) => {
        inputImage.value = null;
    },
);

const closeDialog = () => {
    show.value = false;
};

// Bersihkan URL blob saat komponen akan dihancurkan
onBeforeUnmount(() => {
    if (currentObjectUrl) {
        URL.revokeObjectURL(currentObjectUrl);
    }
});
</script>
<template>
    <div class="bg-editor-wrapper">
        <label class="section-label">Background Event</label>
        <p class="text-muted small mb-3">
            Rekomendasi resolusi: 1920 x 1080 pixel untuk hasil terbaik.
        </p>

        <div class="editor-container">
            <div class="image-card" :class="{ 'editing-mode': display }">
                <div class="image-overlay" v-if="display">
                    <div class="overlay-content">
                        <IconPlus size="32" stroke="2" />
                        <span>Ganti Background</span>
                    </div>
                </div>

                <img
                    class="preview-hero"
                    @click="show = true"
                    :src="inputImage || image"
                    alt="Background Event"
                />

                <input
                    v-if="display"
                    type="file"
                    class="hidden-input"
                    id="bgInput"
                    @change="handleFileChange"
                    accept="image/*"
                />
            </div>
        </div>

        <dialog ref="previewDialog" class="modern-dialog">
            <div class="dialog-content">
                <img
                    :src="inputImage || image"
                    class="full-preview-img shadow-lg"
                />
                <button class="btn-close-circle" @click="closeDialog">
                    <IconX size="24" />
                </button>
            </div>
        </dialog>
    </div>
</template>

<style scoped>
.bg-editor-wrapper {
    width: 100%;
}

.section-label {
    display: block;
    font-size: 0.8rem;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.editor-container {
    width: 100%;
    max-width: 600px;
}

/* Image Card Styling */
.image-card {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;
    border-radius: 20px;
    overflow: hidden;
    background: #f1f5f9;
    cursor: zoom-in;
    border: 1px solid #e2e8f0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.preview-hero {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Edit Mode Styling */
.editing-mode {
    border: 2px dashed #0e8e77;
    cursor: pointer;
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(14, 142, 119, 0.4);
    backdrop-filter: blur(2px);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    opacity: 0;
    transition: opacity 0.3s;
    z-index: 2;
}

.image-card:hover .image-overlay {
    opacity: 1;
}

.overlay-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    font-weight: 700;
}

.hidden-input {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
    z-index: 3;
}

/* Dialog Modernization */
.modern-dialog {
    border: none;
    background: transparent;
    padding: 0;
    max-width: 90vw;
    overflow: visible;
}

.modern-dialog::backdrop {
    background: rgba(15, 23, 42, 0.9);
    backdrop-filter: blur(8px);
}

.dialog-content {
    position: relative;
    display: flex;
    justify-content: center;
}

.full-preview-img {
    max-width: 100%;
    max-height: 80vh;
    border-radius: 16px;
    object-fit: contain;
}

.btn-close-circle {
    position: absolute;
    top: -50px;
    right: 0;
    background: white;
    border: none;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2);
    transition: transform 0.2s;
}

.btn-close-circle:hover {
    transform: rotate(90deg) scale(1.1);
}
</style>
