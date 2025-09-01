<template>
    <div class = "container">
        <h2> Edit course {{ $route.params.course_id }} </h2>

        <form name="form" @submit.prevent="AddCourse" v-if="course">
            <div id="accordion">
                <div class="card">
                    <div id="collapseOne" class="collapse show" >
                        <div class="card-body">
                            <FormGroup title="Course full name" id="fullname">
                                <TextInput v-model="form.fullname" :error="errors.has('FirstName')"/>
                            </FormGroup>

                            <FormGroup title="Course short name" id="shortname">
                                <TextInput v-model="form.shortname" :error="errors.has('ShortName')"/>
                            </FormGroup>

                            <FormGroup title="Course reference code" id="refCode">
                                <TextInput v-model="form.reference_code" :error="errors.has('refCode')"/>
                            </FormGroup>

                            <ScormFieldGroup
                                :scormPackage.sync="form.scorm_package"
                                :scormAssessment.sync="form.scorm_assessment"
                            />

                            <FormGroup title="Course Type" id="courseType">
                                <SelectInput v-model="form.type" :required="true" name="courseType" placeholder="Select the Course Type" :options="types"/>
                            </FormGroup>
                        </div>
                    </div>
                 </div>
            </div>

            <div class="form-group row">
                <div class="col-sm-10 mt-3">
                    <button type="submit" class="btn btn-primary" >Submit</button>
                </div>
            </div>
        </form>
    </div>

</template>

<script>

import Accordion from "../../../components/layout/Accordion.vue"
import FormGroup from "../../../components/forms/FormGroup.vue"
import TextInput from "../../../components/forms/fields/TextInput.vue"
import Datepicker from 'vuejs-datepicker'
import VeeValidate from 'vee-validate'
import SelectInput from "../../../components/forms/fields/SelectInput.vue"
import { mapActions } from 'vuex'
import {mapGetters} from 'vuex';
import SuccessBanner from "../../../components/forms/SuccessBanner.vue";
import {formatLaravelApiError} from "../../../utils/format";
import {getCourse, updateCourse} from "../../../api/course";
import ScormFieldGroup from "../../../components/forms/ScormFieldGroup.vue";
import {removeCurrentIdOnLeave} from "../../../mixins/remove-current-id-on-leave";
Vue.use(VeeValidate)


export default {
    mixins: [removeCurrentIdOnLeave],
    name: 'course-edit',
    components: {
        ScormFieldGroup,
        SuccessBanner,
        SelectInput,
        Datepicker,
        Accordion,
        FormGroup,
        TextInput,
    },

    data: function() {
        return {
            success: null,
            action: '',
            submitted: false,
            form: {
                fullname: '',
                shortname: '',
                reference_code: '',
                type: '',
                scorm_package: '',
                scorm_assessment: '',
            },
            course: '',
        }
    },
    created() {
        this.$store.dispatch('setCurrentId', this.$route.params.course_id)
        this.getCourseDetail()
        this.getBundles()
        this.getCourseTypes()
    },
    methods: {
        ...mapActions(['getBundles', 'getCourseTypes']),
        AddCourse() {
            this.$validator.validate().then(async isValid => {
                let attrs = {}

                const propertyMapping = {
                    name: 'fullname',
                    short_name: 'shortname',
                    reference_code: 'reference_code',
                    course_type: 'type',
                    scorm_package: 'scorm_package',
                    scorm_assessment: 'scorm_assessment'
                };

                // Iterate over the mapping and update changed values
                for (const [courseProp, formProp] of Object.entries(propertyMapping)) {
                    if (this.course[courseProp] !== this.form[formProp]) {
                        attrs[courseProp] = this.form[formProp];
                    }
                }

                if (!_.isEmpty(attrs)) {
                    try {
                        let response = await updateCourse(this.$route.params.course_id, attrs)

                        if (response.status == 204) {
                            this.$router.push({
                                name: 'course-detail',
                                params: { course_id: this.$route.params.course_id },
                                query: { updated: 1 }
                            });
                        }
                    } catch (e) {
                        this.action = formatLaravelApiError(e)
                        this.success = false
                        return
                    }
                }
            })
        },
        async getCourseDetail() {
            let res = await getCourse(this.$route.params.course_id)
            console.log(res)
            this.course = res.data
        },
    },
    computed: {
        ...mapGetters({
            types: 'courseTypes',
        }),
    },
    watch: {
        course: {
            handler(val) {
                this.form.fullname = val.name
                this.form.shortname = val.short_name
                this.form.reference_code = val.reference_code
                this.form.type = val.course_type
                this.form.scorm_package = val.scorm_package
                this.form.scorm_assessment = val.scorm_assessment
            },
            deep: true
        }
    }
}
</script>

<style>
.form-group .search-select.dropdown .dropdown-input {
    display: block;
    width: 100%;
    max-width: none !important;
    height: calc(1.5em + 0.75rem + 2px);
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.5;
    color: #6e707e;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #d1d3e2;
    border-radius: 0.35rem;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    word-wrap: normal;
    margin: 0;
    font-family: inherit;
    font-size: inherit;
    line-height: inherit;
}
.form-group .search-select.dropdown .dropdown-content .dropdown-item {
    font-size: .9rem !important;
}
</style>
