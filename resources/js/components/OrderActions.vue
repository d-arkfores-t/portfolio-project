<template>
    <div class="actions">
        <router-link :to="{name: 'order-edit', params: {order_id: id}}" type="button" class="btn btn-success"><i class="fas fa-edit"></i></router-link>
    </div>
</template>

<script>
export default {
    name: "OrderActions",
    props: {
        id: Number
    }
}
</script>
