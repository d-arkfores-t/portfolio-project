<template>
    <div class = "card">
        <div class = "card-header">
            <a class = "card-link" data-toggle="collapse" :href="'#collapse' + id">
                {{ title }}
            </a>
        </div>

        <div :id="'collapse' + id" class = "collapse show" >
            <div class = "card-body">
                <slot></slot>
            </div>
        </div>
    </div>
</template>

<script>
import {mapGetters} from "vuex";

export default {
    name: "Accordion",
    props: {
        'title': String,
        'id': String
    },
    methods: {},
    computed: {
    ...mapGetters(["user"]),
    },
}
</script>
