export const removeCurrentIdOnLeave = {
    beforeRouteLeave(to, from, next) {
        this.$store.dispatch("setCurrentId", null);
        next()
    }
}
