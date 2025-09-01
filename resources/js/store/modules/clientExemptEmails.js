// MODULE VUEX
// TASKS
// =================================================

import {
    addClientExemptEmailAddress,
    bulkDeleteClientExemptEmailAddresses, deleteClientExemptEmailAddress,
    getClientExemptEmailAddresses
} from "../../api/client"

const state = {
    "loading": false,
    "task": {
        "editable": false,
        "deleteAll": false,
        "list": [],
    },
}

const getters = {
    getLoading(state) {
        return state.loading
    },
    getTaskList(state) {
        return state.task.list
    },
    getTotalTaskList(state) {
        return state.task.list.length
    },
    getTotalTaskListDone(state) {
        return state.task.list.filter(item => item.status.done).length
    },
    getTaskLast(state) {
        return state.task.list[state.task.list.length - 1]
    },
}

const actions = {
    toggleLoading({commit, getters}) {
        commit("setLoading", !getters.getLoading)
    },
    async addTask({ commit, getters, rootGetters, dispatch }, task) {
        const taskNew = {
            "id": task.id,
            "name": task.name,
            "status": {
                "done": false,
                "show": false,
            },
        }

        dispatch("toggleLoading")
        await addClientExemptEmailAddress(rootGetters.currentId, task.name)
        dispatch("toggleLoading")

        commit("addTask", taskNew)
    },
    setTaskList({commit}, taskList) {
        commit("setTaskList", taskList)
    },
    updateTask({ commit }, task) {
        commit("updateTask", task)
    },
    async removeTask({ commit, dispatch, rootGetters }, taskId) {
        dispatch("toggleLoading")
        await deleteClientExemptEmailAddress(rootGetters.currentId, taskId)
        dispatch("toggleLoading")

        commit("removeTask", taskId)
    },
    removeTaskList({ commit }) {
        commit("removeTaskList")
    },
    async removeTaskListDone({ commit, getters, rootGetters, dispatch }) {
        let doneEmails = getters.getTaskList
            .filter(item => item.status.done)
            .map(item => item.name)
        let newList = getters.getTaskList.filter(item => !item.status.done)

        dispatch("toggleLoading")
        await bulkDeleteClientExemptEmailAddresses(rootGetters.currentId, doneEmails)
        dispatch("toggleLoading")

        commit("setTaskList", newList)
    },
    checkTaskListLocalStorage({ commit }) {
        if (localStorage.getItem("tasks")) {
            try {
                commit("updateTaskListLocalStorage")
            } catch (e) {
                commit("removeTaskListLocalStorage")
            }
        } else {
            commit("createTaskListLocalStorage")
        }
    },
    createTaskListLocalStorage({ commit }) {
        commit("createTaskListLocalStorage")
    },
}

const mutations = {
    setLoading(state, loading) {
        state.loading = loading
    },
    addTask(state, task) {
        state.task.list.push(task)
    },
    updateTask(state, task) {
        const taskIndex = state.task.list.findIndex(item => item.id === task.id)
        if (taskIndex !== -1) {
            state.task.list.splice(taskIndex, 1, task)
        }
    },
    removeTask(state, taskId) {
        state.task.list = state.task.list.filter(item => item.id !== taskId)
    },
    removeTaskList(state) {
        state.task.list = []
    },
    setTaskList(state, taskList) {
        state.task.list = taskList
    },
    createTaskListLocalStorage(state) {
        localStorage.setItem("tasks", JSON.stringify(state.task.list))
    },
    updateTaskListLocalStorage(state) {
        state.task.list = JSON.parse(localStorage.getItem("tasks"))
    },
    removeTaskListLocalStorage() {
        localStorage.removeItem("tasks")
    },
}

export default {
    state,
    getters,
    actions,
    mutations,
}
