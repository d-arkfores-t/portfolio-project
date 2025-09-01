<template>
    <div v-if="success" class="alert alert-success">
        <strong>Success!</strong><br>{{ action }}
    </div>
    <div v-else-if="success === false" class="alert alert-danger">
        <strong>Error!</strong><br><span v-html="action"></span>
    </div>
</template>

<script>
export default {
    name: "SuccessBanner",
    props: {
        'action': String,
        'success': Boolean,
    }
}
</script>
