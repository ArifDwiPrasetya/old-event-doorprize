<script setup>
import { ref, watch, onBeforeUnmount, defineProps, defineEmits } from "vue";
import { IconX } from "@tabler/icons-vue";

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
    }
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
    <div>
        <div class="form-bg">
            <div class="wrap-content">
                <span class="d-block mb-3"
                    >Background Event (1920 x 1080 pixel)</span
                >
                <img
                    v-if="display"
                    class="background-image"
                    @click="show = true"
                    :src="inputImage || image"
                    style="width: 90%"
                    alt="Background Image"
                />
                <img
                    v-else
                    class="background-image"
                    @click="show = true"
                    :src="inputImage || image"
                    style="width: 45%"
                    alt="Background Image"
                />
            </div>

            <div v-if="display" class="wrap-content">
                <span class="d-block mb-4">Ganti Background</span>
                <input
                    type="file"
                    class="form-control"
                    id="inputGroupFile04"
                    aria-describedby="inputGroupFileAddon04"
                    aria-label="Upload"
                    @change="(e) => handleFileChange(e, index)"
                    accept="image/*"
                />
            </div>
        </div>
        <dialog ref="previewDialog">
            <div class="wrap">
                <img
                    class="image-preview"
                    :src="inputImage || image"
                    alt="Preview"
                />
                <button class="close-btn" @click="closeDialog">
                    <IconX />
                </button>
            </div>
        </dialog>
    </div>
</template>

<style scoped>
.form-bg {
    display: flex;
    gap: 1em;
    align-items: center;
}
dialog::backdrop {
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(2px);
}

dialog {
    border: none;
    padding: 0;
    background-color: rgba(0, 0, 0, 0);
}

.wrap {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    gap: 1em;
}

.wrap-content {
    width: 100%;
}
.background-image {
    border-radius: 1em;
    /* width: 90%; */
    cursor: pointer;
}

.image-preview {
    max-width: 60%;
}

span {
    font-weight: 600;
    color: rgb(81, 80, 80);
}
.close-btn {
    background: rgba(255, 255, 255, 0.3);
    border: none;
    border-radius: 10%;
    color: white;
    font-weight: bolder;
}
</style>
