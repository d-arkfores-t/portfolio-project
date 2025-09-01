<template>
    <div class="order-table-wrapper">
        <h5 v-if="title">{{ title }}:</h5>
        <table class="my-table" v-if="orders.length">
            <tr>
                <th>Name</th>
                <th v-if="orders[0]?.client">Client</th>
                <th>Type</th>
                <th>Used Licences</th>
                <th>Available Licences</th>
                <th>Order Date</th>
                <th>Actions</th>
            </tr>
            <tr v-for="order in orders">
                <td> <router-link :to="{name: 'order-detail', params: { order_id: order?.id }}" type="button" class="list-group-item list-group-item-action">{{ order?.name }}</router-link></td>
                <td v-if="order?.client">{{ order.client?.name }}</td>
                <td>{{ order?.order_item_type | formatOrderTypeName }}</td>
                <td>{{ order?.used_licences_count }}</td>
                <td>{{ order?.available_licences_count }}</td>
                <td>{{ order?.created_at | toReadableDate }}</td>
                <td><OrderActions :id="order.id" /></td>
            </tr>
        </table>
        <span v-else>None</span>
    </div>
</template>

<script>
import {formatOrderTypeName, toReadableDate} from '../utils/format';
import OrderActions from "./OrderActions.vue";

export default {
    components: {
        OrderActions
    },
    name: "OrdersTable",
    props: {
        title: {
            type: String,
            default: 'Order Items'
        },
        orders: Array,
    },
    filters: {
        formatOrderTypeName,
        toReadableDate
    }
}
</script>
