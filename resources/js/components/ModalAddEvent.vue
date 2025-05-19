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

// watch(
//     () => dataHadiah.value,
//     (newVal) => {
//         console.log("masuk", newVal);
//         if (Array.isArray(dataHadiah.value) && dataHadiah.value.length === 0) {
//             console.log("Array kosong");
//         } else {
//             console.log("Array isi");
//         }
//     },
//     { deep: true }
// );

// watch(
//     hadiahList,
//     () => {
//         updateFile();
//     },
//     { deep: true }
// );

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
        <div class="card-add">
            <span id="card-title">Add New Event</span>
            <div class="content">
                <div class="mb-3">
                    <input
                        v-model="dataTitle"
                        class="form-control"
                        type="text"
                        placeholder="Event Title"
                        aria-label="default input example"
                    />
                </div>
                <div class="mb-3">
                    <textarea
                        v-model="dataDescription"
                        class="form-control"
                        id="exampleFormControlTextarea1"
                        rows="2"
                        placeholder="Event Description"
                    ></textarea>
                </div>
                <div class="input-group mb-3">
                    <input
                        type="file"
                        class="form-control"
                        id="inputGroupFile04"
                        aria-describedby="inputGroupFileAddon04"
                        aria-label="Upload"
                        @change="(e) => handleFileChange(e, index)"
                        accept="image/*"
                    />
                    <button
                        class="btn btn-outline-success"
                        type="button"
                        id="inputGroupFileAddon04"
                        @click="showModal = true"
                    >
                        Preview Background
                    </button>
                </div>
                <FormImage />
            </div>
            <div class="btn-wrap">
                <button id="btn-close" @click="closeModal">Close</button>
                <button id="btn-submit" @click="sendData">Submit</button>
            </div>
        </div>
    </section>
</template>

<style scoped>
.modal-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    min-height: 120%;
    background-color: rgba(0, 0, 0, 0.77);
    z-index: 10;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    overflow-y: auto;
}

.card-add {
    width: 60%;
    background-color: white;
    border-radius: 1em;
    padding: 1em 2em;
    margin: 1% 0;
}

#card-title {
    color: rgb(3, 78, 73);
    font-weight: bolder;
    font-size: 1.5em;
}
.content {
    padding: 1em;
}

.btn-wrap {
    display: flex;
    justify-content: flex-end;
}

#btn-close {
    padding: 0.2em 1em;
    border-radius: 0.5em;
    border: none;
    color: #ebe6e6;
    font-weight: 500;
    margin-right: 1em;
    background-color: rgb(134, 11, 11);
    border: 1px solid transparent;
    border-style: groove;
}
#btn-close:hover {
    background-color: rgb(173, 9, 9);
    transform: scale(1.1);
    transition: transform 0.2s ease;
}
#btn-submit {
    padding: 0 1em;
    border-radius: 0.5em;
    border: none;
    color: #ebe6e6;
    font-weight: 500;
    margin-right: 1em;
    background-color: rgba(7, 7, 161);
    border: 1px solid transparent;
    border-style: groove;
}
#btn-submit:hover {
    background-color: rgb(10, 10, 204);
    transform: scale(1.1);
    transition: transform 0.2s ease;
}

#btn-submit:active {
    transform: scale(0.95);
}

/* =================== FADE TRANSITION ============== */
.fade-enter-from {
    opacity: 0;
    transform: translateY(-50px);
}
.fade-enter-to {
    opacity: 1;
    transform: translateY(0);
}
.fade-enter-active {
    transition: all 0.3s ease-out;
}
</style>
