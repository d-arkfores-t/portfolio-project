<template>
    <div class="input-wrapper">
        <input
            :value="value"
            @input="$emit('input', $event.target.value)"
            data-vv-delay="100"
            v-validate="'required|url'"
            class="form-control"
            type="url"
            :placeholder="placeholder"
            :required="required"
        >
        <span v-show="error" class="help-block error text-danger">
            {{ error }}
        </span>
    </div>
</template>

<script>
export default {
    name: 'UrlInput',
    props: {
        'value': String,
        'placeholder': String,
        'error': Object|Boolean,
        'required': {
            default: true,
            type: Boolean
        },
    }
}
</script>
