import api from "../";

/**
 * Get a connector by ID
 *
 * @param id
 */
export async function getConnector(id) {
    return await api.get('connectors/' + id)
}

export async function getConnectors() {
    return await api.get('connectors')
}

export async function getConnectorsForClient(clientId, bundleId = null, courseIds = null) {
    let params = {}
    if (bundleId) {
        params.bundle_id = bundleId
    }
    if (courseIds && courseIds.length) {
        params.course_ids = courseIds
    }

    return await api.get('clients/'+ clientId +'/connectors', params)
}

export async function updateConnector(id, attributes) {
    return await api.patch('connectors/' + id, attributes)
}

export async function createConnector(attributes) {
    return await api.post('connectors', attributes)
}
