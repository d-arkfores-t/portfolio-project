<template>
    <div class="container">
        <SuccessBanner :success="success" :action="action" />

        <h2><i class="fas fa-fw fa-shopping-basket"></i> Create a new <strong>Course</strong> Order</h2>

        <form @submit.prevent="submitOrderForm">
            <div class="card">
                <div class="card-body">
                    <FormGroup title="Client" id="clientSelect">
                        <SelectInput
                            v-model="clientID"
                            name="clientID"
                            placeholder="Select a client"
                            :options="clients"
                        />
                    </FormGroup>

                    <FormGroup title="Order ID" id="orderID">
                        <TextInput
                            v-model="orderID"
                            name="orderID"
                            :error="errors.has('orderID')"
                        />
                    </FormGroup>

                    <FormGroup title="Order Name" id="orderName">
                        <TextInput
                            v-model="orderName"
                            name="orderName"
                            :error="errors.has('orderName')"
                        />
                    </FormGroup>

                    <FormGroup title="Licence Type" id="licenceTypeSelect">
                        <SelectInput
                            v-model="selectedLicenceType"
                            name="licenceType"
                            placeholder="Licence Type"
                            :options="licenceTypes"
                        />
                    </FormGroup>

                    <FormGroup title="Number of Licences" id="licences">
                        <NumberInput
                            v-model="quantity"
                            name="quantity"
                            :error="errors.has('typeNumber')"
                        />
                    </FormGroup>

                    <FormGroup title="Course Type" id="courseType">
                        <SelectInput
                            v-model="selectedCourseType"
                            name="courseType"
                            placeholder="Select a Course Type"
                            :options="courseTypes"
                        />
                    </FormGroup>

                    <FormGroup title="Courses" id="courses">
                        <CheckboxesInput
                            v-model="checkedCourses"
                            :options="courses"
                            name="courses"
                        />
                    </FormGroup>

                    <FormGroup title="Contract Start Date" id="startDate">
                        <Datepicker
                            v-model="contractStartDate"
                            :format="toReadableDate"
                            name="datepickerstart"
                            placeholder="yyyy-mm-dd"
                            input-class="form-control"
                        />
                    </FormGroup>

                    <!-- If you'd like to show end date only under certain conditions -->
                    <FormGroup
                        v-if="selectedLicenceType === 'bundle'"
                        title="Contract End Date"
                        id="endDate"
                    >
                        <Datepicker
                            v-model="contractEndDate"
                            :format="toReadableDate"
                            name="datepickerend"
                            placeholder="yyyy-mm-dd"
                            input-class="form-control"
                        />
                    </FormGroup>
                </div>
            </div>

            <div class="form-group row mt-3">
                <div class="col-sm-10">
                    <button type="submit" :disabled="submitDisabled" class="btn btn-primary">
                        Submit
                    </button>
                </div>
            </div>
        </form>
    </div>
</template>

<script>
import Vue from 'vue'
import VeeValidate from 'vee-validate'
import Datepicker from 'vuejs-datepicker'
import { mapGetters } from 'vuex'

import FormGroup from "../../../../components/forms/FormGroup.vue"
import SelectInput from "../../../../components/forms/fields/SelectInput.vue"
import TextInput from "../../../../components/forms/fields/TextInput.vue"
import NumberInput from "../../../../components/forms/fields/NumberInput.vue"
import CheckboxesInput from "../../../../components/forms/fields/CheckboxGroupInput.vue"
import SuccessBanner from "../../../../components/forms/SuccessBanner.vue"

import { toReadableDate, formatLaravelApiError } from "../../../../utils/format"
import { scrollToTop } from "../../../../mixins/scroll-to-top"
import { getCoursesByType } from "../../../../api/course"
import { createOrder } from "../../../../api/order"

Vue.use(VeeValidate)

export default {
    name: "CourseOrderForm",
    mixins: [scrollToTop],
    components: {
        SuccessBanner,
        FormGroup,
        SelectInput,
        TextInput,
        NumberInput,
        CheckboxesInput,
        Datepicker
    },
    data() {
        return {
            success: null,
            action: null,
            loading: false,

            clientID: null,
            orderID: null,
            orderName: "",
            selectedLicenceType: "bundle",
            quantity: 0,
            selectedCourseType: "wdt",
            checkedCourses: [],
            contractStartDate: "",
            contractEndDate: "",

            courses: [],
        }
    },
    computed: {
        ...mapGetters(["clients", "courseTypes"]),
        licenceTypes() {
            return [
                { id: "bundle", name: "Bundle Licences" },
                { id: "access", name: "Access Licences" },
            ]
        },
        submitDisabled() {
            // example rule: must have at least one course selected
            return this.loading || !this.checkedCourses.length
        },
    },
    created() {
        this.$store.dispatch('getClients')
        this.$store.dispatch('getCourseTypes')
        this.getCoursesForType(this.selectedCourseType)
    },
    watch: {
        selectedCourseType(newType) {
            this.getCoursesForType(newType)
        },
    },
    methods: {
        toReadableDate,
        async getCoursesForType(type) {
            try {
                const res = await getCoursesByType(type)
                this.courses = res.data
            } catch (error) {
                console.error("Error fetching courses:", error)
            }
        },
        async submitOrderForm() {
            this.loading = true

            const payload = {
                client_id: this.clientID,
                order_id: this.orderID,
                name: this.orderName,
                order_type: "course", // fixed for this form
                licence_type: this.selectedLicenceType,
                total_licences: this.quantity,
                course_type: this.selectedCourseType,
                courses: this.checkedCourses,
                contract_start_date: this.contractStartDate
                    ? this.contractStartDate.toISOString()
                    : null,
            }

            if (this.contractEndDate) {
                payload.contract_end_date = this.contractEndDate.toISOString()
            }

            try {
                await createOrder(payload)
                this.success = true
                this.action = "Course order created."
            } catch (error) {
                this.success = false
                this.action = formatLaravelApiError(error)
            } finally {
                this.scrollToTop()
                this.loading = false
            }
        },
    },
}
</script>
