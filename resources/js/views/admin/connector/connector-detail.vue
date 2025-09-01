<template>
    <div class="container" v-if="connector">
        <SuccessBanner :success="successMessage" :action="successMessage"/>
        <h2><i :class="'fas fa-fw ' + faIconClass"></i> Connector: {{ connector.name }}</h2>
        <ConnectorActions :id="connector.id"/>
        <div v-if="connector.suspended" class="alert alert-danger mt-2">
            <strong>This Connector is currently Suspended.</strong>
        </div>
        <div class="card mt-4">
            <div class="card-body">
                <p>ID: {{ connector?.id }}</p>

                <p>Name: {{ connector?.name }}</p>

                <p v-if="isCustomConnector">Course: {{ connector?.course?.name }}</p>
                <p v-else>Bundle: {{ connector?.bundle?.name }}</p>

                <p>Type: {{ connector?.type | capitalize }}</p>

                <p>Client: {{ connector?.client?.name }}</p>

                <OrdersTable :orders="orders"/>

                <CoursesTable v-if="isCustomConnector" :client-id="connector?.client_id" :courses="[connector?.course]" :connector-id="connector?.id" title="Course"/>
            </div>
        </div>
    </div>
</template>

<script>
import VeeValidate from "vee-validate"
import {capitalize, toReadableDate} from "../../../utils/format"
import {getConnector} from "../../../api/connector";
import ConnectorActions from "../../../components/ConnectorActions.vue";
import CoursesTable from "../../../components/CoursesTable.vue";
import {getOrdersForConnector} from "../../../api/order";
import OrdersTable from "../../../components/OrdersTable.vue";
import {CONSTANTS} from "../../../constants";
import DownloadButton from "../../../components/DownloadButton.vue";
import SuccessBanner from "../../../components/forms/SuccessBanner.vue";

Vue.use(VeeValidate);


export default {
    name: 'connectorDetail',
    components: {
        SuccessBanner,
        OrdersTable,
        CoursesTable,
        ConnectorActions,
        DownloadButton,
    },
    data: function() {
        return {
            connector: null,
            orders: [],
            errorMessage: '',
        }
    },
    computed: {
        successMessage() {
            if (this.$route.query.updated) {
                return 'Connector updated.'
            }
            else if (this.$route.query.created) {
                return 'Connector created.'
            }

            return null
        },
        faIconClass() {
            return this.isCustomConnector ? 'fa-shapes' : 'fa-th-large'
        },
        isCustomConnector() {
            return this.connector?.type === CONSTANTS.CONNECTOR_TYPE.CUSTOM
        },
    },
    created() {
        this.$store.dispatch('setCurrentId', this.$route.params.connector_id)
        this.getConnectorDetail()
    },
    filters: {
        capitalize,
        toReadableDate,
    },
    methods: {
        async getConnectorDetail() {
            try {
                let res = await getConnector(this.$route.params.connector_id)
                this.connector = res.data

                res = await getOrdersForConnector(this.$route.params.connector_id)
                this.orders = res.data
            } catch (e) {
                this.errorMessage = e.response.data.message
            }
        },
    },
}
</script>
