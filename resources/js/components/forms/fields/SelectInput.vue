<template>
	<div class="input-wrapper">
		<select :name="name" :id="name" :value="value" @change="$emit('input', $event.target.value)" class="form-control" :required="required">
			<option v-if="placeholder" value="" disabled>{{ placeholder }}</option>
			<option :selected="option == value" v-for="option in modifiedOptions" :value="option.id">
				{{ option.name }}
			</option>
		</select>
		<span v-show="error" class="help-block error text-danger">
            {{ error }}
        </span>
	</div>
</template>

<script>

export default {
	name: 'SelectInput',
	props: {
		value: String,
		options: {
			type: Array,
			require: true
		},
		'name': String,
		'placeholder': String,
		'error': Object,
		'required': {
			default: true,
			type: Boolean
		}
	},
	computed: {
		modifiedOptions() {
			if (!this.required) {
				return [{ id: '', name: 'None' }, ...this.options];
			}
			return this.options;
		}
	}
}
</script>
