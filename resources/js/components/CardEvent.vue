<script setup>
import {
    IconTrash,
    IconUserFilled,
    IconGiftFilled,
    IconCalendarWeekFilled,
} from "@tabler/icons-vue";
import { useRouter } from "vue-router";

import { defineProps, defineEmits, ref } from "vue";

const emit = defineEmits(["updateStatus", "delete"]);

const { dataEvent: event } = defineProps(["dataEvent"]);
const router = useRouter();
async function toDetail() {
    router.push(`/event/detail/${event.id}`);
}

const updateStatus = () => {
    emit("updateStatus", {
        id: event.id,
        status: event.status,
    });
};

const deleteEvent = () => {
    emit("delete", event.id);
};

function confirmDelete(callback) {
    iziToast.show({
        timeout: 20000,
        close: false,
        overlay: true,
        displayMode: "once",
        id: "question",
        zindex: 999,
        title: "Yakin ?",
        titleSize: "1.5em",
        message: `Anda akan menghapus Event ${event.title} `,
        messageSize: "1em",
        position: "center",
        backgroundColor: "#F4B183",
        buttons: [
            [
                "<button><b>YA</b></button>",
                function (instance, toast) {
                    instance.hide(
                        { transitionOut: "fadeOut" },
                        toast,
                        "button",
                    );
                    callback();
                },
                true,
            ],
            [
                "<button>TIDAK</button>",
                function (instance, toast) {
                    instance.hide(
                        { transitionOut: "fadeOut" },
                        toast,
                        "button",
                    );
                },
            ],
        ],
    });
}
</script>

<template>
    <div class="card">
        <div class="btn-wrap">
            <button
                v-if="event.status === 'pending'"
                class="btn-status pending"
                @click="updateStatus"
            >
                Launching
            </button>
            <button
                v-else-if="event.status === 'onGoing'"
                class="btn-status onGoing"
                @click="updateStatus"
            >
                End Event
            </button>
            <button v-else class="btn-status ended">Event Has Ended</button>

            <button
                v-if="event.status !== 'onGoing'"
                class="btn-trash"
                @click="confirmDelete(deleteEvent)"
            >
                <IconTrash size="24" stroke="1.5" color="whitesmoke" />
            </button>
        </div>
        <img :src="event.image_url" alt="background event" />
        <div class="card-content">
            <span id="title" @click="toDetail">&nbsp;{{ event.title }}</span>
            <span id="info">
                <IconUserFilled size="20" stroke="1.5" />
                {{ event.registrations.length }} Peserta &nbsp;|&nbsp;
                <IconGiftFilled size="20" stroke="1.5" />
                {{ event.prizes.length }} Jenis Hadiah
            </span>
            <span id="info" class="mt-2">
                <IconCalendarWeekFilled size="20" stroke="1.5" />
                Dibuat :
                {{
                    new Date(event.created_at).toLocaleDateString("id-ID", {
                        day: "numeric",
                        month: "long",
                        year: "numeric",
                    })
                }}
            </span>
        </div>
    </div>
</template>

<style scoped>
.card {
    width: 100%;
    border-radius: 0.75rem;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    background-color: #ffffff;
    overflow: hidden;
    margin: 0.5em auto;
    position: relative;
    transition: transform 0.2s ease;
}

.card:hover {
    transform: translateY(-3px);
}

.btn-wrap {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5em 1em;
    position: absolute;
    top: 0.5em;
    left: 0;
    width: 100%;
    z-index: 1;
}

.btn-status {
    color: white;
    font-size: 0.8em;
    padding: 0.3em 0.8em;
    border-radius: 0.4em;
    border: none;
    font-weight: 600;
    cursor: pointer;
}
.pending {
    background-color: rgba(172, 255, 47, 0.491);
    border: 1px solid greenyellow;
}
.pending:hover {
    background-color: rgba(172, 255, 47, 0.776);
}
.onGoing {
    background-color: rgba(255, 92, 47, 0.685);
    border: 1px solid rgb(228, 43, 10);
}
.onGoing:hover {
    background-color: rgba(255, 92, 47, 0.874);
}
.ended {
    background-color: rgba(100, 101, 99, 0.9);
    border: 1px solid rgb(203, 206, 199);
    cursor: default;
}
.btn-trash {
    background-color: rgba(188, 23, 23, 0.8);
    border: none;
    border-radius: 50%;
    padding: 0.4em;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}
.btn-trash:hover {
    background-color: rgba(238, 57, 7, 0.8);
}

img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-top-left-radius: 0.75rem;
    border-top-right-radius: 0.75rem;
}

.card-content {
    display: flex;
    flex-direction: column;
    padding: 1em;
    padding-top: 0.5em;
}

#title {
    font-weight: bold;
    font-size: 1.1em;
    margin-bottom: 0.3em;
}
#title:hover {
    cursor: pointer;
}
#info {
    font-size: 0.85em;
    font-weight: 600;
    color: #555;
    display: flex;
    align-items: center;
    gap: 0.4em;
}
#info:hover {
    cursor: default;
}

@media (min-width: 1440px) {
    .card {
        height: 350px;
    }
    img {
        height: 200px;
    }
    #title {
        font-size: 1.8em;
        margin: 0.5em;
    }
    #info {
        font-size: 1em;
        margin: 0 1.5em;
    }
}
</style>
