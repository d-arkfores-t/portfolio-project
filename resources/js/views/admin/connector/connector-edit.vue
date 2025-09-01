<template>
    <div class = "container">
        <h2> Edit Connector: {{ connector.name }} </h2>

        <form name="form" @submit.prevent="update" v-if="connector">
            <div id="accordion">
                <div class="card">
                    <div id="collapseOne" class="collapse show" >
                        <div class="card-body">
                            <FormGroup title="Connector name" id="name">
                                <TextInput v-model="form.name" :error="errors.has('Name')"/>
                            </FormGroup>

                            <FormGroup title="Suspended" id="suspended">
                                <SwitchInput v-model="form.suspended" name="suspended" :error="errors.has('Suspended')"/>
                            </FormGroup>

                            <FormGroup title="Order-items" id="orderItems">
                                <CheckboxesInput v-model="form.orderItems" :options="orderItems" name="orderItems"/>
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
import SwitchInput from "../../../components/forms/fields/SwitchInput.vue"
import TextInput from "../../../components/forms/fields/TextInput.vue"
import VeeValidate from 'vee-validate'
import SuccessBanner from "../../../components/forms/SuccessBanner.vue";
import {formatLaravelApiError} from "../../../utils/format";
import {getConnector, updateConnector} from "../../../api/connector";
import CheckboxesInput from "../../../components/forms/fields/CheckboxGroupInput.vue";
import {getClientOrderItems} from "../../../api/client";
import {getOrdersForConnector} from "../../../api/order";
Vue.use(VeeValidate)


export default {
    name: 'connector-edit',
    components: {
        SwitchInput,
        CheckboxesInput,
        SuccessBanner,
        Accordion,
        FormGroup,
        TextInput,
    },

    data: function() {
        return {
            submitted: false,
            form: {
                name: '',
                suspended: false,
                orderItems: []
            },
            connector: {},
            orderItems: [],
        }
    },
    created: async function() {
        await this.getConnectorDetail()
        await this.getOrderItems()
    },
    watch: {
        connector() {
            this.form.name = this.connector.name
            this.form.suspended = !!this.connector.suspended
        }
    },
    methods: {
        async getOrderItems() {
            let courseArr = this.connector?.course_id ? [this.connector.course_id] : null
            let res = await getClientOrderItems(this.connector?.client_id, this.connector?.bundle_id, courseArr)
            this.orderItems = res.data
        },
        update() {
            this.$validator.validate().then(async isValid => {
                let attrs = {}

                const propertyMapping = {
                    name: 'name',
                    suspended: 'suspended',
                    order_item_ids: 'orderItems',
                };

                // Iterate over the mapping and update changed values
                for (const [connectorProp, formProp] of Object.entries(propertyMapping)) {
                    if (this.connector[connectorProp] !== this.form[formProp]) {
                        attrs[connectorProp] = this.form[formProp];
                    }
                }

                if (!_.isEmpty(attrs)) {
                    try {
                        let response = await updateConnector(this.$route.params.connector_id, attrs)

                        if (response.status == 204) {
                            this.$router.push({
                                name: 'connector-detail',
                                params: { connector_id: this.$route.params.connector_id },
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
        async getConnectorDetail() {
            let res = await getConnector(this.$route.params.connector_id)
            this.connector = res.data

            res = await getOrdersForConnector(this.$route.params.connector_id)
            this.form.orderItems = _.map(res.data, 'id')
        },
    },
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
