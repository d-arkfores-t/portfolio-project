<template>
    <div class = "container">
        <h2><i :class="'fas fa-fw ' + faIconClass"></i> <strong>{{ type }}</strong> Connectors</h2>
        <p>{{ description }}</p>
        <div>
            <FilterAndOrderForm @filter="filteredConnectors = $event" :collection="connectors" :order-columns="orderColumns"/>

            <table class="my-table">
                <thead>
                <tr>
                    <th>Connector Name</th>
                    <th v-if="isCustomConnector">Course</th>
                    <th v-else>Bundle</th>
                    <th>Client</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="(data, index) in displayedItems" :key="index">
                    <td>
                        <router-link :to="{name: 'connector-detail', params: { connector_id: data?.id }}" type="button" :class="{suspended: data.suspended }" class="list-group-item list-group-item-action">{{ data.name }}</router-link>
                    </td>
                    <td>
                        <span v-if="data?.course">{{ data.course?.name }}</span>
                        <span v-else-if="data?.bundle">{{ data.bundle?.name }}</span>
                    </td>
                    <td>
                        <span v-if="data?.client">{{ data.client?.name }}</span>
                    </td>
                    <td>
                        <ConnectorActions :id="data.id"/>
                    </td>
                </tr>
                </tbody>
            </table>
            <Pager
                :items="connectors"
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
import ConnectorActions from "../../../components/ConnectorActions.vue";
import {CONSTANTS} from "../../../constants";
Vue.use(VeeValidate);

export default {
    name: 'course-app',

    components: {
        ConnectorActions,
        FilterAndOrderForm,
        Datepicker,
        Pager
    },

    data: function(){
        return {
            orderColumns: {
                name: 'Name',
                course: 'Course',
                client_name: 'Client',
            },
            orderColumn: 'name',
            orderType: 'asc',
            search: '',
            filteredConnectors: [],
            errorMessage: '',
            items:[],
            perPage: 20,
            currentPage: 1,
        }
    },
    computed: {

        ...mapGetters(['predefinedConnectors', 'customConnectors']),
        connectors() {
            if (this.isCustomConnector) {
                return this.customConnectors;
            } else {
                return this.predefinedConnectors;
            }
        },
        type() {
            return this.isCustomConnector ? 'Custom' : 'Pre-defined'
        },
        description() {
            if (this.isCustomConnector) {
                return 'Custom connectors associate with Access Licencing, Custom Bundles, and Single Course orders.'
            }

            return 'Pre-defined connectors associate exclusively with Pre-defined Bundle orders.'
        },
        faIconClass() {
            return this.isCustomConnector ? 'fa-shapes' : 'fa-th-large'
        },
        isCustomConnector() {
            return this.$route.name === CONSTANTS.CONNECTOR_ROUTE.CUSTOM.LIST
        },
        displayedItems() {
            const start = (this.currentPage - 1) * this.perPage
            const end = start + this.perPage

            let connectors = this.filteredConnectors
            const dataArray = Object.keys(connectors).map(val => connectors[val])
            return  dataArray.slice(start, end)
        },
    },
    created() {
        this.$store.dispatch('getConnectors')
    },
}
</script>

<style scoped>
.suspended {
    background: indianred;
    color: white !important;
    font-weight: bold;
}
</style>

