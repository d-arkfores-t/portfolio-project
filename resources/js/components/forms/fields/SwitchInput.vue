<template>
    <div class="form-control border-0">
        <div class="input-wrapper">
            <div class="custom-control custom-switch">
                <input type="checkbox"
                       :checked="value"
                       @input="$emit('input', !!$event.target.checked)"
                       class="custom-control-input"
                       :id="'customSwitch' + name"
                >
                <label class="custom-control-label" :for="'customSwitch' + name"></label>
            </div>
            <span v-show="error" class="help-block error text-danger">
            {{ error }}
        </span>
        </div>
    </div>
</template>

<script>
export default {
    name: 'SwitchInput',
    props: {
        'value': Boolean,
        'name': String,
        'error': Object|Boolean,
        'required': {
            default: true,
            type: Boolean
        },
    }
}
</script>

<style scoped>

.input-wrapper {
    margin-left: -.8rem;
}
</style>
