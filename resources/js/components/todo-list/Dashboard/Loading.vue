<template>
    <div class="loading">
        <i class="icon d-flex justify-content-center align-items-center h-100">
            <font-awesome-icon :icon="['fas', 'spinner']" class="w-25 h-25" />
        </i>
    </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import { faSpinner } from "@fortawesome/free-solid-svg-icons";
import {FontAwesomeIcon} from "@fortawesome/vue-fontawesome";

library.add(faSpinner);

export default {
    name: "Loading",
    components: {
        FontAwesomeIcon,
    },
}
</script>

<style scoped>
    .loading {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        margin: auto;
        background-color: rgba(255, 255, 255, 0.5);
        z-index: 1000;
    }
</style>
