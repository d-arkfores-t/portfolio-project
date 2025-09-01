<template>
    <div class="container">

        <div style="width:35%" class="chart-container">
            <canvas id="myDonutChart"></canvas>
        </div>
        <p><span>Site Info  : </span><h3>{{ siteUrl }} [{{ cliId }}] </h3><p><span>(Last read  {{ datelastread }}) </span>
        <div class="report-header"><div class="report-range-header">Reporting Range : </div>
            <select name="rangeDrop" id="rangeDrop" v-model="reportDrop" @change="changeRange">
                <option value="1month">4 Weeks</option>
                <option value="3months">3 Months</option>
                <option value="6months">6 Months</option>
                <option value="1year">1 Year</option>
            </select>
            <div class="range-totals float-right">Total Allocation : {{ overallAllocated }}</div>
            <div class="range-totals float-right">Total Completed : {{ overallCompleted }}</div>
            <div class="range-totals float-right">Total Deallocation : {{ overallDeallocated }}</div>
            <aside class="float-right">
                <p>
                    <DownloadButton
                        :url="downloaddataurl"
                        text="Download Dataset"
                    />
                </p>
            </aside>
        </div>
        <br>
        <h1>Completion Analytics</h1><br>
        <table class="styled-table">
            <thead>
            <tr class="table-width-full">
                <th class="table-stats-medium">Category</th>
                <th class="table-stats-medium">Code</th>
                <th class="table-stats-wide">Name</th>
                <th class="table-stats-narrow">Alloc</th>
                <th class="table-stats-narrow">Cert</th>
                <th class="table-stats-narrow">Dealloc</th>
            </tr>
            </thead>
            <tbody>
                <template v-for="(categoryRow) in categories">
                    <!-- Category Row (Spanning all columns) -->
                    <tr class="table-width-full">
                        <td>{{ categoryRow.category }}</td>
                        <td v-for="n in 5" :key="n"></td>
                    </tr>
                        <!-- Course Rows under the Category -->
                        <template v-for="(courseItem) in courseRows">
                            <template v-if="courseItem.category === categoryRow.category">
                                <tr class="table-width-full">
                                    <td></td>
                                    <td>{{ courseItem.certif }}</td>
                                    <td>{{ getCourseNameFromId(courseItem.certif) | truncateText }}</td>
                                    <td>{{ courseItem.courseAlloc }}</td>
                                    <td>{{ courseItem.courseCompletions }}</td>
                                    <td>{{ courseItem.courseDealloc }}</td>
                                </tr>
                        </template>
                </template>
            </template>
            </tbody>
        </table>
    </div>
</template>

<script>
import {getCompletionAnalytics} from "../../api/analytics";
import DownloadButton from "../../components/DownloadButton.vue";
import {mapActions, mapGetters} from "vuex";

