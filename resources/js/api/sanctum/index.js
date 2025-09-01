import {web} from "../../axios";

export async function csrfCookie() {
    await web.get('/sanctum/csrf-cookie')
}
