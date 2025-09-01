import api from "../index";

export const resetLicence = async (id) => {
    return await api.post('licences/' + id + '/reset')
}
