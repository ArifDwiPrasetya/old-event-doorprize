<script setup>
import axios from "../axios";

import { RouterLink, useRouter } from "vue-router";
import {
    IconGiftFilled,
    IconSquareAsteriskFilled,
    IconLogout,
} from "@tabler/icons-vue";

const router = useRouter();
async function logout() {
    await axios.post("/api/logout");
    router.push("/login");
}
</script>
<template>
    <aside class="sidebar">
        <div class="sidebar-title">Admin Side</div>
        <nav class="nav flex-column mt-3">
            <RouterLink class="link" active-class="active" to="/event">
                <IconSquareAsteriskFilled size="24" stroke="1.5" />
                &nbsp;Event
            </RouterLink>
            <RouterLink class="link" active-class="active" to="/undi">
                <IconGiftFilled size="24" stroke="1.5" />
                &nbsp;Pengundian
            </RouterLink>
            <button @click="logout" class="link btn-logout">
                <IconLogout size="24" stroke="1.5" />
                &nbsp;Logout
            </button>
        </nav>
    </aside>
</template>

<style scoped>
.sidebar {
    background-color: #ffffff;
    color: rgb(0, 110, 102);
    /* width: 220px; */
    height: 100vh;
    flex: 0 0 220px;
    padding-top: 0.5em;
    border-right: 1px solid rgba(20, 166, 159, 0.128);
}

.sidebar-title {
    font-size: 1.8rem;
    font-weight: 900;
    font-style: italic;
    text-align: center;
    color: rgb(0, 110, 102);
    letter-spacing: 2px; /* Jarak antar huruf */
    text-decoration: underline;
    text-underline-offset: 6px; /* Jarak antara teks dan underline */
    text-decoration-thickness: 2px; /* Ketebalan underline */
}

.link {
    color: rgb(0, 110, 102);
    border-left: 4px solid transparent;
    padding: 0.5rem;
    transition: background-color 0.2s ease, border-color 0.2s ease;
    display: flex;
    align-items: center;
    text-decoration: none;
    font-weight: bold;
}

.active:hover {
    background-color: rgb(110, 186, 172, 0.2);
    border-left: 4px solid #0e8e77;
}

.active {
    background-color: rgb(110, 186, 172, 0.2);
    border-left: 4px solid #0e8e77;
}

.btn-logout {
    background-color: #ffffff;
    border: none;
    border-left: 4px solid transparent;
}

@media (min-width: 1440px) {
    .sidebar {
        flex: 0 0 300px;
    }
    .link {
        font-size: 1.3em;
    }
}
</style>
