<template>
    <div class="container" v-if="order">
        <SuccessBanner :success="$route.query.updated" action="Order updated."/>
        <h2><i class="fas fa-fw fa-shopping-basket"></i> Order Item: {{ order.name ?? 'Item ' + order.id }}</h2>
        <OrderActions :id="order.id" />
        <div class="card mt-4">
            <div class="card-body">
                <p>Order ID: {{ order?.order_id }}</p>

                <p>Client: {{ order?.client.name }} [{{ order?.client_id }}]</p>

                <p v-if="order?.total_licences">Licenses: {{ order?.total_licences }}</p>

                <p v-if="order?.platform_web_address">
                    Requested platform URL:
                    <a :href="order?.platform_web_address" target="_blank">{{ order?.platform_web_address }}</a>
                </p>

                <p>Order Date: {{ order?.created_at | toReadableDate }}</p>

                <p>Contract Start Date: {{ order?.contract_start_date | toReadableDate }}</p>

                <CoursesTable v-if="order.courses.length" :client-id="order?.client_id" :courses="order?.courses" :title="'Purchased Courses (Type: '+ (order?.course_type?.name) +')'"/>
                <div v-else-if="order?.bundle?.name">
                    <h5>Bundle:</h5>
                    <p>
                        <strong>{{ order.bundle?.name }}</strong>
                        <br>
                        {{ order.bundle?.description }}
                    </p>
                </div>
                <LicensesTable :licenses="order?.licences" @reset="getOrder()"/>
            </div>
        </div>
    </div>
</template>

<script>
import {getOrder} from "../../../api/order";
import {getTierNameFromId, toReadableDate} from "../../../utils/format";
import CoursesTable from "../../../components/CoursesTable.vue";
import LicensesTable from "../../../components/LicencesTable.vue";
import {removeCurrentIdOnLeave} from "../../../mixins/remove-current-id-on-leave";
import OrderActions from "../../../components/OrderActions.vue";
import SuccessBanner from "../../../components/forms/SuccessBanner.vue";

export default {
    mixins: [removeCurrentIdOnLeave],
    name: "order-details",
    components: {SuccessBanner, OrderActions, LicensesTable, CoursesTable},
    data() {
        return {
            order: null,
        }
    },
    created() {
        this.$store.dispatch('setCurrentId', this.$route.params.order_id)
        this.getOrder()
    },
    filters: {
        getTierNameFromId,
        toReadableDate
    },
    methods: {
        getTierNameFromId,
        async getOrder() {
            if (this.$route.params.order_id) {
                try {
                    let res = await getOrder(this.$route.params.order_id)
                    this.order = res.data
                } catch (e) {
                    console.log('Error!', e)
                }
            }
            return null
        }
    }
}
</script>
