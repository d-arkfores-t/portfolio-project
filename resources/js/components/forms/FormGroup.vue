<template>
    <div class="form-group row">
        <label :for="inputName" class="col-sm-2 col-form-label">{{ title }}</label>
        <div class="col-sm-4">
            <slot></slot>
        </div>
    </div>
</template>

<script>
export default {
    name: "FormGroup",
    props: {
        'title': String,
        'inputName': String,
    }
}
</script>
