import { createRouter, createWebHistory } from "vue-router";
import Login from "./pages/Login.vue";
import Dashboard from "./pages/Dashboard.vue";
import axios from "axios";

const routes = [
    { path: "/", name: "Dashboard", component: Dashboard },
    { path: "/login", name: "Login", component: Login },
    {
        path: "/admin",
        name: "Admin",
        redirect: { name: "Event" },
        meta: { requiresAuth: true },
        component: () => import("./pages/Admin.vue"),
        children: [
            {
                path: "/event",
                name: "Event",
                component: () => import("./pages/Event.vue"),
            },
            {
                path: "/event/detail/:id",
                name: "Detail",
                component: () => import("./pages/Detail.vue"),
            },
            {
                path: "/undi",
                name: "Undi",
                component: () => import("./pages/Undi.vue"),
            },
            {
                path: "/users",
                name: "users",
                component: () => import("./pages/Users.vue"),
            },
        ],
    },
    {
        path: "/test",
        name: "test",
        component: () => import("./pages/TestLayout.vue"),
    },
    {
        path: "/:catchall(.*)*",
        name: "Not Found",
        component: () => import("./pages/Error.vue"),
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// Cek autentikasi sebelum masuk ke halaman yang butuh login
router.beforeEach(async (to, from, next) => {
    if (to.meta.requiresAuth) {
        try {
            await axios.get("/api/user"); // axios sudah login & kirim cookie
            next(); // boleh masuk
        } catch (error) {
            next("/login"); // redirect ke login kalau belum login
        }
    } else {
        next(); // halaman biasa, boleh masuk
    }
});

export default router;
