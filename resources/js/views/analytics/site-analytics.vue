<template>
    <div class="container">
        <h1>Site Analytics</h1>
        <span v-if="founddata">
            <div v-if="statrows && statrows.length">
                <p>
                    <span>Site Info  : </span><h3>{{ siteUrl }} [{{ cliId }}] </h3><p><span>(Last read  {{ datelastread }}) </span>
                </p>
                <table class="results-table">
                    <tr>
                        <th class="stats-heading-statistic">Statistic</th>
                        <th class="stats-heading-label">Latest</th>
                        <th class="stats-heading-trend">Site Analysis</th>
                    </tr>
                    <tr v-for="(stat, index) in statrows" :key="index" style="height: 50px">
                        <td class="stats-heading-trend">{{ stat.label }}</td>
                        <td class="stats-value">{{ stat.value }}</td>
                        <td class="stats-trend">
                            <span v-if="stat.type === 'C'">
                                 <router-link :to="{name: 'client-completion-analytics', params: { client_id: cliId , siteUrl: siteUrl, datelastread: datelastread }}" type="button" class="list-group-item list-group-item-action" style="color:blue">Details</router-link>
                            </span>
                            <span v-if="stat.type === 'T'">
                                 <router-link :to="{name: 'client-trend-analytics', params: { client_id: cliId, graphType: stat.source, graphLabel: stat.label, range: '1month' , siteUrl: siteUrl, datelastread: datelastread}}" type="button" class="list-group-item list-group-item-action">Graph</router-link>
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
    </span><span v-else>
        <h2>No analytics data found for that LMS ..</h2>
    </span>

    </div>
</template>

<script>
import {getSiteAnalytics} from "../../api/analytics";

export default {
    name: "site-analytics",
    data() {
        return {
            cliId:  this.$route.params.client_id,
            statrows: [],
            datelastread: '',
            siteurl: '' ,
            dataclientid: '',
            founddata: true,
        };
    },

    created() {
        // Fetch the graphData and linkToGraph from the server or store
        this.cliId = this.$route.params.client_id;
        console.log('Getting stats data: ', this.cliId);
        this.getAnalyticsDetail();
    },
    methods: {
        async getAnalyticsDetail() {
            try {

                let res = await getSiteAnalytics(this.cliId);
                let calldata = res['request']['response'];
                const data = JSON.parse(calldata); // Parse the calldata JSON string
                // Extracting data

                data.forEach((item) => {
                    const parsedCalldata = JSON.parse(item.callData); // Parse the calldata JSON string

                    if (parsedCalldata.body === undefined) {
                        this.founddata = false;
                    } else {
                        const body = parsedCalldata.body;
                        this.statrows = this.decorateStatistics(body);

                        // Create a Date object
                        const dateStr = new Date(parseInt(body.epochtime));
                        this.datelastread = dateStr;
                        this.siteUrl = body.lmsloghash;
                        this.cliId = body.tenancyidnumber;
                        this.founddata = true;
                    }
                });
            } catch (e) {
                this.errorMessage = e.toString();
                this.founddata = false;
            }
        },

        decorateStatistics(body) {
            return [
                {    'label': 'Active Users',
                    'value': body.activeusers,
                    'source': 'active_users',
                    'type': 'T'
                },
                {
                    'label': 'Suspended Users',
                    'value': body.suspendedusers,
                    'source': 'suspended_users',
                    'type': 'T'
                },
                {
                    'label': 'Total Certifications',
                    'value': body.totalcertifications,
                    'source': 'total_certifications',
                    'type': 'C'
                },
                {
                    'label': 'Total Courses',
                    'value': body.totalcourses,
                    'source': 'total_courses',
                    'type': 'T'
                },
                {
                    'label': 'Total Cohorts',
                    'value': body.totalcohorts,
                    'source': 'total_cohorts',
                    'type': 'T'
                },
                {
                    'label': 'Total Certificates',
                    'value': body.totalcertificates,
                    'source': 'total_certificates',
                    'type': 'T'
                },
                {
                    'label': 'Total Certificate Issues',
                    'value': body.totalcertificateissues,
                    'source': 'total_certificate_issues',
                    'type': 'T'
                },
                {
                    'label': 'Total Programs',
                    'value': body.totalprograms,
                    'source': 'total_programs',
                    'type': 'T'
                },
                {
                    'label': 'Total Positions',
                    'value': body.totalpositions,
                    'source': 'total_positions',
                    'type': 'T'
                },
                {
                    'label': 'Learners Recent Access',
                    'value': body.totalrecentaccess,
                    'source': 'total_recent_access',
                    'type': 'T'
                },
                {
                    'label': 'Total Logged In Learners',
                    'value': body.totalloggedinusers,
                    'source': 'total_logged_in_users',
                    'type': 'T'
                },
                {
                    'label': 'Total Role Assignments',
                    'value': body.noofroleassignments,
                    'source': 'no_of_role_assignments',
                    'type': 'T'
                },
                {'label': 'DB Type', 'value': body.dbtype, 'type': 'N'},
                {'label': 'Site Theme', 'value': body.sitetheme, 'type': 'N'},
                {
                    'label': 'Total Department Frameworks',
                    'value': body.departmentframeworks,
                    'source': 'department_frameworks',
                    'type': 'T'
                },
                {
                    'label': 'Total Departments',
                    'value': body.departments,
                    'source': 'total_departments',
                    'type': 'T'
                },
                {
                    'label': 'Total Position Frameworks',
                    'value': body.positionframesworks,
                    'source': 'position_frameworks',
                    'type': 'T'
                },
                {'label': 'Total Jobs', 'value': body.jobs, 'source': 'jobs', 'type': 'T'},
                {
                    'label': 'Total Dynamic Rules',
                    'value': body.dynamicrules,
                    'source': 'dynamic_rules',
                    'type': 'T'
                },
                {
                    'label': 'Total Custom Reports:',
                    'value': body.customreports,
                    'source': 'custom_reports',
                    'type': 'T'
                },
            ];
        },
    }
}
</script>

<style scoped>
.stats-heading-statistic {
   width: 200px;
}

.stats-heading-label {
    width: 200px;
    padding-left: 25px;
}

.stats-heading-date {
    width: 120px;
    padding-right: 20px;
}

.stats-heading-trend {
    width: 120px;
    padding-right: 20px;
}

.stats-label {
    width: 200px;
    padding-left: 25px;
}

.stats-value {
    text-align: center;
}

.stats-date {
    width: 120px;
    text-align: center;
}

.stats-trend {
    width: 120px;
    text-align: center;
}
</style>
