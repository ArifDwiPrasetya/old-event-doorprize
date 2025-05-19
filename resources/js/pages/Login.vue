<script setup>
import { ref } from "vue";
import axios from "../axios";
import { useRouter } from "vue-router";

const router = useRouter();
const username = ref("");
const password = ref("");
const error = ref("");

async function login() {
    error.value = "";
    try {
        await axios.get("/sanctum/csrf-cookie"); // untuk mendapatkan CSRF token
        await axios.post("/api/login", {
            username: username.value,
            password: password.value,
        });
        router.push("/event");
    } catch (err) {
        error.value = "Login gagal";
    }
}
</script>

<template>
    <div class="login-page">
        <div class="login-card">
            <h2 class="title">Login</h2>
            <form @submit.prevent="login">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        v-model="username"
                        type="text"
                        id="username"
                        required
                    />
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        v-model="password"
                        type="password"
                        id="password"
                        required
                    />
                </div>
                <button type="submit" class="login-btn">Login</button>
                <p v-if="error" style="color: red">{{ error }}</p>
            </form>
        </div>
    </div>
</template>

<style scoped>
.login-page {
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background-image: url("../assets/bg_login.png");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

.login-card {
    background: rgba(0, 166, 158, 0.589);
    padding: 2rem;
    border-radius: 12px;
    border: 1px solid rgb(0, 255, 255);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    width: 90%;
    max-width: 400px;
}

.title {
    text-align: center;
    color: #ffffff;
    font-weight: bolder;
    text-decoration: underline;
    margin-bottom: 1.5rem;
}

.form-group {
    margin-bottom: 1rem;
}

label {
    display: block;
    margin-bottom: 0.5rem;
    color: rgb(0, 255, 255);
    font-weight: 700;
    letter-spacing: 1px;
    /* text-shadow: -0.5px -0.5px 0 white, 0.5px -0.5px 0 white,
        -0.5px 0.5px 0 white, 0.5px 0.5px 0 white; */
}

input {
    width: 100%;
    padding: 0.6rem;
    border: 1px solid rgb(0, 255, 255);
    border-radius: 8px;
    font-size: 1rem;
    outline: none;
}

.login-btn {
    width: 100%;
    padding: 0.75rem;
    background-color: rgb(1, 184, 184);
    color: white;
    border: 1px solid rgb(4, 114, 114);
    border-radius: 8px;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.login-btn:hover {
    background-color: rgb(4, 114, 114);
}
</style>
