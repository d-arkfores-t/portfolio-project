<template>
	<div class="dashboard">
        <Loading v-if="getLoading" />
		<DashboardInfo />
		<DashboardContent />
	</div>
</template>

<script>
	import { mapActions, mapGetters } from "vuex";
	import DashboardInfo from "../Dashboard/DashboardInfo.vue";
	import DashboardContent from "../Dashboard/DashboardContent.vue";
	import Loading from "../Dashboard/Loading.vue";
    import store from "../../../vuex.js";

	export default {
		"name": "Dashboard",
        "props": {
            "id": {
                "type": String,
                "required": true,
            },
            "taskList": {
                "type": Array,
                "required": false,
            },
            "storeModule": {
                "type": Object,
                "required": false,
            }
        },
        data() {
            return {
                namespace: 'todo-list',
                tasklistSet: false,
            };
        },
		"components": {
			DashboardInfo,
			DashboardContent,
            Loading,
		},
        watch: {
            taskList: {
                handler: function (value) {
                    if (!this.tasklistSet) {
                        this.setTaskList(value)
                        this.tasklistSet = true
                    }
                },
                deep: true
            },
        },
        computed: {
            ...mapGetters([
                "getLoading",
            ]),
        },
        created() {
            store.registerModule(this.namespace, this.storeModule)
        },
        beforeDestroy() {
            store.unregisterModule(this.namespace);
        },
        "methods": {
			...mapActions([
				"setTaskList",
			]),
		},
	};
</script>

<style lang="scss" scoped>
	.dashboard {
        font-size: 10px;
		position: relative;
		width: 100%;
		max-width: 1000px;
		margin: 0 auto 3em;
		overflow: hidden;
		transition: 0.5s ease-in-out 0s;
		background-color: $color-white;
		box-shadow: -0.2em 0.2em 0.2em -0.1em rgba($color-black, 0.15);

		@include media("md") {
			width: 100%;
			max-width: inherit;
		}
	}
</style>
