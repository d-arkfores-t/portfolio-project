import axios from "axios"
import {getClients} from "../api/client";

export default {
    async getClients(ctx) {
        try {
            let res = await getClients()
            ctx.commit('setClients', res.data)
        } catch (e) {
            this.errorMessage = e.message
            console.error("There was an error!", e)
            ctx.commit('setClients', [])
        }
    },
    deleteClient(context, clientID) {

        axios.delete("/client/" + clientID)
            .then(response => {
                console.log(response.data)
            })
            .catch(error => {
                this.errorMessage = error.message
                console.error("There was an error!", error)
            })
    },
}
