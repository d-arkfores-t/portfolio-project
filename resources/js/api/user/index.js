import api from "../";

export async function registerUser(attributes) {
    return await api.post('user/register', attributes)
}
