import api from '../'

export const getSiteAnalytics = async (cliId) => {
    try {
        return await api.get('clients/' + cliId + '/analytics/site');
    } catch (error) {
        throw error;
    }
};

export const getTrendAnalytics = async (client, range, reporttype) => {
    try {
        return await api.get('clients/' + client + '/analytics/' + reporttype  + '/range/' + range );
    } catch (error) {
        throw error;
    }
};


export const getCompletionAnalytics = async (client, range) => {
    try {
        return await api.get('clients/' + client + '/analytics/completions', { range: range });
    } catch (error) {
        throw error;
    }
};
