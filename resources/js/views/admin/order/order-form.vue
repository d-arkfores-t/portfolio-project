<template>
    <div class="container">
        <SuccessBanner :success="success" :action="action"/>
        <h2><i class="fas fa-fw fa-shopping-basket"></i> Create a new Order-item</h2>

        <form name="form" @submit.prevent="submitOrderForm">
            <div id="orderForm">
                <div class="card">
                    <div id = "collapseOne" class="collapse show" >
                        <div class="card-body">
                            <FormGroup title="Order Type" id="orderTypeSelect">
                                <SelectInput v-model="selectedOrderType" name="orderType" placeholder="Order Type" :options="orderTypes"/>
                            </FormGroup>

                            <FormGroup title="Client" id="clientSelect">
                                <SelectInput v-model="clientID" name="clientID" placeholder="Select a client" :options="clients"/>
                            </FormGroup>

                            <FormGroup title="Order ID" id="orderID">
                                <TextInput v-model="orderID" name="orderID" :error="errors.has('orderID')"/>
                            </FormGroup>

                            <FormGroup title="Order Name" id="orderName">
                                <TextInput v-model="orderName" name="orderName" :error="errors.has('orderName')"/>
                            </FormGroup>

                            <div class="platform-group" v-if="selectedOrderType === 'platform'">
                                <FormGroup title="Platform" id="platform">
                                    <RadioInput v-model="selectedTier" :options="platformTier" name="tierRadioOptions"/>
                                </FormGroup>

                                <FormGroup title="Platform name" id="platformName">
                                    <TextInput v-model="platformName" name="platformName"
                                               :error="errors.has('platformName')"/>
                                </FormGroup>

                                <FormGroup title="Platform URL" id="platformURL" v-if="notSharedTier">
                                    <UrlInput v-model="platformURL" name="platformURL"
                                              :error="errors.has('platformURL')"/>
                                </FormGroup>
                            </div>

                            <div class="licence-group" v-if="selectedOrderType === 'course' || selectedOrderType === 'bundle'">
                                <FormGroup title="Licence Type" id="licenceTypeSelect">
                                    <SelectInput v-model="selectedLicenceType" name="licenceType" placeholder="Licence Type" :options="licenceTypes"/>
                                </FormGroup>

                                <FormGroup title="Licences" id="licences">
                                    <div class="col-sm-6 p-0" id="quantityContainer">
                                        <NumberInput v-model="quantity" name="quantity" :error="errors.has('typeNumber')"/>
                                    </div>
                                </FormGroup>
                            </div>

                            <div id="courseGroup" v-if="selectedOrderType === 'course'">
                                <FormGroup title="Course Type" id="courseType">
                                    <SelectInput v-model="selectedCourseType" name="courseType" placeholder="Select a Course Type" :options="courseTypes"/>
                                </FormGroup>

                                <FormGroup title="Courses" id="courses">
                                    <CheckboxesInput v-model="checkedCourses" :options="courses" name="courses"/>
                                </FormGroup>
                            </div>

                            <FormGroup v-if="selectedOrderType === 'bundle'" title="Bundle" id="bundle">
                                <SelectInput v-model="selectedBundle" :required="false" name="bundle" placeholder="Select a Bundle" :options="bundles"/>
                            </FormGroup>

                            <FormGroup title="Contract start date" id="startDate">
                                <div class='col-sm-6 date' id='datetimepicker1'>
                                    <Datepicker
                                        v-model="contractStartDate"
                                        ref="startdateref"
                                        id="startDatePicker"
                                        :format="toReadableDate"
                                        :required="true"
                                        :typeable="true"
                                        name="datepickerstart"
                                        placeholder="yyyy-mm-dd"
                                        input-class="form-control">
                                    </Datepicker>
                                </div>
                            </FormGroup>

                            <FormGroup v-if="selectedLicenceType == 'bundle' || selectedOrderType == 'platform'" title="Contract end date" id="endDate">
                                <div class='col-sm-6 date' id='datetimepicker2'>
                                    <Datepicker
                                        v-model="contractEndDate"
                                        ref="enddateref"
                                        id="endDatePicker"
                                        :format="toReadableDate"
                                        :required="false"
                                        :typeable="true"
                                        name="datepickerend"
                                        placeholder="yyyy-mm-dd"
                                        input-class="form-control">
                                    </Datepicker>
                                </div>
                            </FormGroup>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group row">
                <div class="col-sm-10">
                    <button type="submit" :disabled="submitDisabled" class="btn btn-primary">Submit</button>
                </div>
            </div>

        </form>
    </div>

</template>

<script>

import Datepicker from 'vuejs-datepicker'
import VeeValidate from 'vee-validate';
import FormGroup from "../../../components/forms/FormGroup.vue";
import SelectInput from "../../../components/forms/fields/SelectInput.vue";
import CheckboxesInput from "../../../components/forms/fields/CheckboxGroupInput.vue";
import TextInput from "../../../components/forms/fields/TextInput.vue";
import RadioInput from "../../../components/forms/fields/RadioInput.vue";
import NumberInput from "../../../components/forms/fields/NumberInput.vue";
import {mapGetters} from "vuex";
import {formatArrayForSelectInput, formatLaravelApiError, getTierMapping, toReadableDate} from "../../../utils/format";
import SuccessBanner from "../../../components/forms/SuccessBanner.vue";
import {createOrder} from "../../../api/order";
import {getCoursesByType} from "../../../api/course";
import UrlInput from "../../../components/forms/fields/UrlInput.vue";
import Dropdown from "vue-simple-search-dropdown";
import {scrollToTop} from "../../../mixins/scroll-to-top";

