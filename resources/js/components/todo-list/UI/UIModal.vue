<template>
	<div class="todo-modal">
		<slot name="modalButtonOpen" />
		<div class="todo-modal__overlay">
			<div class="todo-modal__box">
				<UIButton
					class="todo-modal__button-close button--line-black button--small"
					@button-click="emitCloseModal()"
				>
					<span class="button__icon">
						<i class="icon">
							<FontAwesomeIcon icon="times" />
						</i>
					</span>
				</UIButton>
				<slot name="modalInner" />
			</div>
		</div>
	</div>
</template>

<script>
	import UIButton from "../UI/UIButton.vue";

	export default {
		"name": "UIModal",
		"components": {
			UIButton,
		},
		"methods": {
			emitCloseModal() {
				this.$emit("modal-close");
			},
		},
	};
</script>

<style lang="scss" scoped>
	.todo-modal {
		&__overlay {
			display: flex;
			position: fixed !important;
			z-index: 999999 !important;
			top: 0;
			left: 0;
			align-items: center;
			justify-content: center;
			width: 100%;
			height: 100%;
			opacity: 0;
			background: rgba($color-black, 0.7);
			pointer-events: none;
		}

		&__button-close {
			position: absolute;
			top: 1em;
			right: 1em;
			border-radius: 50%;
		}

		&__box {
			position: relative;
			width: 100%;
			max-width: 40em;
			padding: 3em;
			border-radius: 0.5em;
			background-color: $color-white;
			font-size: 1.6em;
		}

		&.is-open {
			.todo-modal {
				&__overlay {
					opacity: 1;
					pointer-events: all;
				}
			}
		}
	}
</style>
