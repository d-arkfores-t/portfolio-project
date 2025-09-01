<template>
    <div class="input-wrapper">
        <textarea
            data-vv-delay="100"
            v-validate="'required|alpha|min:3'"
            class="form-control"
            type="text"
            id="notes"
            @input="$emit('input', $event.target.value)"
            :placeholder="placeholder"
            :value="value"
        ></textarea>
        <span v-show="error" class="help-block error text-danger">
            {{ error }}
        </span>
    </div>
</template>

<script>
export default {
    name: 'TextInput',
    props: {
        'value': String,
        'placeholder': String,
        'error': Object|Boolean,
    }
}
</script>
