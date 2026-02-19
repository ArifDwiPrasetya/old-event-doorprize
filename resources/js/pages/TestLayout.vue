<template>
    <section class="root">
        <div class="geo-background">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
            <div class="shape shape-4"></div>
        </div>
    </section>
</template>
<style scoped>
.root {
    --primary-green: #2ecc71;
    --dark-green: #27ae60;
    --soft-white: #f9fbf9;
    height: 100vh;
    width: 100%;
}

/* body,
html {
    height: 100%;
    margin: 0;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    overflow-x: hidden;
    background-color: var(--soft-white);
} */

/* Container Background Utama */
.geo-background {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: -1;
    background: linear-gradient(135deg, #27ae5f7d 0%, #e8f5e9 100%);
    overflow: hidden;
}

/* Layer Geometris */
.shape {
    position: absolute;
    opacity: 0.6;
}

.shape-1 {
    width: 600px;
    height: 600px;
    background: var(--primary-green);
    top: -200px;
    right: -100px;
    border-radius: 80px;
    transform: rotate(35deg);
    filter: blur(80px);
}

.shape-2 {
    width: 400px;
    height: 400px;
    border: 50px solid var(--dark-green);
    bottom: -100px;
    left: -100px;
    border-radius: 50%;
    opacity: 0.1;
}

.shape-3 {
    width: 300px;
    height: 300px;
    background: var(--dark-green);
    bottom: 10%;
    right: 15%;
    clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
    opacity: 0.3;
    transform: rotate(-15deg);
}

.shape-4 {
    width: 400px;
    height: 400px;
    border: 50px solid var(--dark-green);
    bottom: 500px;
    left: -100px;
    border-radius: 50%;
}

/* Styling Konten */
</style>
