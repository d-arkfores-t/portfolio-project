<template>
    <div class="container">
        <h2><i class="fas fa-fw fa-box"></i> <strong>Pre-defined</strong> Bundles</h2>
        <div>
            <FilterAndOrderForm @filter="filteredBundles = $event" :collection="bundles" :order-columns="orderColumns"/>

            <table class="my-table">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="bundle in displayedItems" :key="bundle.id">
                    <td> <router-link :to="{name: 'bundle-detail', params: { bundle_id: bundle.id }}" type="button" class="list-group-item list-group-item-action">{{ bundle.name }}</router-link></td>
                    <td>{{ bundle.name }}</td>
                    <td>{{ bundle.description }}</td>
                    <td>
                        <BundleActions :id="bundle.id"/>
                    </td>
                </tr>
                </tbody>
            </table>
            <Pager
                :items="bundles"
                :per-page="perPage"
                @page-changed="currentPage = $event"
            />
        </div>
    </div>
</template>

<script>
import SuccessBanner from "../../../components/forms/SuccessBanner.vue";
import {mapActions, mapGetters} from "vuex";
import BundleActions from "../../../components/BundleActions.vue";
import FilterAndOrderForm from "../../../components/forms/FilterAndOrderForm.vue";
import Pager from "../../../components/Pager.vue";

export default {
    name: 'bundleList',
    components: {
        Pager,
        FilterAndOrderForm,
        BundleActions,
        SuccessBanner,
    },
    data() {
        return {
            successMessage: '',
            filteredBundles: [],
            currentPage: 1,
            perPage: 10,
            orderColumns: {
                id: 'ID',
                name: 'Name',
            },
        };
    },
    computed: {
        ...mapGetters(['bundles']),
        displayedItems() {
            const start = (this.currentPage - 1) * this.perPage
            const end = start + this.perPage

            let bundles = this.filteredBundles
            const dataArray = Object.keys(bundles).map(val => bundles[val])
            return dataArray.slice(start, end)
        },
    },
    created() {
        this.getBundles();
    },
    methods: {
        ...mapActions(['getBundles']),
    },
};
</script>
