<template>
    <div class="actions">
<!--        <button type="button" class="btn btn-primary" @click="$store.dispatch('addModule', id)"><i class="fas fa-plus"></i></button>-->
        <router-link :to="{name: 'bundle-edit', params: {bundle_id: id}}" type="button" class="btn btn-success"><i class="fas fa-edit"></i></router-link>
<!--        <button type="button" class="btn btn-danger"  @click="$store.dispatch('deleteCourse', id)"><i class="far fa-trash-alt"></i></button>-->
    </div>
</template>

<script>
export default {
    name: "BundleActions",
    props: {
        id: Number
    }
}
</script>
