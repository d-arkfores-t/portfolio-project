<template>
    <div class = "container">
        <SuccessBanner :success="success" :action="action"/>
        <h2>Create a new Course</h2>
        <p>Add a course to the system to allow clients to activate licences relating to the course.</p>

        <form name="form" @submit.prevent="submitForm">
            <div id="accordion">
                <div class="card">
                    <div id="collapseOne" class="collapse show" >
                        <div class="card-body">
                            <FormGroup title="Full name" id="fullname">
                                <TextInput v-model="fullname" placeholder="Full name" :error="errors.has('FirstName')"/>
                            </FormGroup>

                            <FormGroup title="Short name" id="shortname">
                                <TextInput v-model="shortname" placeholder="Short name" :error="errors.has('ShortName')"/>
                            </FormGroup>

                            <FormGroup title="Reference number" id="referenceNumberGroup">
                                <TextInput v-model="referenceNumber" name="referenceNumber" placeholder="Reference number" :required="false" :error="errors.has('platformURL')"/>
                            </FormGroup>

                            <ScormFieldGroup
                                :scormPackage.sync="scormPackage"
                                :scormAssessment.sync="scormAssessment"
                            />

                            <FormGroup title="Course Type" id="courseType">
                                <SelectInput v-model="courseType" :required="true" name="courseType" placeholder="Select the Course Type" :options="types"/>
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

import Datepicker from 'vuejs-datepicker'
import FormGroup from '../../../components/forms/FormGroup.vue'
import TextInput from '../../../components/forms/fields/TextInput.vue'
import TextAreaInput from '../../../components/forms/fields/TextAreaInput.vue'
import VeeValidate from 'vee-validate'
import Dropdown from "vue-simple-search-dropdown";
import SelectInput from "../../../components/forms/fields/SelectInput.vue"
import SuccessBanner from "../../../components/forms/SuccessBanner.vue"
import {formatLaravelApiError} from "../../../utils/format";
import Accordion from "../../../components/layout/Accordion.vue";
import {createCourse} from "../../../api/course";
import {mapActions, mapGetters} from "vuex";
import ScormFieldGroup from "../../../components/forms/ScormFieldGroup.vue";

Vue.use(VeeValidate)


export default {
    name: 'client-main',
    components: {
        ScormFieldGroup,
        Accordion,
        Dropdown,
        SuccessBanner,
        SelectInput,
        Datepicker,
        FormGroup,
        TextInput,
        TextAreaInput,
    },

    data: function(){
        return {
            success: null,
            action: '',
            fullname: '',
            shortname: '',
            referenceNumber: '',
	        scormPackage: '',
            scormAssessment: '',
            library: '',
            courseType: '',
        }
    },
    computed: {
        ...mapGetters({
            libraries: 'bundles',
	        types: 'courseTypes',
	        scormPackages: 'scormPackages',
        }),
    },
    created() {
        this.getCourseTypes()
    },
    methods: {
        ...mapActions(['getBundles', 'getCourseTypes']),
        async submitForm(e) {
            e.preventDefault()

            let attrs = {
                'name': this.fullname,
                'short_name': this.shortname,
                'course_type' : this.courseType,
	            'scorm_package': this.scormPackage,
                'scorm_assessment': this.scormAssessment,
	            'reference_code': this.referenceNumber,
            }

            try {
                let res = await createCourse(attrs)

                if (res.status == 201) {
                    this.success = true
                    this.action = 'Course Created.'
                }
            } catch (e) {
                this.success = false
                console.log(e.response.data)
                this.action = formatLaravelApiError(e)
                return
            }
        },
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
