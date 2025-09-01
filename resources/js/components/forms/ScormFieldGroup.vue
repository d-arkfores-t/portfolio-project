<template>
    <div class="scormWrapper">
        <FormGroup title="Scorm Package" id="scormPackage">
            <Tree
                id="my-tree-id"
                ref="my-tree-ref"
                :custom-options="myCustomOptions"
                :nodes="pathsTree"
                :disabled="false"
                class="search-select"
                name="scormPackage">
            </Tree>
        </FormGroup>

        <FormGroup v-if="hasScormModules || scormAssessment" title="Scorm Assessment" id="scormAssessment">
            <SelectInput v-model="selectedAssessmentModule" name="assessmentModule" placeholder="Select a module" :options="scormModules | formatArrayForSelectInput(true)"/>
        </FormGroup>
    </div>
</template>

<script>
import FormGroup from "./FormGroup.vue";
import Dropdown from "vue-simple-search-dropdown";
import {formatArrayForSelectInput} from "../../utils/format";
import {getScormModules} from "../../api/course";
import Tree from 'vuejs-tree'
import {mapActions, mapGetters} from "vuex";
import _ from "lodash";
import SelectInput from "./fields/SelectInput.vue";

export default {
    name: "ScormFieldGroup",
    components: {
        SelectInput,
        'Tree': Tree,
        FormGroup,
        Dropdown
    },
    props: {
        scormPackage: String,
        scormAssessment: String,
    },
    data() {
        return {
            scormModules: [],
            selectedAssessmentModule: null,
        }
    },
    created() {
        this.getScormPackages()
        this.scormModules = [this.scormAssessment]
        this.selectedAssessmentModule = this.scormAssessment
    },
    filters: {
        formatArrayForSelectInput,
    },
    watch: {
        selectedAssessmentModule(val) {
            console.log(val)
            this.$emit('update:scormAssessment', val)
        },
    },
    methods: {
        ...mapActions(['getScormPackages']),
        async getModulesForSelect() {
            if (!_.isEmpty(this.scormPackage)) {
                const res = await getScormModules(this.scormPackage)
                this.scormModules = res?.data
            }
        },
        async confirmPackageSelection(selected) {
            this.$refs["my-tree-ref"].selectNode(selected.id)
            await this.$emit('update:scormPackage', selected.id)
            await this.getModulesForSelect()
        },
        buildTreeFromPaths(filePaths) {
            let tree = []

            filePaths.forEach(path => {
                let parts = path.split('/')
                let currentLevel = tree
                let selected = false

                if (this.scormPackage === path) {
                    selected = true
                }

                parts.forEach((part, index) => {
                    let existingPath = currentLevel.find(node => node.text === part)

                    if (!existingPath) {
                        existingPath = {
                            id: path,
                            text: part,
                            checkable: false,
                            state: {
                                selected: selected
                            }
                        };
                        if (index < parts.length - 1) {
                            existingPath.nodes = []
                        }
                        currentLevel.push(existingPath)
                    }
                    if (!existingPath.nodes) {
                        existingPath.nodes = []
                    }
                    currentLevel = existingPath.nodes
                })
            })

            return tree
        }
    },
    computed: {
        ...mapGetters(['scormPackages']),
        hasScormModules() {
            return !_.isEmpty(this.scormModules)
        },
        pathsTree() {
            return this.buildTreeFromPaths(this.scormPackages)
        },
        myCustomOptions() {
            return {
                treeEvents: {
                    expanded: {
                        state: true,
                    },
                    collapsed: {
                        state: false,
                    },
                    selected: {
                        state: true,
                    },
                    checked: {
                        state: true,
                    }
                },
                events: {
                    expanded: {
                        state: true,
                    },
                    selected: {
                        state: true,
                        fn: this.confirmPackageSelection,
                    },
                    checked: {
                        state: false,
                    },
                    editableName: {
                        state: true,
                        calledEvent: "selected",
                    }
                },
                addNode: { state: false, fn: null, appearOnHover: false },
                editNode: { state: false, fn: null, appearOnHover: true },
                deleteNode: { state: false, fn: null, appearOnHover: true },
                showTags: false,
            };
        }
    },
}
</script>
