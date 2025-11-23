import { createRouter, createWebHistory } from 'vue-router';
import TeamMember from '../views/TeamMember.vue';
import Login from '../views/Login.vue';
import SystemAdmin from '../views/SystemAdmin.vue';
import TeamAdmin from '../views/TeamAdmin.vue';
import authService from '@/services/auth';

const routes = [
    {
        path: '/',
        name: 'Login',
        component: Login,
        meta: { guest: true }
    },
    {
        path: '/team-member',
        name: 'TeamMember',
        component: TeamMember,
        meta: { requiresAuth: true }
    },
    {
        path: '/system-admin',
        name: 'SystemAdmin',
        component: SystemAdmin,
        meta: { requiresAuth: true }
    },
    {
        path: '/team-admin',
        name: 'TeamAdmin',
        component: TeamAdmin,
        meta: { requiresAuth: true }
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

router.beforeEach((to, from, next) => {
    const isAuthenticated = authService.isAuthenticated();

    if (to.meta.requiresAuth && !isAuthenticated) {
        next({ name: 'Login' });
    } else if (to.meta.guest && isAuthenticated) {
        next({ name: 'Home' });
    } else {
        next();
    }
});

export default router;
