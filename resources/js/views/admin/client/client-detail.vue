<template>
    <div class="container" v-if="client">
        <h2><i class="fas fa-fw fa-user"></i> Client: {{ client.name }}</h2>
        <div class="card mt-4">
            <div class="card-body">
                <p>ID: {{ client?.id }}</p>

                <p>Email: {{ client?.email }}</p>

                <p>Tier: {{ client?.tier | getTierNameFromId }} </p>

                <p v-if="client?.platforms?.length">
                    Platform "{{ client?.platforms[0].name }}":
                    <a :href="client?.platforms[0].web_address" target="_blank">{{ client?.platforms[0].web_address }}</a>
                </p>

                <p>Registration Date: {{ client?.created_at | toReadableDate }}</p>

                <p>Notes: {{ client?.notes }}</p>

                <OrdersTable :orders="orders"/>
                <CoursesTable :client-id="client?.id" :courses="courses"/>

                <div class="emails py-4">
                    <h5>Licencing-Exempt Email Addresses:</h5>
                    <Dashboard id="client-exempt-emails" :task-list="emailList" :store-module="module" />
                </div>
            </div>
        </div>
    </div>

</template>

<script>
import Datepicker from "vuejs-datepicker"
import VeeValidate from "vee-validate"
import {getClient, getClientCourses, getClientExemptEmailAddresses, getClientOrderItems} from "../../../api/client"
import {getTierNameFromId, toReadableDate} from "../../../utils/format"
import CoursesTable from "../../../components/CoursesTable.vue"
import OrdersTable from "../../../components/OrdersTable.vue"
import Dashboard from "../../../components/todo-list/Dashboard/Dashboard.vue"
import todoList from "../../../store/modules/clientExemptEmails";
import {removeCurrentIdOnLeave} from "../../../mixins/remove-current-id-on-leave";

Vue.use(VeeValidate);


export default {
    mixins: [removeCurrentIdOnLeave],
    name: 'ClientDetail',
    components: {
        Dashboard,
        OrdersTable,
        CoursesTable,
        Datepicker,
    },
    data: function() {
        return {
            module: todoList,
            client: null,
            courses: [],
            orders: [],
            errorMessage: '',
            emailList: []
        }
    },
    created() {
        this.$store.dispatch('setCurrentId', this.$route.params.client_id)
        this.getClientDetail()
    },
    filters: {
        toReadableDate,
        getTierNameFromId
    },
    methods: {
        async getClientDetail() {
            try {
                let res = await getClient(this.$route.params.client_id)
                this.client = res.data

                res = await getClientCourses(this.$route.params.client_id)
                this.courses = res.data

                res = await getClientOrderItems(this.$route.params.client_id)
                this.orders = res.data

                res = await getClientExemptEmailAddresses(this.$route.params.client_id)
                this.emailList = res.data.map((item) => {
                    return {
                        id: item.email_address,
                        name: item.email_address,
                        status: {
                            done: false,
                            show: false
                        }
                    }
                })
            } catch (e) {
                this.errorMessage = e.response.data.message
            }
        },
    },
}
</script>
