<script setup>
import { ref, onMounted } from "vue";
import { RouterView } from "vue-router";
import axios from "axios";
import { IconUserFilled } from "@tabler/icons-vue";
import SideBar from "@/components/SideBar.vue";

const userData = ref([]);
const username = ref("");
// async function getUser() {
//     error.value = "";
//     try {
//         const response = await axios.get("/api/user");
//         user.value = response.data;
//         console.log(user);
//         console.log("Halo");
//     } catch (err) {
//         error.value = "Gagal mengambil data";
//     }
// }

const fetchUser = () => {
    axios
        .get("/api/user")
        .then((response) => {
            userData.value = response.data;
            username.value = userData.value.username;
        })
        .catch((error) => {
            console.error("Gagal mengambil data", error);
        });
};

// const sendData = () => {
//     axios
//         .post("/api/send", {
//             nama: "budi",
//             umur: 25,
//         })
//         .then((response) => {
//             console.log(response.data);
//         })
//         .catch((error) => {
//             console.error("Gagal post", error);
//         });
// };

onMounted(() => {
    fetchUser();
});
</script>

<template>
    <main class="d-flex flex-row">
        <SideBar />
        <!-- Konten -->
        <section class="flex-grow-1 d-flex flex-column">
            <header
                class="bg-custom-primary text-white py-3 px-4 d-flex justify-content-between align-items-center"
            >
                <div class="ms-auto d-flex align-items-center gap-2">
                    <span class="user-name">{{ username }}</span>
                    <div class="icon-wrapper">
                        <IconUserFilled
                            size="20"
                            stroke="1.5"
                            color="#0e8e77"
                        />
                    </div>
                </div>
            </header>

            <div class="container-fluid py-3">
                <RouterView />
            </div>
        </section>
    </main>
</template>

<style scoped>
section {
    background-color: rgb(242, 246, 250);
}
.container-fluid {
    min-height: 100vh;
    overflow-y: hidden;
}
.bg-custom-primary {
    background-color: #0e8e77;
}

/* STYLE HEADER */

.icon-wrapper {
    background-color: #e0f5f3;
    border-radius: 50%;
    padding: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.user-name {
    color: #ffffff;
    font-weight: bolder;
}
</style>
