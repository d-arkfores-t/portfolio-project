<template>
    <div class="container">
        <SuccessBanner :success="success" :action="action" />

        <h2><i class="fas fa-fw fa-shopping-basket"></i> Create a new <strong>Platform</strong> Order</h2>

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

                    <FormGroup title="Platform Tier" id="platformTier">
                        <RadioInput
                            v-model="selectedTier"
                            :options="platformTier"
                            name="tierRadioOptions"
                        />
                    </FormGroup>

                    <FormGroup title="Platform Name" id="platformName">
                        <TextInput
                            v-model="platformName"
                            name="platformName"
                            :error="errors.has('platformName')"
                        />
                    </FormGroup>

                    <FormGroup title="Platform URL" v-if="notSharedTier" id="platformURL">
                        <UrlInput
                            v-model="platformURL"
                            name="platformURL"
                            :error="errors.has('platformURL')"
                        />
                    </FormGroup>

                    <FormGroup title="Contract start date" id="startDate">
                        <Datepicker
                            v-model="contractStartDate"
                            :format="toReadableDate"
                            name="datepickerstart"
                            placeholder="yyyy-mm-dd"
                            input-class="form-control"
                        />
                    </FormGroup>

                    <FormGroup title="Contract end date" id="endDate">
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
import RadioInput from "../../../../components/forms/fields/RadioInput.vue"
import TextInput from "../../../../components/forms/fields/TextInput.vue"
import UrlInput from "../../../../components/forms/fields/UrlInput.vue"
import SuccessBanner from "../../../../components/forms/SuccessBanner.vue"

import { getTierMapping, toReadableDate, formatLaravelApiError } from "../../../../utils/format"
import { createOrder } from "../../../../api/order"

Vue.use(VeeValidate)

export default {
    name: 'PlatformOrderForm',
    components: {
        SuccessBanner,
        FormGroup,
        SelectInput,
        RadioInput,
        TextInput,
        UrlInput,
        Datepicker
    },
    data() {
        return {
            // Shared inputs
            clientID: null,
            orderID: '',
            orderName: '',

            // Platform-only data
            selectedTier: '',
            platformName: '',
            platformURL: '',

            contractStartDate: '',
            contractEndDate: '',

            // UI states
            loading: false,
            success: null,
            action: null,
        }
    },
    computed: {
        ...mapGetters(['clients']), // e.g. from store: getClients

        platformTier() {
            return getTierMapping(true)
        },

        notSharedTier() {
            return this.selectedTier !== 'tier_1'
        },
    },
    created() {
        // fetch clients in case they aren't loaded
        this.$store.dispatch('getClients')
    },
    methods: {
        toReadableDate,

        async submitOrderForm() {
            this.loading = true

            // Build the request data
            const payload = {
                client_id: this.clientID,
                order_id: this.orderID,
                name: this.orderName,
                order_type: 'platform', // fixed for this form
                platform: this.selectedTier,
                platform_name: this.platformName,
                platform_web_address: this.platformURL || null,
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
                this.action = 'Platform order processed successfully.'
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
