import Vue from "vue";

import Router from "vue-router";
import store from "./vuex";
import AdminLayout from "./views/admin/layout/index";
import {checkLogin} from "./api";
import {CONSTANTS} from "./constants";

Vue.use(Router);

let router = new Router({
    mode: "history",
    routes: [
        {
            path: "/login/:user_id?",
            name: "login",
            component: () => import("./views/login/index.vue")
        },
        {
            path: "/register",
            name: "register",
            component: () => import("./views/register/index.vue")
        },
        {
            path: "/verify/user/:id",
            name: "verify",
            props: true,
            component: () => import("./views/verify/index.vue")
        },
        {
            path: "/forgot-password",
            name: "forgot",
            component: () => import("./views/forgot/index.vue")
        },
        {
            path: "/reset/:token",
            name: "reset",
            component: () => import("./views/reset/index.vue")
        },
        {
            path: '/',
            redirect: '/client/all'
        },
        {
            path: "/admin",
            name: "admin",
            component: () => import("./views/admin/dashboard.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/course/all",
            name: "course-list",
            component: () => import("./views/admin/course/course-list.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/course/create",
            name: "course-create",
            component: () => import("./views/admin/course/course-create.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/course/:course_id",
            name: "course-detail",
            component: () => import("./views/admin/course/course-detail.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/course/edit/:course_id",
            name: "course-edit",
            component: () => import("./views/admin/course/course-edit.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/client/all",
            name: "client-list",
            component: () => import("./views/admin/client/client-list.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/client/create",
            name: "client-create",
            component: () => import("./views/admin/client/client-create.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/client/:client_id",
            name: "client-detail",
            component: () => import("./views/admin/client/client-detail.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/client/licence",
            name: "client-licence",
            component: () => import("./views/admin/client/client-licence.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/connector/predefined/all",
            name: CONSTANTS.CONNECTOR_ROUTE.PREDEFINED.LIST,
            component: () => import("./views/admin/connector/connector-list.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/connector/predefined/create",
            name: CONSTANTS.CONNECTOR_ROUTE.PREDEFINED.CREATE,
            component: () => import("./views/admin/connector/connector-create.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/connector/custom/all",
            name: CONSTANTS.CONNECTOR_ROUTE.CUSTOM.LIST,
            component: () => import("./views/admin/connector/connector-list.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/connector/custom/create",
            name: CONSTANTS.CONNECTOR_ROUTE.CUSTOM.CREATE,
            component: () => import("./views/admin/connector/connector-create.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/connector/edit/:connector_id",
            name: "connector-edit",
            component: () => import("./views/admin/connector/connector-edit.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/connector/:connector_id",
            name: "connector-detail",
            component: () => import("./views/admin/connector/connector-detail.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/order/all",
            name: "order-list",
            component: () => import("./views/admin/order/order-list.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/order/bundle/create",
            name: "bundle-order-create",
            component: () => import("./views/admin/order/forms/bundle-order-create.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/order/platform/create",
            name: "platform-order-create",
            component: () => import("./views/admin/order/forms/platform-order-create.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/order/courses/create",
            name: "courses-order-create",
            component: () => import("./views/admin/order/forms/courses-order-create.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/order/edit/:order_id",
            name: "order-edit",
            component: () => import("./views/admin/order/order-edit.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/order/:order_id",
            name: "order-detail",
            component: () => import("./views/admin/order/order-detail.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/bundle/create",
            name: "bundle-create",
            component: () => import("./views/admin/bundle/bundle-create.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },

        {
            path: "/bundle/all",
            name: "bundle-list",
            component: () => import("./views/admin/bundle/bundle-list.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/bundle/:bundle_id",
            name: "bundle-detail",
            component: () => import("./views/admin/bundle/bundle-detail.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/bundle/edit/:bundle_id",
            name: "bundle-edit",
            component: () => import("./views/admin/bundle/bundle-edit.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/activity/all",
            name: "activity-list",
            component: () => import("./views/admin/activity/activity-list.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/client/:client_id/analytics/site",
            name: "client-site-analytics",
            component: () => import("./views/analytics/site-analytics.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/client/:client_id/analytics/completions",
            name: "client-completion-analytics",
            component: () => import("./views/analytics/completion-analytics.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/client/:client_id/analytics/:graphType/:range/trend",
            name: "client-trend-analytics",
            component: () => import("./views/analytics/trend-analytics.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/utilities/other",
            name: "other",
            component: () => import("./views/admin/components/other.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/pages/page-not-found",
            name: "page-not-found",
            component: () => import("./views/admin/page-not-found.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/pages/blank",
            name: "blank",
            component: () => import("./views/admin/layout/blank.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/utilities/charts",
            name: "charts",
            component: () => import("./views/admin/components/charts.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        },
        {
            path: "/utilities/tables",
            name: "tables",
            component: () => import("./views/admin/components/tables.vue"),
            meta: {
                requiresAuth: true,
                layout: AdminLayout
            }
        }
    ]
});

router.beforeEach(async (to, from, next) => {
    const requiresAuth = _.some(to.matched, { meta: { requiresAuth: true } });

    if (requiresAuth && !(await checkLogin())) {
        return next('/login');
    }

    next();
});

export default router;
