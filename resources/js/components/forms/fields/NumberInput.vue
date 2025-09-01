<template>
    <div class="input-wrapper">
        <input
            :value="value"
            @input="$emit('input', Number($event.target.value))"
            data-vv-delay="100"
            v-validate="'required|integer'"
            class="form-control"
            type="number"
            :placeholder="placeholder"
            min="0"
            required
        >
        <span v-show="error" class="help-block error text-danger">
            {{ error }}
        </span>
    </div>
</template>

<script>
export default {
    name: 'NumberInput',
    props: {
        'value': Number,
        'placeholder': String,
        'error': Object|Boolean,
    }
}
</script>
