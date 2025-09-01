<template>
    <div class = "container">
        <h2> Edit order {{ this.order.order_id }} </h2>
        <SuccessBanner :success="success" :action="action"/>
        <form name="form" @submit.prevent="updateFields" v-if="order">
            <div id="accordion">
                <div class="card">
                    <div id="collapseOne" class="collapse show" >
                        <div class="card-body">
                            <FormGroup title="Name" id="name">
                                <TextInput v-model="form.name" :error="errors.has('name')"/>
                            </FormGroup>

                            <FormGroup title="Contract Start Date" id="startDate">
                                <Datepicker
                                    v-model="form.startDate"
                                    ref="startdateref"
                                    id="startDatePicker"
                                    :format="toReadableDate"
                                    :required="true"
                                    :typeable="true"
                                    name="datepickerstart"
                                    placeholder="yyyy-mm-dd"
                                    input-class="form-control">
                                </Datepicker>
                            </FormGroup>

                            <FormGroup title="Connectors" id="connectors" v-if="order.licences.length">
                                <CheckboxesInput v-model="connectorIDs" :options="connectors" name="connectors"/>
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
import {formatArrayForSelectInput, formatLaravelApiError, toReadableDate} from "../../../utils/format";
import {getCourse, updateCourse} from "../../../api/course";
import ScormFieldGroup from "../../../components/forms/ScormFieldGroup.vue";
import {removeCurrentIdOnLeave} from "../../../mixins/remove-current-id-on-leave";
import {getOrder, updateOrder} from "../../../api/order";
import CheckboxesInput from "../../../components/forms/fields/CheckboxGroupInput.vue";
import {getConnectors, getConnectorsForClient} from "../../../api/connector";
Vue.use(VeeValidate)


export default {
    mixins: [removeCurrentIdOnLeave],
    name: 'order-edit',
    components: {
        CheckboxesInput,
        SuccessBanner,
        SelectInput,
        Datepicker,
        Accordion,
        FormGroup,
        TextInput,
    },

    data: function() {
        return {
            submitted: false,
            success: null,
            action: '',
            form: {
                name: '',
                startDate: '',
                connectorIDs: []
            },
            order: null,
            connectors: [],
            connectorIDs: [],
        }
    },
    mounted: async function () {
        await this.$store.dispatch('setCurrentId', this.$route.params.order_id)
        await this.getOrderDetail()
    },
    methods: {
        toReadableDate,
        async getConnectors(clientId) {
            const courseIds = _.map(this.order?.courses, 'id')
            let res = await getConnectorsForClient(
                clientId,
                this.order?.bundle?.id,
                courseIds
            )
            this.connectors = res.data
        },
        async getOrderDetail() {
            let res = await getOrder(this.$route.params.order_id)
            this.order = res.data
            await this.getConnectors(this.order.client_id)
        },
        updateFields() {
            this.$validator.validate().then(async isValid => {
                let attrs = {}

                const propertyMapping = {
                    name: 'name',
                    contract_start_date: 'startDate',
                    connector_ids: 'connectorIDs',
                };

                // Iterate over the mapping and update changed values
                for (const [orderProp, formProp] of Object.entries(propertyMapping)) {
                    if (this.order[orderProp] !== this.form[formProp]) {
                        attrs[orderProp] = this.form[formProp];
                    }
                }

                if (!_.isEmpty(attrs)) {
                    try {
                        let response = await updateOrder(this.$route.params.order_id, attrs)

                        if (response.status == 204) {
                            this.$router.push({
                                name: 'order-detail',
                                params: { order_id: this.$route.params.order_id },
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
    },
    watch: {
        connectorIDs(val) {
            this.form.connectorIDs = val
        },
        order: {
            handler(val) {
                this.form.name = val.name
                this.form.startDate = val.contract_start_date
                this.connectorIDs = val.connectors.map(obj => obj.id)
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