export default {
    name: "completion_analytics",
    components: {
        DownloadButton,
    },
    filters: {
        truncateText(text) {
            if (!text) return '';
            return text.length > 40 ? text.substring(0, 40) + "..." : text;
        }
    },
    data() {
        return {
            overallCompleted: 0,
            overallAllocated: 0,
            overallDeallocated: 0,
            reportdrop: '1month',
            cliId:  this.$route.params.client_id, // TODO link to  prior form
            courseRows: {
                category: '',
                certif: '',
                totalloc: '',
                totcompletions: '',
                totdealloc: '',
            },
            completionData: [],
            categories: {
                category: '',
            },
            reportDrop: '1month',
            coursesData: {
                course: '',
                category: '',
                alloc_1_month: '',
                dealloc_1_month: '',
                certify_1_month: '',
                alloc_3_month: '',
                dealloc_3_month: '',
                certify_3_month: '',
                alloc_6_month: '',
                dealloc_6_month: '',
                certify_6_month: '',
                alloc_12_month: '',
                dealloc_12_month: '',
                certify_12_month: '',
            },
            graphData: {
                labels: [],
                datasets: [],
            },
            siteUrl:  this.$route.params.siteUrl,
            datelastread:  this.$route.params.datelastread,
            downloaddataurl : '',
        };
    },

    watch: {
        analytics(newval, oldval) {
            this.categories = newval?.categories;
            this.coursesData = newval?.coursesData;
            this.overallCompleted = newval?.overallCompleted;
            this.overallAllocated = newval?.overallAllocated;
            this.overallDeallocated = newval?.overallDeallocated;
        },

        reportDrop(newval, oldval) {
            // console.log('In watch :) ' + this.clientid);
            this.changeRange();
            this.updateGraph();
        },
    },

    computed: {
        ...mapGetters(['courses']),
    },
    created() {
        // Fetch the categories and coursesdata from the server
        this.getCourses();
        this.cliId = this.$route.params.client_id;
        this.coursesData = this.getAnalyticsDetail();
      },

    methods: {
        changeRange() {
            // based on the range being displayed - filter the data to be shown for 1 month/ 3 month/ 6 month or 1 year
            let courseAlloc = '';
            let courseDealloc = '';
            let courseComplete = '';

            this.overallCompleted = 0;
            this.overallAllocated = 0;
            this.overallDeallocated  = 0;

            this.courseRows = [];

            this.coursesData.forEach((courseItem) => {
                // filter the data based on the range selected

                switch (this.reportdrop) {
                    case '1month':
                        courseAlloc = courseItem.alloc_1_month;
                        courseDealloc = courseItem.dealloc_1_month;
                        courseComplete = courseItem.certify_1_month;
                        break;
                    case '3months':
                        courseAlloc = courseItem.alloc_3_month;
                        courseDealloc = courseItem.dealloc_3_month;
                        courseComplete = courseItem.certify_3_month;
                        break;
                    case '6months':
                        courseAlloc = courseItem.alloc_6_month;
                        courseDealloc = courseItem.dealloc_6_month;
                        courseComplete = courseItem.certify_6_month;
                        break;
                    case '1year':
                        courseAlloc = courseItem.alloc_12_month;
                        courseDealloc = courseItem.dealloc_12_month;
                        courseComplete = courseItem.certify_12_month;
                        break;
                    default:
                        courseAlloc = courseItem.alloc_1_month;
                        courseDealloc = courseItem.dealloc_1_month;
                        courseComplete = courseItem.certify_1_month;
                        break;
                }

                let dataDisplay = {};
                dataDisplay.category = courseItem.category;
                dataDisplay.certif = courseItem.course;
                dataDisplay.courseAlloc = courseAlloc;
                dataDisplay.courseDealloc = courseDealloc;
                dataDisplay.courseCompletions = courseComplete;

                // Fix the totals
                this.overallCompleted += +courseComplete;
                this.overallAllocated += +courseAlloc;
                this.overallDeallocated += +courseDealloc;
                this.courseRows.push(dataDisplay);
            });
            console.log('Run changeRange() complete');
            this.updateGraph();
        },

        updateGraph() {
            // Update the graph based on the data
            // Data for the chart
            this.graphData = {
                labels: ['Allocated', 'Completed', 'Deallocated'],
                datasets: [
                    {
                        label: 'Dataset 1',
                        data: [this.overallAllocated, this.overallCompleted, this.overallDeallocated], // Values for the donut chart
                        // data: [20, 40, 15], // Values for the donut chart
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.6)',  // Red
                            'rgba(54, 162, 235, 0.6)',  // Blue
                            'rgba(255, 206, 86, 0.6)',  // Yellow
                            'rgba(75, 192, 192, 0.6)',  // Green
                        ],
                        borderWidth: 1, // Border width for segments
                    },
                ],
            };

            // Config for the chart
            const config = {
                type: 'doughnut', // Donut chart type
                data: this.graphData,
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
                    cutout: '50%', // Adjusts the size of the donut hole
                },
            };

            // Render the chart
            const ctx = document.getElementById('myDonutChart').getContext('2d');
            new Chart(ctx, config);
        },

        async getAnalyticsDetail() {
            let catname = '';
            let res = await getCompletionAnalytics(this.cliId);

            let calldata = res['request']['response'];
            let data = JSON.parse(calldata); // Parse the calldata JSON string
            // // Extracting data
            // Step 1: Parse the JSON string in `calldata`
            const parsedData = JSON.parse(data[0].calldata);

            try {
                //
                // Extract required values
                this.coursesData = [];
                this.categories = [];
                // const categories = data.categories; // Access the first set of categories
                // Step 2: Extract the categories and courses
                const categories = parsedData.body.categories.flat(); // Flatten nested arrays
                categories.forEach((categoryObj) => {
                    console.log(`In Category: ${categoryObj.category}`);
                    catname = categoryObj.category;

                    let category = {};
                    category.categoryRow = categoryObj.category;
                    category.categoryIndex = categoryObj.category;
                    this.categories.push(categoryObj);

                    categoryObj.courses.forEach((course) => {
                        let courseItem = {};
                        // console.log(`  Course Name: ${course.name}`);
                        courseItem.course = course.name;
                        courseItem.category = catname;
                        courseItem.alloc_1_month = course.alloc_1_month;
                        courseItem.dealloc_1_month = course.dealloc_1_month;
                        courseItem.certify_1_month = course.complete_1_month;
                        courseItem.alloc_3_month = course.alloc_3_month;
                        courseItem.dealloc_3_month = course.dealloc_3_month;
                        courseItem.certify_3_month = course.complete_3_month;
                        courseItem.alloc_6_month = course.alloc_6_month;
                        courseItem.dealloc_6_month = course.dealloc_6_month;
                        courseItem.certify_6_month = course.complete_6_month;
                        courseItem.alloc_12_month = course.alloc_12_month;
                        courseItem.dealloc_12_month = course.dealloc_12_month;
                        courseItem.certify_12_month = course.complete_12_month;
                        this.coursesData.push(courseItem);
                    });
                });

                console.log(this.coursesData);

                this.prepDownloadDataset();
            } catch (error) {
                console.error("Error parsing JSON string:", error);
            }
            //
            // return data;
            this.changeRange();
        },

        ...mapActions(['getCourses']),

        getCourseNameFromId(courseId) {
            if (this.courses.find(course => course.reference_code === courseId)?.name !== undefined) {
                return this.courses.find(course => course.reference_code === courseId)?.name;
            } else {
                return '';
            }
        },

        prepDownloadDataset() {
            // Sample dataset (you can replace this with fetched data)
            let data = [
                ["Range","Category", "Certification", "Allocated", "Deallocated", "Certified"], // Headers
            ];

            // Add data rows - 1 month range
            this.coursesData.forEach ( courserow => {
                data.push(["1 month",courserow.category, courserow.course, courserow.alloc_1_month, courserow.dealloc_1_month, courserow.certify_1_month]);
            });
            // Add data rows - 1 month range
            this.coursesData.forEach ( courserow => {
                data.push(["3 month", courserow.category, courserow.course, courserow.alloc_3_month, courserow.dealloc_3_month, courserow.certify_3_month]);
            });
            // Add data rows - 1 month range
            this.coursesData.forEach ( courserow => {
                data.push(["6 month", courserow.category, courserow.course, courserow.alloc_6_month, courserow.dealloc_6_month, courserow.certify_6_month]);
            });
            // Add data rows - 12 month range
            this.coursesData.forEach ( courserow => {
                data.push(["12 month", courserow.category, courserow.course, courserow.alloc_12_month, courserow.dealloc_12_month, courserow.certify_12_month]);
            });

            // Convert array to CSV string
            let csvContent = data.map(row => row.join(",")).join("\n");

            // Create a Blob from CSV string
            const blob = new Blob([csvContent], { type: "text/csv" });

            // Create a downloadable link
            this.downloaddataurl = URL.createObjectURL(blob);
        },
    },
};


</script>

<style scoped>
.col-heading-category {
    text-align: left;
    padding: 15px;
}

.col-heading-course {
    text-align: left;
}

.col-heading-alloc {
    width: 20%;
}

.col-heading-completed {
    width: 20%;
}

.col-heading-dealloc {
    width: 20%;
}

.category-spacer-tr {
    height: 40px;
    padding: 15px;
}

.category-spacer-td {
    font-weight: bold;
    padding: 15px;
}

.data-row-category {
    padding: 15px;
}

.data-row-alloc {
    text-align: center;
    width: 10%;
}

.data-row-completed {
    text-align: center;
    width: 10%;
}

.data-row-dealloc {
    text-align: center;
    width: 10%;
}

.range-totals {
    margin-left: 15px;
    width:170px;
}

.table-width-full {
    width:100%;
}

.table-stats-narrow { width:10%; }
.table-stats-medium { width:20%;}
.table-stats-wide { width:40%; }

</style>
