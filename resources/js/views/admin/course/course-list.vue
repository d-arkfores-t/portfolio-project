<template>
    <div class = "container">
        <h2><i class="fas fa-fw fa-book"></i> Courses</h2>

        <div>
            <FilterAndOrderForm @filter="filteredCourses = $event" :collection="allCourses" :order-columns="orderColumns"/>

            <table class="my-table">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Reference Code</th>
                    <th>Sign-up Date</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="(data, index) in displayedItems" :key="index" >
                    <td> <router-link :to="{name: 'course-detail', params: { course_id: data.id }}" type="button" class="list-group-item list-group-item-action">{{ data.name }}</router-link></td>
                    <td>{{ courseTypeNameById(data.course_type) }}</td>
                    <td>{{ data.reference_code }}</td>
                    <td>{{ data.created_at | toReadableDate }}</td>
                    <td><CourseActions :id="data.id"/></td>
                </tr>
                </tbody>
            </table>
            <Pager
                :items="allCourses"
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
import CourseActions from "../../../components/CourseActions.vue";
import {mapActions, mapGetters} from "vuex";
import {toReadableDate} from "../../../utils/format";
import FilterAndOrderForm from "../../../components/forms/FilterAndOrderForm.vue";
import {getCourses} from "../../../api/course";
Vue.use(VeeValidate);


export default {
    name: 'course-app',

    components: {
        FilterAndOrderForm,
        Datepicker,
        Pager,
        CourseActions,
    },

    data: function(){
        return {
            orderColumns: {
                name: 'Name',
                course_type: 'Type',
                created_at: 'Sign-up Date',
                reference_code: 'Ref. Code',
            },
            orderColumn: 'name',
            orderType: 'asc',
            search: '',
            allCourses: [],
            filteredCourses: [],
            errorMessage: '',
            courseID: '',
            items:[],
            perPage: 20,
            currentPage: 1,
            currentCourse: null
        }
    },
    computed: {
        ...mapGetters(['bundleNameById', 'courseTypeNameById']),
        displayedItems() {
            const start = (this.currentPage - 1) * this.perPage
            const end = start + this.perPage

            let courses = this.filteredCourses
            const dataArray = Object.keys(courses).map(val => courses[val])
            return dataArray.slice(start, end)
        },
    },
    created() {
        this.getCourses()
        this.getCourseTypes()
        this.getScormPackages()
    },
    filters: {
        toReadableDate,
    },
    methods: {
        ...mapActions(['getBundles', 'getCourseTypes', 'getScormPackages']),
        async getCourses() {
            try {
                let res = await getCourses()
                this.allCourses = res.data
            } catch (e) {
                console.log('Error!', e)
            }
        },
    },
}
</script>
