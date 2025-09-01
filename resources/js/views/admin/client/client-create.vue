<template>
    <div class = "container">
        <SuccessBanner :success="success" :action="action"/>
        <h2><i class="fas fa-fw fa-user"></i> Register a new Client</h2>

        <form name="form" @submit.prevent="submitClientForm">
            <div id="accordion">
                <div class="card">
                    <div id="collapseOne" class="collapse show" >
                        <div class="card-body">
                            <FormGroup title="Client name" id="nameGroup">
                                <TextInput name="name" placeholder="Client name" v-model="name" :error="errors.has('name')"/>
                            </FormGroup>

                            <FormGroup title="Client email" id="emailGroup">
                                <TextInput name="email" placeholder="Client email" v-model="email" :error="errors.has('email')"/>
                            </FormGroup>

                            <FormGroup title="Platform URL" id="PlatformUrlGroup">
                                <TextInput name="platformURL" placeholder="Platform URL" v-model="platformURL" :required="false" :error="errors.has('platformURL')"/>
                            </FormGroup>

                            <FormGroup title="Date of initial registration" id="initialRegistration">
                                <Datepicker
                                    v-model="initialRegistration"
                                    ref="initialRegistrationPicker"
                                    id="initialRegistrationPicker"
                                    :format="toReadableDate"
                                    :typeable="true"
                                    @input="initialRegistration = toReadableDate($event)"
                                    name="initialRegistrationPicker"
                                    input-class="form-control">
                                </Datepicker>
                            </FormGroup>

<!--                            <FormGroup title="Tier" id="tierSelect">-->
<!--                                <SelectInput v-model="tier" name="tier" placeholder="Select a Tier" :options="clientTiers"/>-->
<!--                            </FormGroup>-->

                            <FormGroup title="Notes" id="notesGroup">
                                <TextAreaInput name="notes" placeholder="Notes" v-model="notes" :error="errors.has('notes')"/>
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
import SelectInput from "../../../components/forms/fields/SelectInput.vue"
import moment from "moment"
import SuccessBanner from "../../../components/forms/SuccessBanner.vue"
import {formatLaravelApiError, toReadableDate, getTierMapping} from "../../../utils/format";
import {createClient} from "../../../api/client";
import {removeCurrentIdOnLeave} from "../../../mixins/remove-current-id-on-leave";
Vue.use(VeeValidate)


export default {
    mixins: [removeCurrentIdOnLeave],
    name: 'client-main',
    components: {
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
            email: '',
            name: '',
            courseCreated: '',
            platformURL: '',
            initialRegistration: this.toReadableDate(new Date()),
            tier: '',
            notes: '',
            subnavHeight: '100%',
            clientTiers: getTierMapping(true)
        }
    },

    created() {
    },
    watch: {
        initialRegistration(val) {
            console.log(val)
        }
    },
    methods: {
        toReadableDate,
        selectFile(e) {
            this.file = e.target.files[0]
        },

        async submitClientForm(e) {
            this.submitted = true
            e.preventDefault()

            let data = {
                'email': this.email,
                'name': this.name,
                'platform_web_address': this.platformURL,
                'created_at': this.initialRegistration,
                'notes': this.notes,
            }

            if (this.tier) {
                data.tier = this.tier
            }

            try {
                let res = await createClient(data)

                if (res.status == 201) {
                    this.success = true
                    this.action = 'Client created.'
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
