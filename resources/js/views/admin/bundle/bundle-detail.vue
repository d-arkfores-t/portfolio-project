<template>
    <div class="container" v-if="bundle">
        <SuccessBanner :success="successMessage" :action="successMessage"/>
        <h2><i class="fas fa-fw fa-box"></i> <strong>Bundle</strong>: {{ bundle.name }}</h2>
        <BundleActions :id="bundle.id"/>
        <div class="card mt-4">
            <div class="card-body">
                <aside class="float-right">
                    <p>
                        <DownloadButton
                            :url="'/archive/scorm-template/bundle/' + bundle.id + '?format=individual'"
                            text="Individual Connectors"
                        />
                        <DownloadButton
                            :url="'/archive/scorm-template/bundle/' + bundle.id + '?format=combined'"
                            text="Combined Connectors"
                        />
                    </p>
                </aside>
                <p>ID: {{ bundle.id }}</p>
                <p>Name: {{ bundle.name }}</p>
                <p>Description: {{ bundle.description }}</p>
                <CoursesTable :courses="bundle.courses"/>
            </div>
        </div>
    </div>
</template>

<script>
import VeeValidate from "vee-validate";
import { getBundle } from "../../../api/bundle";
import CoursesTable from "../../../components/CoursesTable.vue";
import SuccessBanner from "../../../components/forms/SuccessBanner.vue";
import BundleActions from "../../../components/BundleActions.vue";
import DownloadButton from "../../../components/DownloadButton.vue";

Vue.use(VeeValidate);

export default {
    name: 'bundleDetail',
    components: {
        DownloadButton,
        BundleActions,
        SuccessBanner,
        CoursesTable,
    },
    data() {
        return {
            bundle: null,
            errorMessage: '',
        };
    },
    computed: {
        successMessage() {
            if (this.$route.query.updated) {
                return 'Bundle updated.';
            } else if (this.$route.query.created) {
                return 'Bundle created.';
            }
            return null;
        },
    },
    created() {
        this.$store.dispatch('setCurrentId', this.$route.params.bundle_id);
        this.getBundleDetail();
    },
    methods: {
        async getBundleDetail() {
            try {
                const res = await getBundle(this.$route.params.bundle_id);
                this.bundle = res.data;
            } catch (e) {
                this.errorMessage = e.response.data.message;
            }
        },
    },
};
</script>
