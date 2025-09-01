import api from '../'
import _ from 'lodash'

/**
 * Get a list of clients
 *
 * @returns {*}
 */
export async function getClients() {
    return await api.get("clients")
}

/**
 * Get a client by ID
 *
 * @param id
 */
export async function getClient(id) {
    return await api.get("clients/" + id)
}

/**
 * Returns all courses belonging to a client
 *
 * @param id
 */
export async function getClientCourses(id) {
    return await api.get("clients/" + id + "/courses")
}

/**
 * Returns platform-users assigned to a course belonging to the client
 *
 * @param clientId
 * @param courseId
 * @returns {Promise<AxiosResponse<any>>}
 */
export async function getClientCourseUsers(clientId, courseId) {
    return await api.get("clients/" + clientId + "/courses/" + courseId + "/platform-users")
}

/**
 * Returns all order items belonging to a client
 *
 * @param id
 * @param bundleId
 * @param courseIds
 */
export async function getClientOrderItems(id, bundleId = null, courseIds = null) {
    let params = {}
    if (bundleId) {
        params.bundle_id = bundleId
    }
    if (courseIds && courseIds.length) {
        params.course_ids = courseIds
    }

    return await api.get("clients/" + id + "/order-items", params)
}

export function updateClient() {

}

export async function createClient(attributes) {
    return await api.post('clients', attributes)
}

export async function getClientExemptEmailAddresses(id) {
    return await api.get('clients/' + id + '/exempt-email-address')
}

export async function addClientExemptEmailAddress(id, email) {
    return await api.post('clients/' + id + '/exempt-email-address', {
        email_address: email
    })
}

export async function deleteClientExemptEmailAddress(id, email) {
    return await api.delete('clients/' + id + '/exempt-email-address/' + email)
}

export async function deleteClientCourseUserProgress(clientId, courseId, userIds) {
    let params = {}

    if (userIds) {
        params['user_ids'] = _.without(_.map(userIds, 'id'), 'NULL')
    }
    console.log(params)
    return await api.delete(
        'user-progress/clients/' + clientId + '/courses/' + courseId,
        {
            params: params
        }
    )
}

export async function bulkDeleteClientExemptEmailAddresses(id, emails) {
    return await api.post('clients/' + id + '/exempt-email-address/bulk', {
        email_addresses: emails
    })
}

export function deleteClient() {

}
