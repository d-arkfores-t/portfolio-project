<template>
	<section class="task-edit">
		<h3 class="task-edit__title">
			Edit task
		</h3>
		<div class="task-edit__content">
			<article class="task-edit__item">
				<label class="task-edit__subtitle">
					Task name
				</label>
				<input
					v-model="taskCopy.name"
					class="task-edit__field"
					type="text"
				>
			</article>

			<UIButton
				class="task-edit__button-save button--bg-color-3"
				@button-click="
					editTaskName(task);
					emitTaskEditClose();
				"
			>
				<span class="button__icon">
					<i class="icon">
						<FontAwesomeIcon :icon="['fas', 'edit']" />
					</i>
				</span>
				<span>Save</span>
			</UIButton>
		</div>
	</section>
</template>

<script>
	import { mapActions } from "vuex";
	import UIButton from "../UI/UIButton.vue";
    import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
    import { library } from "@fortawesome/fontawesome-svg-core";
    import { faEdit } from '@fortawesome/free-solid-svg-icons'

    library.add(faEdit)

	export default {
		"name": "TaskEdit",
		"components": {
			UIButton,
            FontAwesomeIcon
		},
		"props": {
			"task": {
				"type": Object,
				"required": true,
			},
		},
		data() {
			return {
				"taskCopy": this.task,
			};
		},
		"watch": {
			task(newVal, oldVal) {
				if (newVal !== oldVal) {
					this.taskCopy = newVal;
				}
			},
		},
		"methods": {
			...mapActions([
				"updateTask",
			]),
			editTaskName(task) {
				this.updateTask(task);
			},
			emitTaskEditClose() {
				this.$emit("task-edit-close");
			},
		},
	};
</script>

<style lang="scss" scoped>
	.task-edit {
		&__title {
			margin-bottom: 2em;
			font-size: 2.8em;
			font-weight: bold;
		}

		&__content {
			display: flex;
			flex-direction: column;
			justify-content: center;
		}

		&__item {
			display: flex;
			flex-direction: column;

			> * {
				&:not(:last-child) {
					margin-bottom: 1.2em;
				}
			}
		}

		&__subtitle {
			margin-bottom: 1em;
			font-size: 1.8em;
		}

		&__field {
			padding: 1.2em;
			overflow: hidden;
			border: 0.2em solid $color-brand-3;
			border-radius: 0.5em;
			background-color: $color-white;
			font-size: 1.5em;
		}

		&__button-save {
			align-self: flex-end;
			max-width: 10em;
			margin-top: 2em;
		}
	}
</style>
