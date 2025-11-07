<template>
    <h1>Мои заметки</h1>

    <h4>Создание заметки:</h4>
    <div>
        <input v-model="noteTitle" type="text" placeholder="Имя заметки">
    </div>

    <div>
        <input v-model="noteBody" type="text" placeholder="Описание">
    </div>

    <div>
        <button @click="createNote">сохранить</button>
    </div>


    <h4>Список заметок:</h4>
    <ul>
        <li v-for="note in notes">{{ note.title }} <button @click="deleteNote(note.id)">удалить</button></li>
    </ul>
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