Vue.use(VeeValidate);
export default {
    name: 'orderForm',
    mixins: [scrollToTop],
    components: {
        UrlInput,
        SuccessBanner,
        NumberInput,
        TextInput,
        FormGroup,
        SelectInput,
        CheckboxesInput,
        RadioInput,
        Datepicker,
        Dropdown,
    },

    data: function() {
        return {
            success: null,
            action: null,
            loading: false,
            clientName: '',
            clientID: null,
            orderID: null,
            orderName: '',
            platformName: '',
            platformURL: '',
            platformTier: getTierMapping(true),
            licenceTypes: [
                {id: 'bundle', name: 'Bundle Licences'},
                {id: 'access', name: 'Access Licences'},
            ],
            orderTypes: [
                {id: 'platform', name: 'Platform'},
                {id: 'bundle', name: 'Pre-defined Bundle'},
                {id: 'course', name: 'Courses'},
            ],
            selectedOrderType: 'course',
            selectedLicenceType: 'bundle',
            selectedCourseType: 'wdt',
            selectedBundle: '',
            selectedTier: '',
            subnavHeight: '100%',
            checkedCourses: [],
            contractLength: 1,
            courses: null,
            quantity: 0,
            contractStartDate:'',
            contractEndDate:'',
            lastSubmitHash: '',
        }
    },
    created() {
        this.$store.dispatch('getClients')
        this.$store.dispatch('getCourseTypes')
        this.$store.dispatch('getBundles')
        this.getCoursesForType(this.selectedCourseType)
    },
    filters: {
        formatArrayForSelectInput,
    },
    computed: {
        ...mapGetters(['clients', 'courseTypes', 'bundles']),
        notSharedTier() {
            return this.selectedTier !== 'tier_1'
        },
        isDuplicateSubmit() {
            return this.lastSubmitHash === this.createSubmitHash()
        },
        submitDisabled() {
            return (!this.checkedCourses.length && this.selectedOrderType === 'course') || this.loading
        },
    },
    watch: {
        selectedTier() {
            this.checkedCourses = []
        },
        selectedOrderType() {
            this.selectedTier = ''
            this.platformName = ''
            this.platformURL = ''
            this.selectedCourseType = ''
            this.checkedCourses = []
            this.selectedLicenceType = ''
        },
        selectedCourseType(val) {
            this.getCoursesForType(val)
        }
    },
    methods: {
        formatArrayForSelectInput,
        createSubmitHash() {
            return JSON.stringify({
                clientID: this.clientID,
                orderID: this.orderID,
                orderName: this.orderName,
                platformName: this.platformName,
                platformURL: this.platformURL,
                selectedBundle: this.selectedBundle,
                selectedTier: this.selectedTier,
                selectedCourseType: this.selectedCourseType,
                contractStartDate: this.contractStartDate,
                contractEndDate: this.contractEndDate,
                quantity: this.quantity,
                checkedCourses: this.checkedCourses,
            })
        },
        // file function
        toReadableDate,
        selectFile(e) {
            this.file = e.target.files[0];
        },
        async getCoursesForType(type) {
            let res = await getCoursesByType(type)
            this.courses = res.data
        },
        async submitOrderForm(e) {
            this.loading = true
            e.preventDefault();

            if (this.isDuplicateSubmit) {
                if (!confirm('It looks like you have already submitted this order. Are you sure you want to submit again?')) {
                    this.loading = false
                    return
                }
            }

            let data = {
                client_id: this.clientID,
                order_id: this.orderID,
                name: this.orderName,
                order_type: this.selectedOrderType,
                platform: this.selectedTier,
                platform_name: this.platformName,
                contract_start_date: this.contractStartDate?.toISOString(),
            }

            if (this.contractEndDate) {
                data.contract_end_date = this.contractEndDate
            }

            if (this.selectedBundle !== '') {
                data.bundle_id = this.selectedBundle
            }

            if (this.selectedTier === '') {
                data.total_licences = this.quantity
            }

            if (this.selectedLicenceType !== '') {
                data.licence_type = this.selectedLicenceType
            }

            if (this.selectedCourseType !== '') {
                data.course_type = this.selectedCourseType
            }

            if (this.platformURL !== '') {
                data.platform_web_address = this.platformURL;
            }

            if (this.checkedCourses.length) {
                data.courses = this.checkedCourses
            }

            try {
                await createOrder(data)
                this.success = true
                this.action = 'Order processed.'
                this.lastSubmitHash = this.createSubmitHash()
            } catch (e) {
                console.log('Error! ', e.message)
                this.success = false
                this.action = formatLaravelApiError(e)
            }

            this.scrollToTop()
            this.loading = false
        },
    },
}
</script>
