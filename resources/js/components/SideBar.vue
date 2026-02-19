<script setup>
import axios from "../axios";
import { defineProps } from "vue";
import { RouterLink, useRouter } from "vue-router";
import {
    IconGiftFilled,
    IconSquareAsteriskFilled,
    IconLogout,
    IconUsers,
    IconConfetti,
    IconLayoutDashboard,
} from "@tabler/icons-vue";

const { role } = defineProps(["role"]);

const router = useRouter();
async function logout() {
    await axios.post("/api/logout");
    router.push("/login");
}
</script>

<template>
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-logo">
                <IconGiftFilled size="28" color="#0e8e77" />
            </div>
            <span class="brand-text">EVENT<span>PRIZE</span></span>
        </div>

        <nav class="nav flex-column mt-4 px-3 gap-2">
            <RouterLink
                class="nav-link-custom"
                active-class="active"
                to="/event"
            >
                <IconSquareAsteriskFilled class="icon" size="22" />
                <span>Manajemen Event</span>
            </RouterLink>

            <RouterLink
                class="nav-link-custom"
                active-class="active"
                to="/undi"
            >
                <IconConfetti class="icon" size="22" />
                <span>Pengundian</span>
            </RouterLink>

            <RouterLink
                v-if="role === 'superadmin'"
                class="nav-link-custom"
                active-class="active"
                to="/users"
            >
                <IconUsers class="icon" size="22" />
                <span>Manajemen Users</span>
            </RouterLink>

            <div class="spacer"></div>

            <button @click="logout" class="nav-link-custom btn-logout mt-auto">
                <IconLogout class="icon" size="22" />
                <span>Logout</span>
            </button>
        </nav>
    </aside>
</template>

<style scoped>
.sidebar {
    background-color: #ffffff;
    height: 100vh;
    flex: 0 0 260px;
    border-right: 1px solid #edf2f7;
    display: flex;
    flex-direction: column;
}

.sidebar-brand {
    padding: 2rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 12px;
}

.brand-text {
    font-size: 1.2rem;
    font-weight: 800;
    color: #1e293b;
    letter-spacing: 1px;
}

.brand-text span {
    color: #0e8e77;
}

.nav-link-custom {
    color: #64748b;
    padding: 12px 16px;
    border-radius: 12px; /* Membuat menu lonjong */
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    border: none;
    background: transparent;
    text-align: left;
}

.nav-link-custom:hover {
    background-color: #f1f5f9;
    color: #0e8e77;
}

.nav-link-custom.active {
    background-color: #0e8e77;
    color: #ffffff;
    box-shadow: 0 10px 15px -3px rgba(14, 142, 119, 0.25);
}

.btn-logout {
    color: #ef4444; /* Warna merah untuk logout agar kontras */
    margin-bottom: 2rem;
}

.btn-logout:hover {
    background-color: #fef2f2;
    color: #dc2626;
}

.spacer {
    flex-grow: 1;
}

@media (min-width: 1440px) {
    .sidebar {
        flex: 0 0 300px;
    }
}

/* Update pada SideBar.vue */
.sidebar {
    background-color: #0f172a;
    height: 100vh; /* Tetap kunci setinggi layar */
    color: #ffffff;
    border-right: none;
    flex: 0 0 260px;
    display: flex;
    flex-direction: column;
    z-index: 20; /* Lebih tinggi dari header */
}

.brand-text {
    color: #ffffff;
}

.nav-link-custom {
    color: #94a3b8; /* Abu-abu redup untuk menu tidak aktif */
}

.nav-link-custom:hover {
    background-color: rgba(255, 255, 255, 0.05);
    color: #ffffff;
}

.nav-link-custom.active {
    background-color: #0e8e77;
    color: #ffffff;
    box-shadow: 0 4px 15px rgba(14, 142, 119, 0.4);
}
</style>
