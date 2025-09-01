<template>
    <div class="container">
        <SuccessBanner :success="success" :action="action" />

        <h2><i class="fas fa-fw fa-shopping-basket"></i> Create a new <strong>Bundle</strong> Order</h2>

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

                    <FormGroup title="Bundle" id="bundle">
                        <SelectInput
                            v-model="selectedBundle"
                            name="bundle"
                            placeholder="Select a Bundle"
                            :options="bundles"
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

                    <!-- For example, only show end date if licenceType == 'bundle'
                         or if you always want end date for a "bundle" order, remove the v-if -->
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
                    <button type="submit" :disabled="loading" class="btn btn-primary">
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
import SuccessBanner from "../../../../components/forms/SuccessBanner.vue"

import { toReadableDate, formatLaravelApiError } from "../../../../utils/format"
import { createOrder } from "../../../../api/order"

Vue.use(VeeValidate)

export default {
    name: "BundleOrderForm",
    components: {
        SuccessBanner,
        FormGroup,
        SelectInput,
        TextInput,
        NumberInput,
        Datepicker
    },
    data() {
        return {
            success: null,
            action: null,
            loading: false,

            // Basic fields
            clientID: null,
            orderID: "",
            orderName: "",

            // For a "bundle" order
            selectedLicenceType: "bundle",
            quantity: 0,
            selectedBundle: "",
            contractStartDate: "",
            contractEndDate: "",
        }
    },
    computed: {
        ...mapGetters(["clients", "bundles"]),
        licenceTypes() {
            return [
                { id: "bundle", name: "Bundle Licences" },
                { id: "access", name: "Access Licences" },
            ]
        }
    },
    created() {
        this.$store.dispatch('getClients')
        this.$store.dispatch('getBundles')
    },
    methods: {
        toReadableDate,
        async submitOrderForm() {
            this.loading = true

            const payload = {
                client_id: this.clientID,
                order_id: this.orderID,
                name: this.orderName,
                order_type: "bundle", // fixed for this form
                licence_type: this.selectedLicenceType,
                total_licences: this.quantity,
                bundle_id: this.selectedBundle || null,
                contract_start_date: this.contractStartDate
                    ? this.contractStartDate.toISOString()
                    : null,
                contract_end_date: this.contractEndDate
                    ? this.contractEndDate.toISOString()
                    : null
            }

            try {
                await createOrder(payload)
                this.success = true
                this.action = "Bundle order created."
            } catch (error) {
                this.success = false
                this.action = formatLaravelApiError(error)
            } finally {
                this.loading = false
            }
        }
    }
}
</script>
