<template>
    <div class="container">
        <h2><i class="fas fa-fw fa-list"></i> Activity Log</h2>

        <div>
            <FilterAndOrderForm @filter="filteredActivity = $event" :collection="activity" :order-type="orderType" :order-columns="orderColumns"/>

            <table class="my-table">
                <thead>
                <tr>
                    <th>Event</th>
                    <th>User</th>
                    <th>Description</th>
                    <th>Client</th>
                    <th>Order</th>
                    <th>Date</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="(data, index) in displayedItems" :key="index">
                    <td>
                        <span v-if="data?.event">{{ data.event }}</span>
                    </td>
                    <td>
                        <span v-if="userName(data)">{{ userName(data) }}</span>
                    </td>
                    <td>
                        <span v-if="data?.description">{{ data.description }}</span>
                    </td>
                    <td>
                        <router-link :to="{name: 'client-detail', params: { client_id: data?.properties?.client_id }}" type="button" class="list-group-item list-group-item-action" v-if="data?.properties?.client_id">{{ getClientName(data.properties.client_id) }}</router-link>
                    </td>
                    <td>
                        <router-link :to="{name: 'order-detail', params: { order_id: data?.properties?.order_item_id }}" type="button" class="list-group-item list-group-item-action" v-if="data?.properties?.order_item_id">{{ getOrderName(data.properties.order_item_id) }}</router-link>
                    </td>
                    <td>
                        <span v-if="data?.created_at">{{ data.created_at | toReadableDate }}</span>
                    </td>
                </tr>
                </tbody>
            </table>
            <Pager
                :items="activity"
                :per-page="perPage"
                @page-changed="currentPage = $event"
            />
        </div>
    </div>
</template>

<script>

import Datepicker from 'vuejs-datepicker'
import VeeValidate from 'vee-validate';
import Pager from "../../../components/Pager.vue";
import {mapGetters} from "vuex";
import FilterAndOrderForm from "../../../components/forms/FilterAndOrderForm.vue";
import {toReadableDate} from "../../../utils/format";
import {getOrders} from "../../../api/order";
Vue.use(VeeValidate);

export default {
    name: 'activity-list',

    components: {
        FilterAndOrderForm,
        Datepicker,
        Pager
    },

    data: function(){
        return {
            orderColumns: {
                created_at: 'Date',
                "properties.client_id": 'Client',
                "properties.order_item_id": 'Order',
                "properties.user_name": 'User',
            },
            orderColumn: 'created_at',
            orderType: 'desc',
            search: '',
            filteredActivity: [],
            errorMessage: '',
            items: [],
            perPage: 20,
            currentPage: 1,
            orderItems: [],
        }
    },
    computed: {
        ...mapGetters(['activity', 'clients']),
        displayedItems() {
            const start = (this.currentPage - 1) * this.perPage
            const end = start + this.perPage

            let activity = this.filteredActivity
            const dataArray = Object.keys(activity).map(val => activity[val])
            return dataArray.slice(start, end)
        },
    },
    methods: {
        getClientName(clientId) {
            return this.clients.find(client => client.id === clientId)?.name
        },
        getOrderName(orderId) {
            return this.orderItems.find(order => order.id === orderId)?.name
        },
        userName(data) {
            return data?.properties?.user_name ?? data?.properties?.user_id
        },
        async getOrders() {
            try {
                let res = await getOrders()
                this.orderItems = res.data
            } catch (e) {
                console.log('Error!', e)
            }
        },
    },
    filters: {
        toReadableDate
    },
    created() {
        this.$store.dispatch('getActivity')
        this.$store.dispatch('getClients');
        this.getOrders()
    },
}
</script>

<style scoped>
.my-table {
    table-layout: fixed;
}
</style>
