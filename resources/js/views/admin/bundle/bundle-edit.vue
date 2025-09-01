<template>
    <div class="container" v-if="bundle">
        <SuccessBanner :success="successMessage" :action="successMessage"/>
        <h2><i class="fas fa-fw fa-box"></i> <strong>Edit Bundle</strong>: {{ bundle.name }}</h2>
        <form @submit.prevent="updateBundle">
            <div class="card mt-4">
                <div class="card-body">
                    <FormGroup title="Name" id="name">
                        <TextInput v-model="bundle.name" placeholder="Name" :error="errors.has('name')"/>
                    </FormGroup>

                    <FormGroup title="Description" id="description">
                        <TextAreaInput v-model="bundle.description" placeholder="Description" :error="errors.has('description')"/>
                    </FormGroup>

                    <FormGroup title="Courses" id="courses">
                        <CourseCheckboxesInput v-model="bundle.courses" :courses="courses"/>
                    </FormGroup>
                </div>
            </div>

            <div class="form-group row">
                <div class="col-sm-10 mt-3">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</template>

<script>
import VeeValidate from "vee-validate";
import { getBundle, updateBundle } from "../../../api/bundle";
import FormGroup from "../../../components/forms/FormGroup.vue";
import TextInput from "../../../components/forms/fields/TextInput.vue";
import TextAreaInput from "../../../components/forms/fields/TextAreaInput.vue";
import CourseCheckboxesInput from "../../../components/forms/fields/CourseCheckboxesInput.vue";
import SuccessBanner from "../../../components/forms/SuccessBanner.vue";
import {mapActions, mapGetters} from "vuex";

Vue.use(VeeValidate);

export default {
    name: 'bundleEdit',
    components: {
        SuccessBanner,
        FormGroup,
        TextInput,
        TextAreaInput,
        CourseCheckboxesInput,
    },
    data() {
        return {
            bundle: null,
            errorMessage: '',
        };
    },
    computed: {
        ...mapGetters(['courses']),
        successMessage() {
            if (this.$route.query.updated) {
                return 'Bundle updated.';
            }
            return null;
        },
    },
    created() {
        this.$store.dispatch('setCurrentId', this.$route.params.bundle_id);
        this.getBundleDetail();
        this.getCourses();
    },
    methods: {
        ...mapActions(['getCourses']),
        async getBundleDetail() {
            try {
                const res = await getBundle(this.$route.params.bundle_id);
                this.bundle = res.data;
            } catch (e) {
                this.errorMessage = e.response.data.message;
            }
        },
        async updateBundle() {
            try {
                await updateBundle(this.$route.params.bundle_id, {
                    name: this.bundle.name,
                    description: this.bundle.description,
                    courses: this.bundle.courses
                });
                await this.$router.push({
                    name: 'bundle-detail',
                    params: {bundle_id: this.$route.params.bundle_id},
                    query: {updated: true}
                });
            } catch (e) {
                this.errorMessage = e.response.data.message;
            }
        }
    },
};
</script>
