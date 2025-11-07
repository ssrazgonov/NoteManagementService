import { createStore } from "vuex";
import axios, { AxiosError } from "axios";

const store = createStore({
    state : {
        notes: [],
    },

    mutations: {
        setNotes(state, notes) {
            state.notes = notes;
        },

        addNote(state, note) {
            state.notes.unshift(note);
        },

        deleteNote(state, id) {
            state.notes = state.notes.filter((note) => note.id !== id);
        }
    },
    actions: {
        async getNotes(context) {
            try {
                const result = await axios.get('/api/notes');
                context.commit('setNotes', result.data.data);
            } catch (error: any) {
                console.log('Ошибка получения заметок', error);
            }
            
        },

        async createNote(context, payload) {
            try {
                const result = await axios.post('/api/notes', payload);
                context.commit('addNote', result.data.data);
            } catch (error: any) {
                console.log('Ошибка создания заметки', error);
            }
        },

        async deleteNote(context, id) {
            try {
                const result = await axios.delete('/api/notes/' + id);
                context.commit('deleteNote', id);
            } catch (error: any) {
                console.log('Ошибка удаления заметки', error);
            }
        }
    }
});
export default store;