<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';

const features = [
    {
        title: 'Material Design',
        icon: 'mdi-palette-swatch',
        color: 'primary',
        description: "Adhere to Google's Material Design specification for a consistent and high-quality look and feel across all platforms."
    },
    {
        title: 'Fully Responsive',
        icon: 'mdi-cellphone-link',
        color: 'success',
        description: "Our powerful grid system ensures your layout adapts seamlessly to any screen size, from mobile phones to large monitors."
    },
    {
        title: 'Modular Components',
        icon: 'mdi-puzzle-outline',
        color: 'warning',
        description: "Over 80 reusable components that are easy to customize and integrate, speeding up your development workflow dramatically."
    },
];
</script>

<style>
.hero {
    background: linear-gradient(135deg, #1976d210, #ffffff);
    min-height: 30vh;
}
</style>

<template>
    <MainLayout>

        <section class="hero">
            <v-container class="fill-height">
                <v-row align="center" justify="center">

                    <v-col cols="12" class="text-center pa-6 pb-10">
                        <h1 class="text-h2 font-weight-black mb-6">Guarde Suas Notas Aqui!</h1>
                        <p class="text-h5 text-medium-emphasis mb-8">Lorem ipsum dolor sit amet consectetur adipisicing
                            elit. Debitis quod earum iure magnam aspernatur accusamus adipisci provident architecto
                            eaque in</p>
                        <div class="d-flex flex-column flex-sm-row justify-center ga-6">
                            <v-btn size="large" variant="flat" color="indigo">Iniciar Anotações</v-btn>
                            <v-btn size="large" variant="outlined" color="indigo">Mais Sobre</v-btn>
                        </div>
                    </v-col>
                </v-row>
            </v-container>
        </section>


        <v-container class="py-16">
            <div class="text-center mb-10">
                <h2 class="text-h4 font-weight-bold mb-2">Cabeça muito cheia?</h2>
                <p class="text-subtitle-1 text-medium-emphasis">Lorem, ipsum dolor sit amet consectetur adipisicing
                    elit. Alias earum quia necessitatibus nam ducimus ipsam</p>
            </div>

            <v-row>
                <v-col v-for="(feature, index) in features" :key="index" cols="12" sm="6" lg="4">
                    <v-card class="pa-6 rounded-xl h-100" elevation="4">
                        <v-icon :color="feature.color" class="features-icon">{{ feature.icon }}</v-icon>
                        <v-card-title class="text-h5 font-weight-bold px-0 pt-0">{{ feature.title }}</v-card-title>
                        <v-card-text class="px-0">
                            {{ feature.description }}
                        </v-card-text>
                    </v-card>
                </v-col>
            </v-row>
        </v-container>

    </MainLayout>
</template>
