import api from "../index";

export const getActivity = async () => {
    try {
        return await api.get('activity');
    } catch (error) {
        throw error;
    }
}
