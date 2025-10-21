<template>
    <MainLayout>
        <v-sheet elevation="4" class="fill-height rounded-xl pa-8">
            <div class="d-flex justify-space-between px-4">
                <h1 class="text-h4 font-weight-black mb-8">Suas Notas</h1>

                <v-dialog v-model="dialog" max-width="500">
                    <template v-slot:activator="{ props }">
                        <v-btn v-bind="props" dark color="indigo" append-icon="mdi-plus" text="Adicionar"></v-btn>
                    </template>

                    <v-card>
                        <v-card-title class="text-h5">
                            Adicionar Nova Nota
                        </v-card-title>
                        <v-divider></v-divider>

                        <v-card-text>
                            <v-text-field v-model="newNoteTitle" label="Título da Nota" variant="outlined"
                                class="mb-4"></v-text-field>

                            <v-textarea v-model="newNoteText" label="Conteúdo da Nota" variant="outlined"
                                rows="5"></v-textarea>
                        </v-card-text>

                        <v-card-actions>
                            <v-spacer></v-spacer>
                            <v-btn color="grey" variant="text" @click="dialog = false">
                                Cancelar
                            </v-btn>
                            <v-btn color="indigo" variant="flat" @click="saveNote">
                                Salvar
                            </v-btn>
                        </v-card-actions>
                    </v-card>
                </v-dialog>
            </div>

            <v-divider class="border-opacity-25 mb-10"></v-divider>

            <v-container class="pa-0">
                <v-row>
                    <v-col v-for="note in notes" :key="note.id" cols="4">
                        <v-card min-height="200" elevation="4" rounded="lg">

                            <div class="d-flex justify-space-between pa-4">
                                <v-card-title class="pa-0 flex-grow-0 text-h6">{{ note.title }}</v-card-title>
                                <v-btn density="compact" elevation="1" icon="mdi-close"></v-btn>
                            </div>

                            <v-card-text>{{ note.content }}</v-card-text>
                        </v-card>
                    </v-col>
                </v-row>
            </v-container>
        </v-sheet>
    </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { ref, onMounted } from 'vue';

const dialog = ref(false);
const notes = ref([]);

const newNoteTitle = ref('');
const newNoteText = ref('');

const API_URL = 'http://localhost:8000/api/notas';

const fetchNotes = async () => {
    try {
        const response = await fetch(API_URL, { credentials: 'include' });

        if (!response.ok) throw new Error(`Failed fetching notes: ${response.status}`);

        const data = await response.json();

        notes.value = data.map(item => ({
            id: item.id,
            title: item.titulo,
            content: item.body ?? item.texto
        }));

    } catch (err) {
        console.error("Error fetching notes:", err);
    }
};

const saveNote = async () => {
    if (!newNoteTitle.value || !newNoteText.value) return;

    try {
        const response = await fetch(API_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'include',
            body: JSON.stringify({
                titulo: newNoteTitle.value,
                texto: newNoteText.value
            })
        });

        if (!response.ok) throw new Error(`Failed saving note: ${response.status}`);

        const savedNote = await response.json();

        notes.value.push({
            id: savedNote.id,
            title: savedNote.titulo,
            content: savedNote.texto
        });

        newNoteTitle.value = '';
        newNoteText.value = '';
        dialog.value = false;

    } catch (err) {
        console.error("Error saving note:", err);
    }
};

onMounted(() => {
    fetchNotes();
});
</script>