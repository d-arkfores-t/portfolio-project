import api from "../";

export async function createOrder(params) {
    return await api.post('orders/items', params)
}

export async function updateOrder(id, params) {
    return await api.patch('orders/items/' + id, params)
}

export async function getOrder(id) {
    return await api.get('orders/items/' + id)
}

export async function getOrders() {
    return await api.get('orders/items')
}

export async function getOrdersForConnector(id) {
    return await api.get('connectors/' + id + '/order-items')
}
