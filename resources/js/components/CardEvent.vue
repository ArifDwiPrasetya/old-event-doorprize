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
console.log(event);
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
    <div class="event-card-modern" :class="event.status">
        <div class="image-container">
            <div class="card-badges">
                <span class="status-badge" :class="event.status">
                    {{ event.status === "onGoing" ? "Active" : event.status }}
                </span>
            </div>

            <div class="action-overlay">
                <button
                    v-if="event.status !== 'onGoing'"
                    class="btn-icon-glass delete"
                    @click="confirmDelete(deleteEvent)"
                >
                    <IconTrash size="18" />
                </button>
            </div>

            <img
                :src="event.image_url"
                alt="background event"
                class="card-img-top"
            />
        </div>

        <div class="card-body">
            <h6 class="event-title" @click="toDetail">{{ event.title }}</h6>

            <div class="stats-row">
                <div class="stat-item">
                    <IconUserFilled size="14" class="text-primary-teal" />
                    <span>{{ event.registrations.length }} Peserta</span>
                </div>
                <div class="stat-item">
                    <IconGiftFilled size="14" class="text-primary-teal" />
                    <span>{{ event.prizes.length }} Hadiah</span>
                </div>
            </div>

            <hr class="divider" />

            <div class="d-flex justify-content-between align-items-center">
                <div class="date-info">
                    <IconCalendarWeekFilled size="14" />
                    <span>{{
                        new Date(event.created_at).toLocaleDateString("id-ID", {
                            day: "numeric",
                            month: "short",
                        })
                    }}</span>
                </div>

                <button
                    v-if="event.status === 'pending'"
                    class="btn-action-primary"
                    @click="updateStatus"
                >
                    Launch
                </button>
                <button
                    v-else-if="event.status === 'onGoing'"
                    class="btn-action-danger"
                    @click="updateStatus"
                >
                    Selesaikan
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
.event-card-modern {
    background: #ffffff;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid #f1f5f9;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.event-card-modern:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 24px -10px rgba(0, 0, 0, 0.1);
}

.image-container {
    position: relative;
    height: 140px;
    overflow: hidden;
}

.card-img-top {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}

.event-card-modern:hover .card-img-top {
    transform: scale(1.1);
}

.card-badges {
    position: absolute;
    top: 12px;
    left: 12px;
    z-index: 2;
}

.status-badge {
    padding: 4px 12px;
    border-radius: 8px;
    font-size: 0.65rem;
    font-weight: 800;
    text-transform: uppercase;
    backdrop-filter: blur(4px);
}

.status-badge.pending {
    background: rgba(245, 158, 11, 0.9);
    color: white;
}
.status-badge.onGoing {
    background: rgba(16, 185, 129, 0.9);
    color: white;
}
.status-badge.ended {
    background: rgba(100, 116, 139, 0.9);
    color: white;
}

.action-overlay {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 2;
}

.btn-icon-glass {
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: black;
    width: 32px;
    height: 32px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.btn-icon-glass.delete:hover {
    background: #ef4444;
    border-color: #ef4444;
    color: white;
}

.card-body {
    padding: 16px;
}

.event-title {
    font-weight: 700;
    font-size: 1rem;
    color: #1e293b;
    margin-bottom: 12px;
    cursor: pointer;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.stats-row {
    display: flex;
    gap: 12px;
    margin-bottom: 12px;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 0.75rem;
    color: #64748b;
    font-weight: 600;
}

.text-primary-teal {
    color: #0e8e77;
}

.divider {
    margin: 12px 0;
    border-color: #f1f5f9;
    opacity: 1;
}

.date-info {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.7rem;
    color: #94a3b8;
}

.btn-action-primary {
    background: #e0f2fe;
    color: #0369a1;
    border: none;
    padding: 6px 14px;
    border-radius: 8px;
    font-size: 0.75rem;
    font-weight: 700;
    transition: all 0.2s;
}

.btn-action-primary:hover {
    background: #0369a1;
    color: white;
}

.btn-action-danger {
    background: #fee2e2;
    color: #dc2626;
    border: none;
    padding: 6px 14px;
    border-radius: 8px;
    font-size: 0.75rem;
    font-weight: 700;
}
</style>
