<template>
    <div class = "container">
        <h2><i class="fas fa-fw fa-shopping-basket"></i> Order Items</h2>

        <div>
            <FilterAndOrderForm @filter="filteredOrders = $event" :collection="allOrders" :order-type="orderType" :order-columns="orderColumns"/>

            <OrdersTable title="" :orders="displayedItems"/>

            <Pager
                :items="filteredOrders"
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
import {toReadableDate} from "../../../utils/format";
import FilterAndOrderForm from "../../../components/forms/FilterAndOrderForm.vue";
import OrdersTable from "../../../components/OrdersTable.vue";
import {getOrders} from "../../../api/order";
Vue.use(VeeValidate);

export default {
    name: 'course-app',

    components: {
        OrdersTable,
        FilterAndOrderForm,
        Datepicker,
        Pager,
    },

    data: function(){
        return {
            orderColumns: {
                created_at: 'Date',
                name: 'Name',
                "client.name": 'Client',
                total_licences: 'Licences',
                order_type: 'Type',
            },
            orderType: 'desc',
            search: '',
            allOrders: [],
            filteredOrders: [],
            errorMessage: '',
            perPage: 20,
            currentPage: 1,
            currentCourse: null
        }
    },
    computed: {
        displayedItems() {
            const start = (this.currentPage - 1) * this.perPage
            const end = start + this.perPage

            let orders = this.filteredOrders
            const dataArray = Object.keys(orders).map(val => orders[val])
            return dataArray.slice(start, end)
        },
    },
    created() {
        this.getOrders()
    },
    filters: {
        toReadableDate,
    },
    methods: {
        async getOrders() {
            try {
                let res = await getOrders()
                this.allOrders = res.data
            } catch (e) {
                console.log('Error!', e)
            }
        },
    },
}
</script>
