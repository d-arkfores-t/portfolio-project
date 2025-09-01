<template>
    <div class="container" v-if="course">
        <SuccessBanner :success="$route.query.updated" action="Course updated."/>
        <h2><i class="fas fa-fw fa-book"></i> Course: {{ course.name }}</h2>
        <CourseActions :id="course.id"/>
        <div class="card mt-4">
            <div class="card-body">
                <p>Short Name: {{ course?.short_name }}</p>
                <p>Reference Code: {{ course?.reference_code }}</p>
                <p>Type: {{ courseTypeNameById(course.course_type) }}</p>
                <p>SCORM Package: {{ course.scorm_package }}</p>
                <p>SCORM Assessment: {{ course.scorm_assessment }}</p>
                <p>Created Date: {{ course.created_at | toReadableDate }}</p>
            </div>
        </div>
    </div>

</template>

<script>

import Datepicker from 'vuejs-datepicker'
import VeeValidate from 'vee-validate';
import {getCourse} from "../../../api/course";
import {mapGetters} from "vuex";
import {toReadableDate} from "../../../utils/format";
import CourseActions from "../../../components/CourseActions.vue";
import {removeCurrentIdOnLeave} from "../../../mixins/remove-current-id-on-leave";
import DownloadButton from "../../../components/DownloadButton.vue";
import SuccessBanner from "../../../components/forms/SuccessBanner.vue";

Vue.use(VeeValidate);


export default {
    mixins: [removeCurrentIdOnLeave],
    name: 'CourseDetail',
    components: {
        SuccessBanner,
        DownloadButton,
        CourseActions,
        Datepicker
    },
    data: function(){
        return {
            course: '',
            section: '',
            errorMessage: '',
            numberOfSections: 4,
        }
    },
    created() {
        this.$store.dispatch('setCurrentId', this.$route.params.course_id)
        this.getCourseDetail()
    },
    filters: {
        toReadableDate
    },
    computed: {
        ...mapGetters(['bundleNameById', 'courseTypeNameById'])
    },
    methods: {
        async getCourseDetail() {
            let res = await getCourse(this.$route.params.course_id)
            this.course = res.data
        },
    },
}
</script>
