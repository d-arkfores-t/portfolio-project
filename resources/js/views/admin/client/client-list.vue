<template>
    <div class = "container">
        <h2><i class="fas fa-fw fa-user"></i> Clients</h2>


        <div>
            <FilterAndOrderForm @filter="filteredClients = $event" :collection="clients" :order-type="orderType" :order-columns="orderColumns"/>

            <table class="my-table">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Site URL</th>
                    <th>Date Created</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="(data, index) in displayedItems" :key="index" >
                    <td>
                        {{ data?.name }}
                    </td>
                    <td>
                        <span v-if="data?.id">{{ data?.id }}</span>
                    </td>
                    <td>
                        <span v-if="data?.email?.length">{{ data?.email }}</span>
                    </td>
                    <td>
                        <span v-if="data?.platforms?.length">{{ data?.platforms[0].web_address }}</span>
                    </td>
                    <td>
                        <span v-if="data?.created_at?.length">{{ data?.created_at | toReadableDate }}</span>
                    </td>
                </tr>
                </tbody>
            </table>
            <Pager
                :items="clients"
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
Vue.use(VeeValidate);

export default {
    name: 'course-app',

    components: {
        FilterAndOrderForm,
        Datepicker,
        Pager
    },

    data: function(){
        return {
            orderColumns: {
                name: 'Name',
                email: 'Email',
                created_at: 'Date Created',
            },
            orderColumn: 'name',
            orderType: 'asc',
            search: '',
            filteredClients: [],
            errorMessage: '',
            courseID: '',
            items:[],
            perPage: 20,
            currentPage: 1,
        }
    },
    computed: {
        ...mapGetters(['clients']),
        displayedItems() {
            const start = (this.currentPage - 1) * this.perPage
            const end = start + this.perPage

            let clients = this.filteredClients
            const dataArray = Object.keys(clients).map(val => clients[val])
            return  dataArray.slice(start, end)
        },
    },
    filters: {
        toReadableDate
    },
    created() {
        this.$store.dispatch('getClients')
    },
}
</script>

