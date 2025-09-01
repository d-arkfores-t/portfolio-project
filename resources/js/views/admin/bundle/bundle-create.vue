<template>
    <div class="container">
        <SuccessBanner :success="success" :action="action"/>
        <h2><i class="fas fa-fw fa-box"></i>  Create a new <strong>Pre-defined</strong> Bundle</h2>
        <p>Add a bundle to the system and assign courses to it.</p>

        <form name="form" @submit.prevent="createBundle">
            <div id="accordion">
                <div class="card">
                    <div id="collapseOne" class="collapse show">
                        <div class="card-body">
                            <FormGroup title="Name" id="name">
                                <TextInput v-model="name" placeholder="Name" :error="errors.has('name')"/>
                            </FormGroup>

                            <FormGroup title="Description" id="description">
                                <TextAreaInput v-model="description" placeholder="Description" :error="errors.has('description')"/>
                            </FormGroup>

                            <FormGroup title="Courses" id="courses">
                                <CourseCheckboxesInput v-model="selectedCourses" :courses="courses"/>
                            </FormGroup>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group row">
                <div class="col-sm-10 mt-3">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
        </form>
    </div>
</template>

<script>
import { createBundle } from "../../../api/bundle";
import FormGroup from '../../../components/forms/FormGroup.vue';
import TextInput from '../../../components/forms/fields/TextInput.vue';
import TextAreaInput from '../../../components/forms/fields/TextAreaInput.vue';
import CourseCheckboxesInput from '../../../components/forms/fields/CourseCheckboxesInput.vue';
import SuccessBanner from '../../../components/forms/SuccessBanner.vue';
import { formatLaravelApiError } from '../../../utils/format';
import VeeValidate from 'vee-validate';
import {mapActions, mapGetters} from "vuex";

Vue.use(VeeValidate);

export default {
    name: 'bundle-create',
    components: {
        FormGroup,
        TextInput,
        TextAreaInput,
        CourseCheckboxesInput,
        SuccessBanner,
    },
    data() {
        return {
            success: null,
            action: '',
            name: '',
            description: '',
            selectedCourses: [],
        };
    },
    created() {
        this.getCourses();
    },
    computed: {
        ...mapGetters(['courses']),
    },
    methods: {
        ...mapActions(['getCourses']),
        async createBundle() {
            try {
                const res = await createBundle({
                    name: this.name,
                    description: this.description,
                    courses: this.selectedCourses
                });
                console.log(res)
                await this.$router.push({
                    name: 'bundle-detail',
                    params: {bundle_id: res.data.id},
                    query: {created: 1}
                });
            } catch (error) {
                this.success = false;
                this.action = formatLaravelApiError(error);
                console.error('Error creating bundle:', error);
            }
        }
    }
};
</script>
