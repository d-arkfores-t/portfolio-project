<template>
    <div class = "container">
        <div  v-if="courseCreated" class="alert alert-success">
            <strong>Success!</strong> Course has been added.
        </div>
        <h2> Client Licence Details</h2>

        <form name="form" @submit.prevent="clientCreate">
            <div id = "accordion">
                <div class = "card">
                    <div id = "collapseOne" class = "collapse show" >
                        <div class = "card-body">
                            <div class = "form-group row">
                                <div class = "col-sm-6" v-bind:class="{ 'has-error' : errors.has('clientURL') }">
                                    <input
                                        v-model="clientURL"
                                        v-validate="'required|alpha|min:3'"
                                        class="form-control"
                                        type="text"
                                        id="clientURL"
                                        placeholder="client URL"
                                        value="clientURL"
                                        required
                                    >
                                </div>
                            </div>


                            <div class = "form-group row">
<!--                                <label for = "moodleID" class = "col-sm-2 col-form-label">Platform</label>-->
                                <!-- The navigation menu -->
                                <div class="navbar">
                                    <div class="subnav"  :style="{backgroundColor:workplaceRadioBG}">
                                        <div class="radio radio-inline icheck-primary" >
                                            <label class="radio" for="primary1">Bundle</label>
                                            <input
                                                type="radio"
                                                id="workplaces"
                                                name="workplaces"
                                                value="workplaces"
                                                v-model="platformID"
                                                v-on:change="onChange('Workplaces')"/>
                                        </div>
                                        <div class="subnav-content custom-control custom-radio" :style="{display:pickedSubContentBlock, backgroundColor:pickedSubContentBG, height:subnavHeight, padding:'20px'}" v-if="platformID=='workplaces'">
                                            <div v-for="tier in workPlaceTiers" style="display: inline;">
                                                {{tier.name}}
                                                <input type="radio"
                                                       v-model="tierID"
                                                       name="radiobtn"
                                                       class="radiobtn"
                                                       :value="tier.id"
                                                >
                                            </div>

                                        </div>
                                    </div>


                                    <div class="subnav" :style="{backgroundColor:totaraRadioBG}">
                                        <div class="radio radio-inline icheck-primary" >
                                            <label class="radio" for="primary2">Access</label>
                                            <input
                                                type="radio"
                                                id="totara"
                                                name="totara"
                                                value="totara"
                                                v-model="platformID"
                                                v-on:change="onChange('Totara')" />
                                        </div>

                                        <div class="subnav-content custom-control custom-radio" :style="{display:pickedSubContentBlock, backgroundColor:pickedSubContentBG,  height:subnavHeight, padding:'20px'}" v-if="platformID=='totara'">
                                            <div v-for="tier in totaraTiers" style="display: inline;">
                                                {{tier.name}}
                                                <input type="radio"
                                                       v-model="tierID"
                                                       name="radiobtn"
                                                       class="radiobtn"
                                                       :value="tier.id"
                                                >


                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class = "form-group row">
                                <label for = "category" class = "col-sm-2 col-form-label">Contract start date</label>
                                <div class='col-sm-2 date' id='datetimepicker1'>

                                    <Datepicker v-model="customDate" ></Datepicker>

                                </div>
                            </div>


                            <div class = "form-group row">
                                <label for = "moodleID" class = "col-sm-2 col-form-label">Contract Length</label>

                                <div class="form-check-inline">
                                    <label class="form-check-label">
                                        <input type="radio" class="form-check-input" name="optradio">1 year
                                    </label>
                                </div>
                                <div class="form-check-inline">
                                    <label class="form-check-label">
                                        <input type="radio" class="form-check-input" name="optradio">3 year
                                    </label>
                                </div>
                                <div class="form-check-inline">
                                    <label class="form-check-label">
                                        <input type="radio" class="form-check-input" name="optradio">5 year
                                    </label>
                                </div>

                            </div>
                            <div class = "form-group row">
                                <label for = "category" class = "col-sm-2 col-form-label">Contract end date</label>
                                <div class='col-sm-2 date' id='datetimepicker1'>

                                    <Datepicker v-model="customDate2" ></Datepicker>

                                </div>
                            </div>
                            <div class = "form-group row">
                                <label for = "moodleID" class = "col-sm-2 col-form-label">Number of contracted users</label>

                                <div class = "col-sm-2" v-bind:class="{ 'has-error' : errors.has('clientName') }">
                                    <input
                                        v-model="contractStartDate"
                                        v-validate="'required|alpha|min:3'"
                                        class="form-control"
                                        type="text"
                                        id="contractStartDate"
                                        placeholder=""
                                        value="contractStartDate"
                                        required
                                    >
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class = "form-group row">
                <div class = "col-sm-10">
                    <button type = "submit" class = "btn btn-primary" >Submit</button>
                </div>
            </div>

        </form>
    </div>

