<template>
    <div class="py-4">
        <h5>{{ title }}:</h5>
        <input v-if="connectorId" v-model="downloadCombinedArchives" type="checkbox" id="dlFormat"><label v-if="connectorId" for="dlFormat">Combined archives</label>
        <table class="my-table" v-if="courses.length">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Ref. Code</th>
                <th v-if="connectorId">SCORM</th>
                <th v-if="isSuitablePage">Progress Tracking</th>
            </tr>
            <tr v-for="course in courses">
                <td>{{ course?.id }}</td>
                <td> <router-link :to="{name: 'course-detail', params: { course_id: course?.id }}" type="button" class="list-group-item list-group-item-action">{{ course?.name }}</router-link></td>
                <td>{{ course?.reference_code }}</td>
                <td v-if="connectorId">
                    <DownloadButton
                        v-if="course.scorm_package"
                        :url="'/archive/scorm/client/' + clientId + '/connectors/' + connectorId + '/courses/' + course?.id + '?format=' + format"
                        text="SCO Archive"
                    />
                </td>
                <td v-if="isSuitablePage">
                    <div class="progress-popup">
                        <a @click="openProgressModal(course?.id)" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">Reset Progress</a>
                    </div>
                </td>
            </tr>
        </table>
        <span v-else>None</span>

        <b-modal id="resetProgressModal" title="Reset Course Progress for Users" hide-footer>
            <SuccessBanner :success="success" :action="action"/>
            <div class="form-group">
                <Dropdown
                    v-if="platformUsers.length"
                    v-on:selected="(selected) => selectedUser = selected"
                    :options="platformUsers | addAllUsersOption"
                    :disabled="false"
                    class="search-select dropdown"
                    name="progressPlatformUser"
                    :maxItem="500"
                    placeholder="Select a user">
                </Dropdown>
            </div>

            <div class="btn-wrapper d-flex justify-content-center mt-2">
                <a v-if="platformUsers.length" @click="resetProgress(selectedCourse)" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                    Reset Progress
                </a>
                <h5 v-else class="text-primary">Course Tracking Already Clear!</h5>
            </div>
        </b-modal>
    </div>
</template>

<script>
import {mapGetters} from "vuex";
import {deleteClientCourseUserProgress, getClientCourseUsers} from "../api/client";
import SuccessBanner from "./forms/SuccessBanner.vue";
import {formatArrayForSelectInput, formatLaravelApiError} from "../utils/format";
import Dropdown from "vue-simple-search-dropdown";
import DownloadButton from "./DownloadButton.vue";

export default {
    name: "CoursesTable",
    components: {SuccessBanner, Dropdown, DownloadButton},
    props: {
        connectorId: Number,
        courses: Array,
        clientId: String,
        title: {
            type: String,
            default: 'Purchased Courses'

        }
    },
    data() {
        return {
            success: null,
            action: '',
            downloadCombinedArchives: false,
            selectedUser: '',
            selectedCourse: null,
            platformUsers: [],
        }
    },
    filters: {
        addAllUsersOption(obj) {
            //Hacky Fix as the Dropdown component does not support null values
            return [{id: 'NULL', name: 'All Users'}, ...obj]
        }
    },
    computed: {
        isSuitablePage() {
            return this.$route.name === 'client-detail'
                || this.$route.name === 'connector-detail';
        },
        format() {
            if (this.downloadCombinedArchives) {
                return 'combined'
            } else {
                return 'individual'
            }
        }
    },
    methods: {
        async resetProgress(courseId) {
            try {
                await deleteClientCourseUserProgress(this.clientId, courseId, [this.selectedUser])
                this.action = 'Reset Progress'
                this.success = true
            } catch (e) {
                this.action = formatLaravelApiError(e)
                this.success = false
            }
        },
        async openProgressModal(courseId) {
            this.success = null
            this.action = ''
            try {
                const res = await getClientCourseUsers(
                    this.clientId,
                    courseId
                )

                this.platformUsers = formatArrayForSelectInput(res.data.platform_users)
            } catch (e) {
                this.action = formatLaravelApiError(e)
                this.success = false
            }

            this.selectedCourse = courseId
            this.$bvModal.show('resetProgressModal')
        }
    }
}
</script>

<style scoped>
#dlFormat {
    margin-left: 2rem;
    margin-right: 10px;
}
</style>
