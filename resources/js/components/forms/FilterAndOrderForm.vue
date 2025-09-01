<template>
    <div class="container mb-4">
        <div class="row justify-content-center">
            <div class="col-7">
                <input v-model="search" type="text" class="form-control" placeholder="Search...">
            </div>
            <div class="col-2">
                <select v-model="orderColumn" class="form-control" id="orderColumn">
                    <option value="" disabled>Order By</option>
                    <option v-for="(name, key) in orderColumns" :value="key">{{ name }}</option>
                </select>
            </div>
            <div class="col-2">
                <select v-model="type" class="form-control" id="orderType">
                    <option value="" disabled>Sort</option>
                    <option value="asc">Ascending</option>
                    <option value="desc">Descending</option>
                </select>
            </div>
        </div>
    </div>
</template>

<script>

export default {
    name: "FilterAndOrderForm",
    props: {
        collection: Array,
        orderColumns: Object,
        orderType: {
            type: String,
            default: 'asc'
        },
    },
    data() {
        return {
            search: '',
            type: this.orderType,
            orderColumn: Object.keys(this.orderColumns)[0],
            dateFieldName: 'Date'
        }
    },
    watch: {
        collection() {
            this.filterAndOrderCourses()
        },
        type() {
            this.filterAndOrderCourses()
        },
        orderColumn() {
            this.filterAndOrderCourses()
        },
        search() {
            this.filterAndOrderCourses()
        },
    },
    methods: {
        filterAndOrderCourses() {
            let collection = this.search ? this.filterCollection() : this.collection;

            let order = this.orderColumn
            let type = this.type
            if (Object.values(this.orderColumns).includes(this.dateFieldName)) {
                let key = _.findKey(this.orderColumns, (value) => value === this.dateFieldName)
                order = [this.orderColumn, key]
                type = [this.type, 'desc']
                console.log('test', this.orderColumn, this.type)
            }

            let sortedCollection = _.orderBy(collection, order, type);
            this.$emit('filter', sortedCollection);
        },
        filterCollection() {
            return this.collection.filter(item => this.deepSearch(item, this.search));
        },
        deepSearch(obj, searchTerm) {
            if (_.isString(obj)) {
                return obj.toLowerCase().includes(searchTerm.toLowerCase());
            }

            if (_.isObject(obj)) {
                return _.some(obj, value => this.deepSearch(value, searchTerm));
            }

            return false;
        }
    },
}
</script>
