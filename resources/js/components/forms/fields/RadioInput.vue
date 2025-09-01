<template>
    <div class="input-wrapper">

        <div class="form-check form-check" v-for="(option, index) in options" :key="option.id">
            <input type="radio"
               :name="name"
               :value="option.id"
               :checked="option.id == value"
               :id="'tierRadio' + option.id"
               @change="$emit('input', $event.target.value)"
               class="form-check-input"
               required
            >
            <label class="form-check-label" :for="'tierRadio' + option.id">{{ option.name }}</label>
        </div>
        <span v-show="error" class="help-block error text-danger">
            {{ error }}
        </span>
    </div>
</template>

<script>
export default {
    name: 'RadioInput',
    props: {
        'value': String,
        'name': String,
        'options': Array,
        'error': Object|Boolean,
    }
}
</script>
