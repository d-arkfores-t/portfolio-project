<template>
    <div class="actions">
        <router-link class="btn btn-primary" :to="{name: 'client-detail', params: { clientID: id }}"><i class="fas fa-plus"></i></router-link>
        <router-link :to="{name: 'client-edit', params: {clientID: id}}" type="button" class="btn btn-success"><i class="fas fa-edit"></i></router-link>
        <button type="button" class="btn btn-danger"  @click="$store.dispatch('deleteClient', id)"><i class="far fa-trash-alt"></i></button>
    </div>
</template>

<script>
export default {
    name: "ClientActions",
    props: {
        id: String
    }
}
</script>
