<template>
	<div class="dashboard-info">
		<ul class="dashboard-info__list">
			<li class="dashboard-info__item">
				<UITag
					tag-name="Items"
					:tag-value="totalTaskList"
				/>
			</li>
			<li class="dashboard-info__item">
				<UITag
					tag-name="Selected"
					:tag-value="totalTaskListDone"
				/>
			</li>
		</ul>
		<ul class="dashboard-info__list">
			<li
				v-if="totalTaskListDone !== 0"
				class="dashboard-info__item"
			>
				<UIButton
					class="button--bg-color-error button--small"
					@button-click="removeTaskListDone()"
				>
					<span class="button__icon">
						<i class="icon">
							<FontAwesomeIcon icon="trash" />
						</i>
					</span>
					<span class="button__text">
						selected
					</span>
				</UIButton>
			</li>
			<li class="dashboard-info__item">
				<UIButton
                    v-if="$store.state['todo-list'].task.deleteAll"
					class="button--bg-color-error button--small"
					@button-click="removeTaskList()"
				>
					<span class="button__icon">
						<i class="icon">
							<FontAwesomeIcon icon="trash" />
						</i>
					</span>
					<span class="button__text">
						items
					</span>
				</UIButton>
			</li>
		</ul>
	</div>
</template>

<script>
	import { mapGetters, mapActions } from "vuex";
	import UIButton from "../UI/UIButton.vue";
	import UITag from "../UI/UITag.vue";
    import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
    import { library } from "@fortawesome/fontawesome-svg-core";
    import { faTrash } from '@fortawesome/free-solid-svg-icons'

    library.add(faTrash)

	export default {
		"name": "DashboardInfo",
		"components": {
			UIButton,
			UITag,
            FontAwesomeIcon
		},
		"computed": {
			...mapGetters({
				"totalTaskList": "getTotalTaskList",
				"totalTaskListDone": "getTotalTaskListDone",
			}),
		},
		"methods": {
			...mapActions([
				"removeTaskList",
				"removeTaskListDone",
			]),
		},
	};
</script>

<style lang="scss" scoped>
	.dashboard-info {
		display: flex;
		flex-wrap: wrap;
		justify-content: flex-end;
		width: 100%;
		padding: 0.5em;
		background-color: $color-ghost;
		font-size: 1.4em;

		&__list {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: flex-end;
			list-style: none;
            margin-bottom: 0;
		}

		&__item {
			margin: 0.5em;
		}
	}
</style>
