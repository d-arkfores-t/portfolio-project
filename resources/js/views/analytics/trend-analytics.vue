<template>
    <div class="container">

        <p>
            <h3 style="display: inline; margin: 0;">Site Info  : {{ siteUrl }} [{{ cliId }}] </h3><p><span>(Last read  {{ datelastread }})
            <router-link :to="{name: 'client-site-analytics', params: { client_id: cliId }}" type="button" class="list-group-item list-group-item-action" style="display: inline-block; background-color:dodgerblue; color:white">Back</router-link>
    </span>
    </p>

    <h1>Trend Analytics :  {{ graphLabel }}</h1><br>
    <div>
        <span>Reporting Range : </span>
        <select name="rangeDrop" id="rangeDrop" v-model="reportDrop">
            <option value="1month">4 Weeks</option>
            <option value="3months">3 Months</option>
            <option value="6months">6 Months</option>
            <option value="1year">1 Year</option>
        </select>
    </div>
    <div style="width:90%" class="chart-container">
        <canvas id="TrendChart"></canvas>
    </div>

    </div>
</template>

<script>
import {getTrendAnalytics} from "../../api/analytics";

export default {
    name: "trend_analytics",
    data() {
        // Mock values - populate via api
        return {

            reportDrop: '1month',
            cliId: this.$route.params.client_id, // TODO link to  prior form
            graphDataType: '',
            graphLabel: '',
            graphData: {},
            trendData : {
                datatorender: [],
                datarangelabels: [],
            },
            siteUrl:  this.$route.params.siteUrl,
            datelastread:  this.$route.params.datelastread,
            datarange: {}
        };
    },
    created() {
        // TODO These need the values from the form to be passed in
        this.cliId = this.$route.params.client_id;
        this.graphDataType = this.$route.params.graphType;
        this.graphLabel = this.$route.params.graphLabel;
        this.siteUrl = this.$route.params.siteUrl;
        this.datelastread = this.$route.params.datelastread;
        this.getdata();
        this.changeRange();
    },

    watch: {
        reportDrop(newval, oldval) {
            if (newval !== oldval) {
                this.changeRange();
            }
           }
        },

    methods: {
        async getdata() {
            // TODO Take rangeDrop and request the data from the server for the bar graph
            console.log('Client ' + this.cliId);
            console.log('Report Type ' + this.graphDataType);
            console.log('Report Drop ' + this.reportDrop);

            // TODO reinstate the actual data feed - mocking data values for now
            let res = await getTrendAnalytics(this.cliId, this.reportDrop, this.graphDataType);
            const calldata = res['request']['response'];
            // this.TrendData = calldata;
            console.log('Response data : ' + calldata);

            const data = JSON.parse(calldata);

            // Extract dates and values
            this.dataRange = data[0].dataRange;
            console.log('data / range full : ' + this.dataRange);
            this.changeRange();
        },
        changeRange() {

            let dates = {};
            let values = {};

            switch (this.reportDrop) {
                case "1month":
                    dates = this.dataRange.range1month.map(entry => entry.date);
                    values = this.dataRange.range1month.map(entry => entry.value);
                    break;
                case "3months":
                    dates = this.dataRange.range3month.map(entry => entry.date);
                    values = this.dataRange.range3month.map(entry => entry.value);
                    break;
                case "6months":
                    dates = this.dataRange.range6month.map(entry => entry.date);
                    values = this.dataRange.range6month.map(entry => entry.value);
                    break;
                case "1year":
                    dates = this.dataRange.range1year.map(entry => entry.date);
                    values = this.dataRange.range1year.map(entry => entry.value);
                    break;
            }

            // Data for the chart
            let graphInfo = {
                labels: dates, // Labels for the segments
                datasets: [
                    {
                        label: this.graphLabel,
                        data: values, // Values for the bar chart
                        // backgroundColor: [
                        //     'rgba(255, 99, 132, 0.6)',  // Red
                        //     'rgba(54, 162, 235, 0.6)',  // Blue
                        //     'rgba(255, 206, 86, 0.6)',  // Yellow
                        //     'rgba(75, 192, 192, 0.6)',  // Green
                        // ],
                        borderWidth: 1, // Border width for segments
                    },
                ],
            };

            // Config for the chart
            this.graphData = {
                type: 'bar', // Bar chart type
                data: graphInfo,
                legend: this.datarangelabels,
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top', // Position of the legend
                        },
                        tooltip: {
                            enabled: true, // Enables tooltips on hover
                        },
                    },
                    // cutout: '50%', // Adjusts the size of the donut hole
                },
            };

            // Render the chart
            const ctx = document.getElementById('TrendChart').getContext('2d');
            new Chart(ctx, this.graphData);
        }
    }
}
</script>

<style scoped>

</style>
