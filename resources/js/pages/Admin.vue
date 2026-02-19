<script setup>
import { ref, onMounted } from "vue";
import { RouterView } from "vue-router";
import axios from "axios";
import { IconUserFilled, IconBell } from "@tabler/icons-vue";
import SideBar from "@/components/SideBar.vue";

const userData = ref([]);
const userName = ref("");
const userRole = ref("");

const fetchUser = () => {
    axios
        .get("/api/user")
        .then((response) => {
            userData.value = response.data;
            userName.value = userData.value.username;
            userRole.value = userData.value.role;
        })
        .catch((error) => {
            console.error("Gagal mengambil data", error);
        });
};

onMounted(() => {
    fetchUser();
});
</script>

<template>
    <main class="d-flex flex-row vh-100">
        <SideBar :role="userRole" />

        <section class="flex-grow-1 d-flex flex-column main-content h-100">
            <header
                class="navbar-custom d-flex justify-content-between align-items-center px-4"
            >
                <div class="header-title">
                    <h5 class="m-0 fw-bold text-secondary">
                        Dashboard Overview
                    </h5>
                </div>

                <div class="ms-auto d-flex align-items-center gap-3">
                    <!-- <div class="notification-badge">
                        <IconBell size="22" stroke="1.5" class="text-muted" />
                    </div> -->

                    <div
                        class="user-profile-pill d-flex align-items-center gap-2"
                    >
                        <span class="user-name">{{ userName }}</span>
                        <div class="icon-wrapper">
                            <IconUserFilled
                                size="18"
                                stroke="1.5"
                                color="#ffffff"
                            />
                        </div>
                    </div>
                </div>
            </header>

            <div class="content-scroll-area flex-grow-1 overflow-auto p-4">
                <div class="container-fluid p-0">
                    <RouterView />
                </div>
            </div>
        </section>
    </main>
</template>

<style scoped>
.main-content {
    background-color: #f1f5f9; /* Sedikit lebih gelap dari f8fafc agar Card putih lebih 'pop' */
}
/* Update pada Admin.vue */
.navbar-custom {
    height: 70px;
    background-color: rgba(255, 255, 255, 0.8);
    border-bottom: 1px solid #e2e8f0;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    /* Kunci agar header tidak ikut tergulung */
    z-index: 10;
}

.content-scroll-area {
    /* Memberikan efek scroll yang halus */
    scroll-behavior: smooth;
}

.user-profile-pill {
    background: #f1f5f9;
    padding: 5px 5px 5px 15px;
    border-radius: 50px;
    border: 1px solid #e2e8f0;
}

.icon-wrapper {
    background: linear-gradient(135deg, #0e8e77, #14b8a6);
    border-radius: 50%;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 6px -1px rgba(14, 142, 119, 0.3);
}

.user-name {
    color: #475569;
    font-size: 0.9rem;
    font-weight: 600;
}

.notification-badge {
    cursor: pointer;
    padding: 8px;
    border-radius: 10px;
    transition: all 0.2s;
}

.notification-badge:hover {
    background: #f1f5f9;
}

.container-fluid {
    overflow-y: auto;
}
</style>
