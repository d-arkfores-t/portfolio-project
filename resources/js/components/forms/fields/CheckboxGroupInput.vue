<template>
    <div class="input-wrapper">
        <div class="checkbox" v-for="option in options" :key="option.id">
            <label>
                <input
                    type="checkbox"
                    :value="option.id"
                    :checked="isChecked(option.id)"
                    @change="toggleSelection(option.id)"
                    :name="name"
                />
                {{ option.name }}
            </label>
        </div>
        <span v-if="!options.length">No options available</span>
        <span v-if="error" class="help-block error text-danger">
            {{ error }}
        </span>
    </div>
</template>

<script>
export default {
    name: 'CheckboxesInput',
    props: {
        value: {
            type: Array,
            required: true,
        },
        name: {
            type: String,
            required: true,
        },
        options: {
            type: Array,
            required: true,
        },
        error: {
            type: [Object, Boolean],
            default: false,
        },
    },
    methods: {
        isChecked(id) {
            return this.value.includes(id)
        },
        toggleSelection(id) {
            const newValue = this.value.includes(id)
                ? this.value.filter(item => item !== id)
                : [...this.value, id]
            this.$emit('input', newValue)
        },
    },
}
</script>
