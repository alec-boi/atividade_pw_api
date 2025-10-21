import { createRouter, createWebHistory } from 'vue-router'
import Home from '../Pages/Home.vue'
import Notas from '../Pages/Notas.vue'

const routes = [
    { path: '/', name: 'home', component: Home },
    { path: '/notas', name: 'notas', component: Notas },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

export default router
