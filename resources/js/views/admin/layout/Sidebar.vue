<template>
    <ul
      class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion"
      id="accordionSidebar"
    >
      <!-- Sidebar - Brand -->
      <router-link
        class="sidebar-brand d-flex align-items-center justify-content-center"
        to="/"
      >
        <div class="sidebar-brand-icon rotate-n-15">
          <i class="fas fa-id-badge"></i>
        </div>
        <div class="sidebar-brand-text mx-3">LMS Licencing</div>
      </router-link>

      <!-- Divider -->
      <hr class="sidebar-divider my-0" />

      <!-- Nav Item - Dashboard -->
<!--      <li class="nav-item active">-->
<!--        <router-link class="nav-link" :to="{name: 'admin'}">-->
<!--          <i class="fas fa-fw fa-tachometer-alt"></i>-->
<!--          <span>Dashboard</span></router-link-->
<!--        >-->
<!--      </li>-->

      <!-- Divider -->
      <hr class="sidebar-divider" />

      <!-- Heading -->
      <div class="sidebar-heading">Learning</div>

        <!-- Nav Item - Pages Collapse Menu -->
        <li class="nav-item">
            <a
                class="nav-link collapsed"
                href="#"
                data-toggle="collapse"
                data-target="#collapseClients"
                aria-expanded="true"
                aria-controls="collapseClients"
            >
                <i class="fas fa-fw fa-user"></i>
                <span>Clients</span>
            </a>
            <div
                id="collapseClients"
                class="collapse"
                aria-labelledby="headingTwo"
                data-parent="#accordionSidebar"
            >
                <div class="bg-white py-2 collapse-inner rounded">
                    <!--            <h6 class="collapse-header">Client Actions:</h6>-->
                    <router-link class="collapse-item" :to="{name: 'client-list'}">View All</router-link>
                    <router-link class="collapse-item" :to="{name: 'client-create'}">Register</router-link>
                </div>
            </div>
        </li>

      <!-- Nav Item - Pages Collapse Menu -->
      <li class="nav-item">
        <a
          class="nav-link collapsed"
          href="#"
          data-toggle="collapse"
          data-target="#collapseCourses"
          aria-expanded="true"
          aria-controls="collapseCourses"
        >
          <i class="fas fa-fw fa-book"></i>
          <span>Courses</span>
        </a>
        <div
          id="collapseCourses"
          class="collapse"
          aria-labelledby="headingTwo"
          data-parent="#accordionSidebar"
        >
          <div class="bg-white py-2 collapse-inner rounded">
<!--            <h6 class="collapse-header">Course Actions:</h6>-->
            <router-link class="collapse-item" :to="{name: 'course-list'}">View All</router-link>
              <router-link class="collapse-item" :to="{name: 'course-create'}">Create</router-link>
          </div>
        </div>
      </li>

      <!-- Nav Item - Pages Collapse Menu -->
      <li class="nav-item">
        <a
          class="nav-link collapsed"
          href="#"
          data-toggle="collapse"
          data-target="#collapseBundles"
          aria-expanded="true"
          aria-controls="collapseBundles"
        >
          <i class="fas fa-fw fa-box"></i>
          <span>Pre-defined Bundles</span>
        </a>
        <div
          id="collapseBundles"
          class="collapse"
          aria-labelledby="headingTwo"
          data-parent="#accordionSidebar"
        >
          <div class="bg-white py-2 collapse-inner rounded">
<!--            <h6 class="collapse-header">Course Actions:</h6>-->
            <router-link class="collapse-item" :to="{name: 'bundle-list'}">View All</router-link>
              <router-link class="collapse-item" :to="{name: 'bundle-create'}">Create</router-link>
          </div>
        </div>
      </li>

      <!-- Nav Item - Pages Collapse Menu -->
      <li class="nav-item">
        <a
          class="nav-link collapsed"
          href="#"
          data-toggle="collapse"
          data-target="#collapsePreCons"
          aria-expanded="true"
          aria-controls="collapsePreCons"
        >
          <i class="fas fa-fw fa-th-large"></i>
          <span>Pre-defined Connectors</span>
        </a>
        <div
          id="collapsePreCons"
          class="collapse"
          aria-labelledby="headingTwo"
          data-parent="#accordionSidebar"
        >
          <div class="bg-white py-2 collapse-inner rounded">
<!--            <h6 class="collapse-header">Client Actions:</h6>-->
              <router-link class="collapse-item" :to="{name: CONSTANTS.CONNECTOR_ROUTE.PREDEFINED.LIST}">View All</router-link>
              <router-link class="collapse-item" :to="{name: CONSTANTS.CONNECTOR_ROUTE.PREDEFINED.CREATE}">Create</router-link>
          </div>
        </div>
      </li>

      <!-- Nav Item - Pages Collapse Menu -->
      <li class="nav-item">
        <a
          class="nav-link collapsed"
          href="#"
          data-toggle="collapse"
          data-target="#collapseCtmCons"
          aria-expanded="true"
          aria-controls="collapseCtmCons"
        >
          <i class="fas fa-fw fa-shapes"></i>
          <span>Custom Connectors</span>
        </a>
        <div
          id="collapseCtmCons"
          class="collapse"
          aria-labelledby="headingTwo"
          data-parent="#accordionSidebar"
        >
          <div class="bg-white py-2 collapse-inner rounded">
