import {getCourses, getCourseTypes, getScormPackages} from "../api/course";
import { getBundles } from "../api/bundle";

export default {
    async getCourses(ctx){
        try {
            let res = await getCourses()
            ctx.commit('setCourses', res.data)
        } catch (e) {
            this.errorMessage = e.message
            console.error("There was an error!", e)
            ctx.commit('setCourses', [])
        }
    },
    async getBundles(ctx) {
        try {
            let res = await getBundles()
            ctx.commit('setBundles', res.data)
        } catch (e) {
            this.errorMessage = e.message
            console.error("There was an error!", e)
            ctx.commit('setBundles', [])
        }
    },
    async getCourseTypes(ctx) {
        try {
            let res = await getCourseTypes()
            ctx.commit('setCourseTypes', res.data)
        } catch (e) {
            this.errorMessage = e.message
            console.error("There was an error!", e)
            ctx.commit('setCourseTypes', [])
        }
    },
    async getScormPackages(ctx) {
        try {
            let res = await getScormPackages()
            ctx.commit('setScormPackages', res.data)
        } catch (e) {
            this.errorMessage = e.message

            console.error("There was an error!", e)
            ctx.commit('setScormPackages', [])
        }
    },

    deleteCourse(context, courseID) {
        axios.delete("/courses/" + courseID)
            .then(response => {
                this.course = response.data.course
                this.section = response.data.section

                console.log(response.data)

            })
            .catch(error => {
                this.errorMessage = error.message
                console.error("There was an error!", error)
            })
    }

}