</template>

<script>

import Datepicker from 'vuejs-datepicker'
import ClassicEditor from '@ckeditor/ckeditor5-build-classic';
import VeeValidate from 'vee-validate';
Vue.use(VeeValidate);


export default {
    name: 'client-licence',
    components: {
        Datepicker
    },

    data: function(){
        return {
            clientURL: '',
            clientName: '',
            courseCreated: '',
            clientID: '',
            moodleID: '',
            platformID: 'workplaces',
            tierID: '',
            siteURL: '',
            siteName: '',
            notes: '',
            contractedUsers: '',
            currentUsers: '',
            pickedRadioBG: 'white',
            pickedSubContentBG: 'white',
            pickedSubContentBlock: 'block',
            workPlaceTiers: [
                {
                    id: '1',
                    name: 'CSTF Bundle',
                },
                {
                    id: 'wpl2',
                    name: 'All course Bundle',
                },
                {
                    id: 'wpl3',
                    name: 'Clinical Care Bundle',
                },
            ],
            totaraTiers: [{
                id: '1',
                name: 'Access 1',
            },
                {
                    id: '2',
                    name: 'Access 2',
                },
                {
                    id: '3',
                    name: 'Access 3',
                }],
            scormconnectors: [{
                id: 'scormconnnec1',
                scormconnneckey2: 'scormconnnec2',
                scormconnneckey3: 'scormconnnec3'
            }],
            subnavHeight: '100%'
        }
    },

    created() {
    },

    methods: {

        selectFile(e) {
            this.file = e.target.files[0];
        },

        onChange(val){

                if(this.platformID == 'totara') {
                    this.totaraRadioBG = 'white'
                    this.workplaceRadioBG = ''
                    this.scormRadioBG = ''
                }
                if(this.platformID == 'scormconnectors') {
                    this.scormRadioBG = 'white'
                    this.totaraRadioBG = ''
                    this.workplaceRadioBG = ''
                }
                if(this.platformID == 'workplaces') {
                    this.workplaceRadioBG = 'white'
                    this.totaraRadioBG = ''
                    this.scormRadioBG = ''
                }

        },

        clientCreate(e) {
            this.submitted = true
            e.preventDefault();
            let data = new FormData()

            data.append('clientName', this.clientName);
            data.append('clientID', this.clientID);
            data.append('moodleID', this.moodleID);
            data.append('platformID', this.platformID);
            data.append('tierID', this.tierID);
            data.append('siteURL', this.siteURL);
            data.append('siteName', this.siteName);
            data.append('notes', this.notes);
            data.append('contractedUsers', this.contractedUsers);
            data.append('currentUsers', this.currentUsers);

            this.$store.dispatch('createClient', data)
        },
    }
}
</script>
<style scoped>

.navbar {
    overflow: hidden;
    background-color: #DCDCDC;
    color: black;
    /*padding: 0px;*/
    width: 65%;
}

.navbar a  {
    float: left;
    font-size: 16px;
    color: black;
    text-align: center;
    padding: 14px 16px;
    text-decoration: none;
}

.subnav {
    float: left;
    overflow: hidden;
    height:100px;
    color: black;
}

.subnav .subnavbtn {
    font-size: 16px;
    border: none;
    outline: none;
    color: black;
    padding: 30px 16px;
    background-color: inherit;
    font-family: inherit;
    margin: 0;
}

.navbar a:hover, .subnav:hover .subnavbtn {
    background-color: red;
}

.subnav-content {
    display: none;
    position: absolute;
    left: 0;
    background-color: red;
    width: 100%;
    z-index: 1;
}

.subnav-content a {
    float: left;
    color: black;
    text-decoration: none;
}

.subnav-content a:hover {
    background-color: #eee;
    color: black;
}

.subnav:hover .subnav-content {
    display: block;
}
.radiobtn{
    margin-right:25px;
}

</style>
