<template>
    <v-app>
        <v-toolbar app dark dense height="72" color="indigo" elevation="5" class="px-6">

            <template v-slot:prepend>
                <v-btn icon="mdi-menu"></v-btn>
            </template>

            <v-toolbar-title text-uppercase class="font-weight-black">
                <span>APP de NOTAS</span>
            </v-toolbar-title>

            <div class="d-none d-md-flex">
                <v-btn v-for="item in navItems" :key="item.page" variant="text"
                    :color="currentPage === item.page ? 'white' : 'white'" @click="router.push(item.page)">
                    {{ item.title }}
                </v-btn>
            </div>

        </v-toolbar>

        <v-main class="pa-6">
            <slot />
        </v-main>
    </v-app>
</template>

<script setup>
import { ref, watch } from 'vue'
import { useRouter, useRoute } from 'vue-router'

const router = useRouter()
const route = useRoute()

const currentPage = ref(route.path)

watch(route, () => {
    currentPage.value = route.path
})

const navItems = [
    { title: 'Home', page: '/' },
    { title: 'Notas', page: '/notas' },
]
</script>