<!--            <h6 class="collapse-header">Client Actions:</h6>-->
              <router-link class="collapse-item" :to="{name: CONSTANTS.CONNECTOR_ROUTE.CUSTOM.LIST}">View All</router-link>
              <router-link class="collapse-item" :to="{name: CONSTANTS.CONNECTOR_ROUTE.CUSTOM.CREATE}">Create</router-link>
          </div>
        </div>
      </li>

      <!-- Nav Item - Utilities Collapse Menu -->
      <li class="nav-item">
        <a
          class="nav-link collapsed"
          href="#"
          data-toggle="collapse"
          data-target="#collapseUtilities"
          aria-expanded="true"
          aria-controls="collapseUtilities"
        >
          <i class="fas fa-fw fa-shopping-basket"></i>
          <span>Order Items</span>
        </a>
        <div
          id="collapseUtilities"
          class="collapse"
          aria-labelledby="headingUtilities"
          data-parent="#accordionSidebar"
        >
          <div class="bg-white py-2 collapse-inner rounded">
            <router-link class="collapse-item" :to="{name: 'order-list'}">View All</router-link>
            <h6 class="collapse-header">Create By Type:</h6>
            <router-link class="collapse-item" :to="{name: 'bundle-order-create'}">Bundle Order</router-link>
            <router-link class="collapse-item" :to="{name: 'courses-order-create'}">Courses Order</router-link>
            <router-link class="collapse-item" :to="{name: 'platform-order-create'}">Platform Order</router-link>
          </div>
        </div>
      </li>

        <!--         Divider -->
        <hr class="sidebar-divider d-none d-md-block m-2" />

        <!-- Nav Item - Charts -->
        <li class="nav-item">
            <router-link class="nav-link" :to="{name: 'activity-list'}">
                <i class="fas fa-fw fa-chart-area"></i>
                <span>User Activity</span>
            </router-link>
        </li>

        <!--         Divider -->
        <hr class="sidebar-divider d-none d-md-block m-2" />

      <!-- Divider -->
<!--      <hr class="sidebar-divider" />-->

      <!-- Heading -->

<!--        <div class="sidebar-heading">Other</div>-->

<!--      &lt;!&ndash; Nav Item - Pages Collapse Menu &ndash;&gt;-->
<!--      <li class="nav-item">-->
<!--        <a-->
<!--          class="nav-link collapsed"-->
<!--          href="#"-->
<!--          data-toggle="collapse"-->
<!--          data-target="#collapsePages"-->
<!--          aria-expanded="true"-->
<!--          aria-controls="collapsePages"-->
<!--        >-->
<!--          <i class="fas fa-fw fa-folder"></i>-->
<!--          <span>Pages</span>-->
<!--        </a>-->
<!--        <div-->
<!--          id="collapsePages"-->
<!--          class="collapse"-->
<!--          aria-labelledby="headingPages"-->
<!--          data-parent="#accordionSidebar"-->
<!--        >-->
<!--          <div class="bg-white py-2 collapse-inner rounded">-->
<!--            <h6 class="collapse-header">Other Pages:</h6>-->
<!--            <router-link class="collapse-item" :to="{name: 'page-not-found'}">404 Page</router-link>-->
<!--            <router-link class="collapse-item" :to="{name: 'charts'}">Charts</router-link>-->
<!--            <router-link class="collapse-item" :to="{name: 'tables'}">Tables</router-link>-->
<!--            <router-link class="collapse-item" :to="{name: 'other'}">Other</router-link>-->
<!--          </div>-->
<!--        </div>-->
<!--      </li>-->

      <!-- Nav Item - Charts -->
<!--      <li class="nav-item">-->
<!--        <router-link class="nav-link" :to="{name: 'client-list'}">-->
<!--          <i class="fas fa-fw fa-chart-area"></i>-->
<!--          <span>Clients</span></router-link-->
<!--        >-->
<!--      </li>-->

      <!-- Divider -->
<!--      <hr class="sidebar-divider d-none d-md-block" />-->

      <!-- Sidebar Toggler (Sidebar) -->
      <div class="text-center d-none d-md-inline mt-4">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>
    </ul>
    <!-- End of Sidebar -->
</template>

<script>
import {CONSTANTS} from "../../../constants";

export default {
    name: 'Sidebar',
    computed: {
        CONSTANTS() {
            return CONSTANTS
        }
    }
}
</script>
