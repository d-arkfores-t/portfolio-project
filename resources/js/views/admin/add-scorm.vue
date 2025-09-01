<template>
    <div class = "container">

        <h2>Adding a new SCORM package</h2>

        <form name="form" @submit.prevent="CreateScorm">
            <div id = "accordion">

                <div class = "card">
                    <div class = "card-header">
                        <a class = "card-link" data-toggle = "collapse" href = "#collapseOne">
                            Generale
                        </a>
                    </div>

                    <div id = "collapseOne" class = "collapse show" >
                        <div class = "card-body">
                            <div class = "form-group row">
                                <label for = "name" class = "col-sm-2 col-form-label">Name</label>
                                <div class = "col-sm-4" >
                                    <input class="form-control"
                                           v-model="name"
                                           type="text"
                                           id="name"
                                           placeholder="Name"
                                           required>

                                </div>
                            </div>
                            <div class = "form-group row">
                                <label for = "summary" class = "col-sm-2 col-form-label">Description</label>
                                <div class='col-sm-8 date'>

                                    <ckeditor :editor="editor" v-model="editorData" :config="editorConfig"></ckeditor>

                                </div>
                            </div>


                        </div>
                    </div>
                </div>

                <div class = "card">
                    <div class = "card-header">
                        <a class = "card-link" data-toggle = "collapse" href = "#collapseOne">
                            Package
                        </a>
                    </div>

                    <div id = "collapseOne" class = "collapse show" >
                        <div class = "card-body">

                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <label class="input-group-text" for="inputGroupSelect01">Course Modules</label>
                                </div>
<!--                                <select class="custom-select" id="inputGroupSelect01" required>-->
                                <select v-model="chosenModuleID" class="custom-select" id="inputGroupSelect01" required>
                                    <option selected>Choose...</option>
                                    <option v-for="module in modules" :value="module.module">{{module.name}}</option>
                                </select>
                            </div>

                            <div class="input-group row">
                                <label for = "summary" class = "col-sm-2 col-form-label">Package file</label>

                                <input type="file" class="form-control" v-on:change="onChange" required>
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
import ClassicEditor from '@ckeditor/ckeditor5-build-classic';
import http from "../../../src/http-common";

export default {
    name: "add-scorm",

    data: function(){
        return {
            name: '',
            description: '',
            userfile: '',
            errorMessage: '',
            courseID: this.$store.state.courseID,
            courseSection: this.$store.state.sectionID,
            editor: ClassicEditor,
            editorData: '',
            editorConfig: {
                // The configuration of the editor.
            },
            modules: [],
            chosenModuleID: '',
            moduleName: ''
        }
    },

    created() {

        this.courseModules()

    },
    methods: {
        onChange(e) {
            this.file = e.target.files[0];
        },


        CreateScorm(e) {
            console.log('course ID: '+this.courseID+ 'chosen mod ID: '+this.chosenModuleID)
            e.preventDefault();
            let existingObj = this;
            let data = new FormData();
            data.append('userfile', this.file);
            data.append('courseID', this.courseID);
            data.append('courseSection', this.courseSection);
            data.append('moduleID', this.chosenModuleID);
            data.append('moduleName', this.moduleName);
                http.post('/scorm', data)
                    .then(response => {
                        console.log(response)
                        this.allerros = [];
                        this.responseData = response;
                        this.submitted = false;
                        this.courseCreated = true;
                        this.success = true;
                    })
                    .catch(error => {

                        this.allerros = error.response.data.errors;
                        this.success = false;
                    })
                    .finally(() => this.loading = false)
        },

        courseModules() {
            axios.get("/courseModules/?courseID="+ this.$store.state.courseID)
                .then(response => {
                    console.log(response.data);
                    this.modules = response.data;
                    this.moduleName = response.data.name;
                })
                .catch(error => {
                    this.errorMessage = error.message;
                    console.error("There was an error!", error);
                });
        },
    }
}
</script>

<style scoped>

</style>
