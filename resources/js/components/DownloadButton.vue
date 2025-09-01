<template>
    <a :href="url"
       target="_blank"
       class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm mx-1">
        <i class="fas fa-download fa-sm text-white-50"></i>
        {{ text }}
    </a>
</template>
<script>
export default {
    name: "DownloadButton",
    props: {
        url: String,
        text: String,
    }
}
</script>
