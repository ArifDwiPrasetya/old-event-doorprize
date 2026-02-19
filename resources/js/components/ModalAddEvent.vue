<script setup>
import { ref, watch } from "vue";
import { defineEmits } from "vue";
import FormImage from "./FormImage.vue";
import ModalPreviewBG from "./ModalPreviewBG.vue";
const emit = defineEmits(["closeModal", "dataEvent"]);

const closeModal = () => {
    emit("closeModal");
};

const image = ref(null); //Image Background

const handleFileChange = (e, index) => {
    const file = e.target.files[0];
    image.value = file;
};

const showModal = ref(false);

const dataTitle = ref("");
const dataDescription = ref("");

const sendData = () => {
    if (dataTitle.value.trim() !== "" && dataDescription.value.trim() !== "")
        emit("dataEvent", {
            title: dataTitle.value,
            description: dataDescription.value,
            image: image.value,
        });
    else {
        console.log("data kosong");
        iziToast.error({
            title: "Error",
            message: "Title dan Deskripsi wajib anda isi!",
            position: "topRight",
        });
    }
};
</script>
<template>
    <section class="modal-bg">
        <Transition name="fade">
            <ModalPreviewBG
                v-if="showModal"
                @closeModal="showModal = false"
                :file="image"
            />
        </Transition>

        <div class="card-add-modern">
            <div class="modal-header-custom">
                <h4 class="m-0 fw-bold text-dark">Buat Event Baru</h4>
                <p class="text-muted small m-0">
                    Isi detail event dan daftar hadiah di bawah ini
                </p>
            </div>

            <div class="modal-body-custom">
                <div class="form-section">
                    <label class="section-label">Informasi Event</label>
                    <div class="mb-3">
                        <input
                            v-model="dataTitle"
                            class="form-control-modern"
                            type="text"
                            placeholder="Judul Event (contoh: Gebyar Undian Ramadhan)"
                        />
                    </div>
                    <div class="mb-3">
                        <textarea
                            v-model="dataDescription"
                            class="form-control-modern"
                            rows="2"
                            placeholder="Deskripsi singkat mengenai event..."
                        ></textarea>
                    </div>
                </div>

                <div class="form-section">
                    <label class="section-label">Background Event</label>
                    <div class="input-group-modern">
                        <input
                            type="file"
                            class="file-input-custom"
                            id="bgFile"
                            @change="(e) => handleFileChange(e)"
                            accept="image/*"
                        />
                        <button
                            class="btn-preview-bg"
                            type="button"
                            @click="showModal = true"
                        >
                            Lihat Preview
                        </button>
                    </div>
                </div>

                <div class="form-section">
                    <label class="section-label">Daftar Hadiah</label>
                    <FormImage />
                </div>
            </div>

            <div class="modal-footer-custom">
                <button class="btn-cancel" @click="closeModal">Batal</button>
                <button class="btn-save" @click="sendData">Simpan Event</button>
            </div>
        </div>
    </section>
</template>

<style scoped>
.modal-bg {
    position: fixed; /* Berubah jadi fixed agar menutupi layar sempurna */
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background-color: rgba(
        15,
        23,
        42,
        0.6
    ); /* Slate color dengan transparansi */
    backdrop-filter: blur(4px); /* Efek blur background */
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
}

.card-add-modern {
    width: 90%;
    max-width: 800px;
    max-height: 90vh;
    background: #ffffff;
    border-radius: 24px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.modal-header-custom {
    padding: 24px 32px;
    border-bottom: 1px solid #f1f5f9;
}

.modal-body-custom {
    padding: 24px 32px;
    overflow-y: auto;
}

.form-section {
    margin-bottom: 24px;
}

.section-label {
    display: block;
    font-size: 0.85rem;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 12px;
}

.form-control-modern {
    width: 100%;
    padding: 12px 16px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    transition: all 0.2s;
}

.form-control-modern:focus {
    outline: none;
    border-color: #0e8e77;
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(14, 142, 119, 0.1);
}

.input-group-modern {
    display: flex;
    gap: 10px;
}

.file-input-custom {
    flex-grow: 1;
    padding: 8px;
    background: #f1f5f9;
    border-radius: 12px;
    font-size: 0.9rem;
}

.btn-preview-bg {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    padding: 8px 16px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.85rem;
    color: #475569;
}

.modal-footer-custom {
    padding: 20px 32px;
    background: #f8fafc;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
}

.btn-cancel {
    background: transparent;
    border: none;
    color: #64748b;
    font-weight: 600;
    padding: 10px 20px;
}

.btn-save {
    background: #0e8e77;
    color: white;
    border: none;
    padding: 10px 24px;
    border-radius: 12px;
    font-weight: 700;
    box-shadow: 0 4px 12px rgba(14, 142, 119, 0.2);
    transition: transform 0.2s;
}

.btn-save:hover {
    transform: scale(1.02);
}
</style>
