import api from '../'

export async function getCourses() {
    return await api.get("courses")
}

export async function getCourseTypes() {
    return await api.get("courses/types")
}

export async function getScormPackages() {
    return await api.get("courses/scorm-packages")
}

export async function getScormModules(coursePath) {
    return await api.get("courses/scorm-modules/" + coursePath)
}

export async function getCoursesByType(type) {
    return await api.get("courses", {
            filter: 'course_type',
            filter_value: type
        })
}


/**
 * Get a course by its ID
 *
 * @param id
 * @returns {*}
 */
export async function getCourse(id) {
    return await api.get("courses/" + id)
}

/**
 * Get a course type by its ID
 *
 * @param id
 * @returns {*}
 */
export async function getCourseType(id) {
    return await api.get("courses/types/" + id)
}

/**
 * Update a course using attributes defined in Laravel - app/Http/Requests/UpdateCourseRequest.php
 *
 * @param id
 * @param attributes
 */
export async function updateCourse(id, attributes) {
    return await api.patch('courses/' + id, attributes)
}

/**
 * Create a course using attributes defined in Laravel - app/Http/Requests/CreateCourseRequest.php
 *
 * @param attributes
 */
export async function createCourse(attributes) {
    return await api.post("courses", attributes)
}

export function deleteCourse() {

}
