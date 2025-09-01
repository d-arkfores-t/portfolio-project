import http from "../axios"

export default class Api {
    static async get(route, params) {
        return await http.get(route, {
            params: params
        })
    }

    static async post(route, body) {
        return await http.post(route, body)
    }

    static async patch(route, body) {
        return await http.patch(route, body)
    }

    static async put(route, body) {
        return await http.put(route, body)
    }

    static async delete(route, config) {
        return await http.delete(route, config)
    }
}

export async function serverLogin(data) {
    return await Api.post('/login', data)
}

export async function checkLogin() {
    const res = await Api.get('/login/check')
    return res.data.success
}

export function serverLogout() {
    return Api.post('/logout')
}
