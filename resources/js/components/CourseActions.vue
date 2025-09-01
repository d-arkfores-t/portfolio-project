<template>
    <div class="actions">
<!--        <button type="button" class="btn btn-primary" @click="$store.dispatch('addModule', id)"><i class="fas fa-plus"></i></button>-->
        <router-link :to="{name: 'course-edit', params: {course_id: id}}" type="button" class="btn btn-success"><i class="fas fa-edit"></i></router-link>
<!--        <button type="button" class="btn btn-danger"  @click="$store.dispatch('deleteCourse', id)"><i class="far fa-trash-alt"></i></button>-->
    </div>
</template>

<script>
export default {
    name: "CourseActions",
    props: {
        id: Number
    }
}
</script>
