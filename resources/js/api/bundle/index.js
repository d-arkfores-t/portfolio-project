import api from '../'

export const getBundles = async () => {
    try {
        return await api.get('bundles');
    } catch (error) {
        throw error;
    }
};

export const getBundle = async (id) => {
    try {
        return await api.get('bundles/' + id);
    } catch (error) {
        throw error;
    }
};

export const createBundle = async (bundleData) => {
    try {
        return await api.post('bundles', bundleData);
    } catch (error) {
        throw error;
    }
};

export const updateBundle = async (id, bundleData) => {
    try {
        return await api.patch('bundles/' + id, bundleData);
    } catch (error) {
        throw error;
    }
};

export const deleteBundle = async (id) => {
    try {
        await api.delete('bundles/' + id);
    } catch (error) {
        throw error;
    }
};
