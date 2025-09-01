import axios from "axios"
import store from './vuex.js'

axios.defaults.baseURL = "/"
axios.defaults.withCredentials = true
axios.defaults.headers.post['Content-Type'] = 'application/json'
axios.defaults.headers.post['Accept'] = 'application/json'

let webClient = axios.create({
    baseURL: '/',
    withCredentials: true,
});

let apiClient = axios.create({
    baseURL: '/api/',
    withCredentials: true,
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    }
})

/**
 * Error handling for the axios requests
 *
 * Source: https://stackoverflow.com/a/63561075
 *
 * @param error
 * @returns {Promise<never>}
 */
const errorInterceptor = error => {
    // check if it's a server error
    if (!error.response) {
        console.error('**Network/Server error')
        console.log(error.response)
        return Promise.reject(error)
    }

    // all the other error responses
    switch (error.response.status) {
        case 400:
            console.error(error.response.status, error.message)
            break

        case 401: // authentication error, logout the user
            console.error(error.response.status, error.message)
            localStorage.removeItem('token')
            localStorage.removeItem('user')
            //Don't call server side logout, as 401 response signifies already logged out
            let serverSideLogout = false
            store.commit('logout', serverSideLogout)
            break

        default:
            console.error(error.response.status, error.message)
    }
    return Promise.reject(error)
}

apiClient.interceptors.response.use(function (response) {
    return response
}, errorInterceptor)

export default apiClient
export const web = webClient
