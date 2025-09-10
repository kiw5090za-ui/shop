import Vue from 'vue'
import Vuex from 'vuex'

Vue.use(Vuex)

export default new Vuex.Store({
  state: {
    todos: []
  },
  mutations: {
    
    ADD_TODO(state, todo) {
      state.todos.push(todo)
    },
   
    REMOVE_TODO(state, todoId) {
      state.todos = state.todos.filter(todo => todo.id !== todoId);
    }
  },
  actions: {
    
    addTodo({ commit }, todo) {
      commit('ADD_TODO', todo)
    },
    
    removeTodo({ commit }, todoId) {
      commit('REMOVE_TODO', todoId)
    }
  },
  getters: {
    
    allTodos: state => state.todos
  }
})