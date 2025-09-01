<template>
    <div class = "container">
        <SuccessBanner :success="success" :action="action"/>
        <h2><i :class="'fas fa-fw ' + faIconClass"></i> Create a new <strong>{{ type }}</strong> Connector</h2>
        <p>Add a connector to the system to register a course with a client, in order to download client-specific SCORM Connector Archives.</p>
        <p>{{ description }}</p>

        <form name="form" @submit.prevent="submitForm">
            <div id="accordion">
                <div class="card">
                    <div id="collapseOne" class="collapse show" >
                        <div class="card-body">
                            <FormGroup title="Name" id="name">
                                <TextInput v-model="name" placeholder="Name" :error="errors.has('Name')"/>
                            </FormGroup>

                            <FormGroup v-if="isCustomConnector" title="Course" id="course">
                                <Dropdown
                                    v-if="courses"
                                    v-on:selected="(selected) => course = selected.id"
                                    :options="courses"
                                    :disabled="false"
                                    class="search-select dropdown"
                                    id="courseDropdown"
                                    name="coursesDropdown"
                                    :maxItem="500"
                                    placeholder="Select a course">
                                </Dropdown>
                            </FormGroup>

                            <FormGroup v-else title="Bundle" id="bundle">
                                <Dropdown
                                    v-on:selected="(selected) => bundle = selected.id"
                                    :options="bundles"
                                    :disabled="false"
                                    required
                                    class="search-select dropdown"
                                    id="bundleDropdown"
                                    name="bundlesDropdown"
                                    :maxItem="500"
                                    placeholder="Select a Bundle">
                                </Dropdown>
                            </FormGroup>

                            <FormGroup title="Client" id="client">
                                <Dropdown
                                    v-if="clients"
                                    v-on:selected="(selected) => client = selected.id"
                                    :options="clients"
                                    :disabled="false"
                                    class="search-select dropdown"
                                    id="clientDropdown"
                                    name="clientsDropdown"
                                    :maxItem="500"
                                    placeholder="Select a client">
                                </Dropdown>
                            </FormGroup>

                            <FormGroup title="Order-items" id="orderItems">
                                <CheckboxesInput v-model="selectedOrderItems" :options="orderItems" name="orderItems"/>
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
import {formatArrayForSelectInput, formatLaravelApiError} from "../../../utils/format";
import Accordion from "../../../components/layout/Accordion.vue";
import {mapActions, mapGetters} from "vuex";
import ScormFieldGroup from "../../../components/forms/ScormFieldGroup.vue";
import {createConnector} from "../../../api/connector";
import {CONSTANTS} from "../../../constants";
import {getClientOrderItems} from "../../../api/client";
import CheckboxesInput from "../../../components/forms/fields/CheckboxGroupInput.vue";
import _ from "lodash";

Vue.use(VeeValidate)


export default {
    name: 'client-main',
    components: {
        CheckboxesInput,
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
    data: function() {
        return this.getDefaultData()
    },
    watch: {
        '$route.name': {
            immediate: true,
            handler(newId, oldId) {
                Object.assign(this.$data, this.getDefaultData());
            },
        },
        client: 'getOrderItems',
        bundle: 'getOrderItems',
    },
    computed: {
        ...mapGetters([
            'clients',
            'courses',
            'bundles',
        ]),
        type() {
            return this.isCustomConnector ? 'Custom' : 'Pre-defined'
        },
        description() {
            if (this.isCustomConnector) {
                return 'Custom connectors associate with Access Licencing, Custom Bundles, and Single Course orders.'
            }

            return 'Pre-defined connectors associate exclusively with Pre-defined Bundle orders.'
        },
        faIconClass() {
            return this.isCustomConnector ? 'fa-shapes' : 'fa-th-large'
        },
        isCustomConnector() {
            return this.$route.name === CONSTANTS.CONNECTOR_ROUTE.CUSTOM.CREATE
        },
    },
    created() {
        this.getClients()
        this.getCourses()
        this.getBundles()
    },
    methods: {
        ...mapActions(['getClients', 'getCourses', 'getBundles']),
        getDefaultData() {
            return {
                success: null,
                action: '',
                name: null,
                course: null,
                bundle: null,
                client: null,
                orderItems: [],
                selectedOrderItems: [],
            }
        },
        async getOrderItems() {
            if ((!this.isCustomConnector && this.client && (this.bundle || this.course)) || (this.isCustomConnector && this.client)) {
                let courseArr = this.course ? [this.course] : null
                let res = await getClientOrderItems(this.client, this.bundle, courseArr)
                this.orderItems = res.data
            }
            return []
        },
        async submitForm(e) {
            e.preventDefault() // Prevent the default form submission behavior

            // Prepare the attributes for the connector
            let attrs = {
                'name': this.name,
                'client_id': this.client,
                'order_item_ids': this.selectedOrderItems,
            }

            // Add course_id or bundle_id based on the connector type
            if (this.isCustomConnector) {
                attrs.course_id = this.course
            } else {
                attrs.bundle_id = this.bundle
            }

            // Set the connector type based on the route
            if (this.$route.name === CONSTANTS.CONNECTOR_ROUTE.PREDEFINED.CREATE) {
                attrs.type = CONSTANTS.CONNECTOR_TYPE.PREDEFINED;
            } else if (this.$route.name === CONSTANTS.CONNECTOR_ROUTE.CUSTOM.CREATE) {
                attrs.type = CONSTANTS.CONNECTOR_TYPE.CUSTOM;
            }

            // Validate required fields
            if (!attrs.name || !this.client || (!this.course && !this.bundle)) {
                this.success = false
                this.action = 'Please fill out all fields.'
                return
            }

            try {
                // Attempt to create the connector
                let res = await createConnector(attrs)

                // If successful, navigate to the connector detail page
                if (res.status == 201) {
                    this.$router.push({
                        name: 'connector-detail',
                        params: { connector_id: res.data.id },
                        query: { created: 1 }
                    });
                }
            } catch (e) {
                // Handle errors and display a formatted error message
                this.success = false
                this.action = formatLaravelApiError(e)
                return
            }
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
