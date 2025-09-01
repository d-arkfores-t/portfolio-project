<template>
    <div class="py-4">
        <h5 v-if="title">{{ title }} ({{ licenses[0].type | capitalize }}):</h5>
        <table class="my-table" v-if="licenses.length">
            <tr>
                <th>ID</th>
                <th>Platform User ID</th>
                <th>Platform User Name</th>
                <th v-if="isAccess">Course</th>
                <th>Activated</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Reset</th>
            </tr>
            <tr v-for="license in licenses" :key="license.id">
                <td>{{ license.id }}</td>
                <td>{{ license.platform_user_id ?? 'Unassigned' }}</td>
                <td>{{ license.platform_user_name ?? 'Unassigned' }}</td>
                <td v-if="isAccess">{{ license?.course?.name }}</td>
                <td>{{ license.activated | toReadableDate }}</td>
                <td>{{ license.start_date | toReadableDate }}</td>
                <td>{{ license.end_date | toReadableDate }}</td>
                <td><button class="btn btn-danger" v-if="license.activated" @click="reset(license.id)"><i class="fas fa-sync-alt"></i></button></td>
            </tr>
        </table>
        <span v-else>No licenses found</span>
    </div>
</template>

<script>
import {toReadableDate, toBoolString} from "../utils/format";
import {capitalize} from "lodash/string";
import {resetLicence} from "../api/licence";
export default {
    name: "LicensesTable",
    props: {
        title: {
            type: String,
            default: 'Licenses'
        },
        licenses: Array,
    },
    computed: {
        isAccess() {
            return this.licenses[0].type === 'access'
        }
    },
    methods: {
        async reset(id) {
            try {
                if (confirm('Are you sure you want to reset licence '+ id + '? Please consider carefully, as this cannot be undone and will affect client access.')) {
                    await resetLicence(id)
                    this.$emit('reset')
                }
            } catch (e) {
                console.error('Error!', e)

            }
        }
    },
    filters: {
        toReadableDate,
        toBoolString,
        capitalize
    }
}
</script>
