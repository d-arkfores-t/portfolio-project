<template>
    <div>
        <div v-for="(courses, type) in groupedCourses" :key="type">
            <h6 class="type-heading collapsed" data-toggle="collapse" :data-target="'#collapse-' + type">
                <i class="fa fa-chevron-down"></i>
                <i class="fa fa-chevron-up"></i>
                {{ type | slugToTitle }}
            </h6>
            <div :id="'collapse-' + type" class="collapse">
                <CheckboxesInput v-model="selectedCourses" :options="courses" name="courses"/>
            </div>
        </div>
    </div>
</template>

<script>
import CheckboxesInput from '../../../components/forms/fields/CheckboxGroupInput.vue'
import {slugToTitle} from "../../../utils/format"

export default {
    name: 'CourseCheckboxesInput',
    components: {
        CheckboxesInput,
    },
    props: {
        courses: {
            type: Array,
            required: true,
        },
        value: {
            type: Array,
            default: () => []
        }
    },
    data() {
        return {
            selectedCourses: [],
        }
    },
    created() {
        this.selectedCourses = this.value.map(course => course.id)
    },
    computed: {
        groupedCourses() {
            const grouped = this.groupCoursesByType(this.courses)
            for (const type in grouped) {
                grouped[type] = this.sortCoursesAlphabetically(grouped[type])
            }
            return grouped
        },
    },
    methods: {
        groupCoursesByType(courses) {
            return courses.reduce((acc, course) => {
                if (!acc[course.course_type]) {
                    acc[course.course_type] = []
                }
                acc[course.course_type].push(course)
                return acc
            }, {})
        },
        sortCoursesAlphabetically(courses) {
            return courses.sort((a, b) => a.name.localeCompare(b.name))
        },
    },
    watch: {
        selectedCourses(newVal) {
            this.$emit('input', newVal)
        },
    },
    filters: {
        slugToTitle,
    },
}
</script>

<style>
    .type-heading {
        .fa {
            font-size: 0.8em;
        }
        font-weight: bold;
        margin-left: -1rem;
        cursor: pointer;
    }
</style>
