<template>
    <div class="container mx-auto text-center">
        <h1 class="text-3xl my-4">Мои заметки</h1>

        <h4 class="text-xl">Создание заметки:</h4>
        <div>
            <input class="my-2 border border-solid border-green-800 text-indigo-400 rounded-lg px-4 py-2 focus:shadow-outline  transition-colors duration-150"
                v-model="noteTitle" type="text" placeholder="Имя заметки">
        </div>

        <div>
            <input 
                class="my-2 border border-solid border-green-800 text-indigo-400 rounded-lg px-4 py-2 focus:shadow-outline  transition-colors duration-150"
                v-model="noteBody" type="text" placeholder="Описание">
        </div>

        <div>
            <button
                class="text-white cursor-pointer bg-indigo-700 text-indigo-400 rounded-lg px-6 py-2 focus:shadow-outline hover:bg-indigo-800 transition-colors duration-150"
                @click="createNote">сохранить</button>
        </div>


        <h4 class="text-xl my-4">Список заметок:</h4>
        <ul>
            <li class="py-2" v-for="note in notes">{{ note.title }} <button class="border p-[5px] rounded-lg cursor-pointer" @click="deleteNote(note.id)">удалить</button></li>
        </ul>
    </div>
</template>

<script setup lang="ts">
import { computed, onMounted, ref } from 'vue';
import { useStore } from 'vuex';

const noteTitle = ref(null);
const noteBody = ref(null);

const notes = computed(() => store.state.notes)

const store = useStore()

onMounted(() => {
    store.dispatch("getNotes");
});

function createNote() {
    store.dispatch("createNote", {
        title: noteTitle.value,
        body: noteBody.value
    });
}

function deleteNote(id: number | string) {
    store.dispatch("deleteNote", id);
}

</script>