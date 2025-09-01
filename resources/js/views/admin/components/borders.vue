<template>
    <div class = "container">
        <div  v-if="courseCreated" class="alert alert-success">
            <strong>Success!</strong> Course has been added.
        </div>
        <h2> Client Details/Setup</h2>

        <form name="form" @submit.prevent="clientCreate">
            <div id = "accordion">
                <div class = "card">
                    <div id = "collapseOne" class = "collapse show" >
                        <div class = "card-body">
                            <div class = "form-group row">
                                <label for = "clientName" class = "col-sm-2 col-form-label">Client name</label>
                                <div class = "col-sm-8" v-bind:class="{ 'has-error' : errors.has('clientName') }">
                                    <input
                                        v-model="clientName"
                                        v-validate="'required|alpha|min:3'"
                                        class="form-control"
                                        type="text"
                                        id="clientName"
                                        placeholder="client name"
                                        value="clientName"
                                        required
                                    >
                                </div>
                            </div>
                            <div class = "form-group row">
                                <label for = "clientID" class = "col-sm-2 col-form-label">Client ID</label>
                                <div class = "col-sm-8" v-bind:class="{ 'has-error' : errors.has('clientID') }">
                                    <input
                                        v-model="clientID"
                                        data-vv-delay="100"
                                        v-validate="'required|alpha|min:3'"
                                        class="form-control"
                                        type="text"
                                        id="clientID"
                                        placeholder="client id"
                                        value="clientID"
                                        required
                                    >
                                </div>
                            </div>
                            <div class = "form-group row">
                                <label for = "moodleID" class = "col-sm-2 col-form-label">Moodle ID</label>
                                <div class = "col-sm-8" v-bind:class="{ 'has-error' : errors.has('moodleID') }">
                                    <input
                                        v-model="moodleID"
                                        data-vv-delay="100"
                                        v-validate="'required|alpha|min:3'"
                                        class="form-control"
                                        type="text"
                                        id="fullname"
                                        placeholder="moodle ID"
                                        value="moodleID"
                                        required
                                    >
                                </div>
                            </div>
                            <div class = "form-group row">
                                <label for = "moodleID" class = "col-sm-2 col-form-label">Platform</label>
                                <!-- The navigation menu -->
                                <div class="navbar">
                                    <div class="subnav" >
                                        <div class="radio radio-inline icheck-primary"  :style="{backgroundColor:pickedRadioBG}">
                                            <label class="radio" for="primary1">Workplaces</label>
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
                                                <input type="radio"
                                                       v-model="tierID"
                                                       name="platformTierID"
                                                       :value="tier.id"
                                                >
                                                {{tier.name}}

                                            </div>

                                        </div>
                                    </div>


                                    <div class="subnav">
                                        <div class="radio radio-inline icheck-primary" :style="{backgroundColor:pickedRadioBG}">
                                            <label class="radio" for="primary2">Totara</label>
                                            <input
                                                type="radio"
                                                id="totara"
                                                name="totara"
                                                value="totara"
                                                v-model="platformID"
                                                v-on:change="onChange('Totara')" />
                                        </div>

                                        <div class="subnav-content" :style="{display:pickedSubContentBlock, backgroundColor:pickedSubContentBG,  height:subnavHeight, padding:'20px'}" v-if="platformID=='totara'">
                                            <div v-for="tier in totaraTiers" style="display: inline;">
                                                <input type="radio"
                                                       v-model="tierID"
                                                       name="platformTierID"
                                                       :value="tier.id"
                                                >
                                                {{tier.name}}

                                            </div>
                                        </div>
                                    </div>
                                    <div class="subnav" >
                                        <div class="radio radio-inline icheck-primary" :style="{backgroundColor:pickedRadioBG}">
                                            <label class="radio" for="primary2">Scorm Connectors</label>
                                            <input type="radio"
                                                   id="scormconnectors"
                                                   name="scormconnectors"
                                                   value="scormconnectors"
                                                   v-model="platformID"
                                                   v-on:change="onChange('ScormConnectors')"/>
                                        </div>
                                        <div class="subnav-content" :style="{display:pickedSubContentBlock, backgroundColor:pickedSubContentBG}" v-if="platformID=='scormconnectors'">
                                            <a href="#adsasd">ScormConnectors 1</a>
                                            <a href="#fsfsdf">ScormConnectors 2</a>
                                            <a href="#fgdfg">ScormConnectors 3</a>
                                            <a href="#gdfgdf">ScormConnectors 4</a>
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <div class = "form-group row">
                                <label for = "siteURL" class = "col-sm-2 col-form-label">Site URL</label>
                                <div class = "col-sm-8" v-bind:class="{ 'has-error' : errors.has('siteURL') }">
                                    <input
                                        v-model="siteURL"
                                        data-vv-delay="100"
                                        v-validate="'required|alpha|min:3'"
                                        class="form-control"
                                        type="text"
                                        id="siteURL"
                                        placeholder="siteURL"
                                        value="siteURL"
                                        required
                                    >
                                    <span v-show="errors.has('FirstName')" class="help-block error text-danger">
                                                                  {{ errors.first('siteURL') }}
                                                              </span>


                                </div>
                            </div>
                            <div class = "form-group row">
                                <label for = "siteName" class = "col-sm-2 col-form-label">Site Name</label>
                                <div class = "col-sm-8" v-bind:class="{ 'has-error' : errors.has('siteName') }">
                                    <input
                                        v-model="siteName"
                                        data-vv-delay="100"
                                        v-validate="'required|alpha|min:3'"
                                        class="form-control"
                                        type="text"
                                        id="siteName"
                                        placeholder="siteName"
                                        value="siteName"
                                        required
                                    >
                                    <span v-show="errors.has('FirstName')" class="help-block error text-danger">
                                                                  {{ errors.first('siteName') }}
                                                              </span>


                                </div>
                            </div>
                            <div class = "form-group row">
                                <label for = "notes" class = "col-sm-2 col-form-label">Notes</label>
                                <div class = "col-sm-8" v-bind:class="{ 'has-error' : errors.has('siteName') }">
                                    <input
                                        v-model="notes"
                                        data-vv-delay="100"
                                        v-validate="'required|alpha|min:3'"
                                        class="form-control"
                                        type="text"
                                        id="notes"
                                        placeholder="notes"
                                        value="notes"
                                        required
                                    >
                                </div>
                            </div>
                            <div class = "form-group row">
                                <label for = "notes" class = "col-sm-2 col-form-label">Contracted Users</label>
                                <div class = "col-sm-8" v-bind:class="{ 'has-error' : errors.has('contractedUsers') }">
                                    <input
                                        v-model="contractedUsers"
                                        data-vv-delay="100"
                                        v-validate="'required|alpha|min:3'"
                                        class="form-control"
                                        type="text"
                                        id="contractedUsers"
                                        placeholder="contracted users"
                                        value="contractedUsers"
                                        required
                                    >
                                </div>
                            </div>
                            <div class = "form-group row">
                                <label for = "notes" class = "col-sm-2 col-form-label">Contracted Users</label>
                                <div class = "col-sm-8" v-bind:class="{ 'has-error' : errors.has('currentUser') }">
                                    <input
                                        v-model="currentUsers"
                                        data-vv-delay="100"
                                        v-validate="'required|alpha|min:3'"
                                        class="form-control"
                                        type="text"
                                        id="currentUser"
                                        placeholder="current users"
                                        value="currentUser"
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
    name: 'client-main',
    components: {
        Datepicker
    },

    data: function(){
        return {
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
                    id: 'wpl1',
                    name: 'Tier 1',
                },
                {
                    id: 'wpl2',
                    name: 'Tier 2',
                },
                {
                    id: 'wpl3',
                    name: 'Tier 3',
                },
            ],
            totaraTiers: [{
                id: 'totaraid 12',
                name: 'Totara tier1',
            },
                {
                    id: 'totaraid 13',
                    name: 'Totara tier2',
                },
                {
                    id: 'totaraid 14',
                    name: 'Totara tier3',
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


            //   if(this.picked == 'totara') {
            // this.pickedSubContentBlock = 'none'
            // }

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
    background-color: #ded9d9;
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

</style>
