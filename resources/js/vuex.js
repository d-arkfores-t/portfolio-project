import Vue from "vue"
import Vuex from "vuex"
import router from "./router"
import createPersistedState from "vuex-persistedstate"
import CourseService from "./services/CourseService"
import ClientService from "./services/ClientService"
import {serverLogout} from "./api";
import {getConnectors} from "./api/connector";
import {getActivity} from "./api/activity";
import {CONSTANTS} from "./constants";

Vue.use(Vuex)

const state = {
    user: null,
    routeID: null,
    currentId: null,
    clients: [],
    courses: [],
    connectors: [],
    activity: [],
    fetching: false,
    bundles: null,
    courseTypes: null,
    scormPackages: null,
}

const store = new Vuex.Store({
    state,

    getters: {
        user: (state) => {
            return state.user
        },
        currentId: (state) => {
            return state.currentId
        },
        clients: (state) => {
            return state.clients
        },
        courses: (state) => {
            return state.courses
        },
        predefinedConnectors: (state) => {
            return state.connectors.filter(connector => connector.type === CONSTANTS.CONNECTOR_TYPE.PREDEFINED)
        },
        customConnectors: (state) => {
            return state.connectors.filter(connector => connector.type === CONSTANTS.CONNECTOR_TYPE.CUSTOM)
        },
        connectors: (state) => {
            return state.connectors
        },
        activity: (state) => {
            return state.activity
        },
        bundles: (state) => {
            return state.bundles
        },
        courseTypes: (state) => {
            return state.courseTypes
        },
        scormPackages: (state) => {
            return state.scormPackages
        },
        // fullName: (state) => {
        fullName: function (state) {
            return `${state.user.first_name} ${state.user.last_name}`
        },
        fetching: function (state) {
            return state.fetching
        },
        bundleNameById: (state) => (id) => {
            if (!state.bundles) return null

            let lib = state.bundles.find(lib => lib.id === id)
            return lib?.name;
        },
        courseTypeNameById: (state) => (id) => {
            if (!state.courseTypes) return null

            let type = state.courseTypes.find(type => type.id === id)
            return type?.name;
        },
    },
    actions: {
        //TODO: Convert to store-modules
        ...CourseService,

        ...ClientService,

        async getConnectors(ctx){
            try {
                let res = await getConnectors()
                ctx.commit('setConnectors', res.data)
            } catch (e) {
                this.errorMessage = e.message
                console.error("There was an error!", e)
                ctx.commit('setConnectors', [])
            }
        },

        async getActivity(ctx){
            try {
                let res = await getActivity()
                ctx.commit('setActivity', res.data)
            } catch (e) {
                this.errorMessage = e.message
                console.error("There was an error!", e)
                ctx.commit('setActivity', [])
            }
        },

        user: (context, user) => {
            context.commit('user', user)
        },
        setCurrentId: (context, id) => {
            context.commit('currentId', id)
        }
    },
    mutations: {
        async logout(state, serverside = true) {
            if (serverside) {
                try {
                    await serverLogout()
                } catch (e) {}
            }

            state.user = null
            await router.push("/login")
            Vue.$cookies.remove("laravel_session")
        },

        user: (state, user) => {
            state.user = user
        },
        currentId: (state, id) => {
            state.currentId = id
        },
        setClients: (state, clients) => {
            if (Array.isArray(clients)) {
                state.clients = clients
            } else {
                state.clients = []
            }
        },
        setCourses: (state, courses) => {
            if (Array.isArray(courses)) {
                state.courses = courses
            } else {
                state.courses = []
            }
        },
        setConnectors: (state, connectors) => {
            if (Array.isArray(connectors)) {
                state.connectors = connectors
            } else {
                state.connectors = []
            }
        },
        setActivity: (state, activity) => {
            if (Array.isArray(activity)) {
                state.activity = activity
            } else {
                state.activity = []
            }
        },
        setBundles: (state, libraries) => {
            if (Array.isArray(libraries)) {
                state.bundles = libraries
            } else {
                state.bundles = []
            }
        },
        setCourseTypes: (state, types) => {
            if (Array.isArray(types)) {
                state.courseTypes = types
            } else {
                state.courseTypes = []
            }
        },
        setScormPackages: (state, packages) => {
            if (Array.isArray(packages)) {
                state.scormPackages = packages
            } else {
                state.scormPackages = []
            }
        },
    },
    plugins: [createPersistedState()]
})

export default store
