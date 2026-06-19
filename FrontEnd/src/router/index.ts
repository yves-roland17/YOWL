import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import PageNoFund from '@/components/PageNoFund.vue';

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: () => import('../views/HomePage.vue'),
    },
    {
      path: '/connexion',
      name: 'connexion',
      component: () => import('../views/ConnexionView.vue'),
    },
    {
      path: '/Inscription',
      name: 'Inscription',
      component: () => import('../views/InscriptionView.vue'),
    },

    {
      path:'/comment',
      name:'comment',
      meta: {requireComment: true},
      children: [
        {
          path: 'CommentForm',
          name: 'CommentForm',
          component: () => import('../views/CommentForm.vue'),
        },

        {
          path: 'EditComment/:id',
          name: 'EditComment',
          component: () => import('../views/EditComment.vue'),
        },

        {
          path: 'CommentPage',
          name: 'CommentPage',
          component: () => import('../views/CommentPage.vue'),
        },
        {
          path: '/:catchAll(.*)',
          redirect: '404'
        },
        {
          path: '/404',
          name: 'NoFund',
          component: PageNoFund,
        },
      ]

    },

    {
      path:'/admin',
      name:'admin',
      meta: {requireAdmin : true},
      children: [
        {
        path: 'AdminPage',
        name: 'AdminPage',
        component: () => import('../views/user/HomePageAdmin.vue'),
       },

        {
          path: 'AllUser',
          name: 'AllUser',
          component: () => import('../views/user/PageUser.vue'),
        },
      ]
    }


  ],
})

router.beforeEach((to)=>{

  const auth = useAuthStore();

  if(to.meta.requireAdmin && !auth.isAdmin ){


    return{ path: '/'}
  }else if (to.meta.requireComment && !auth.isAuthenticated) {
   return{path :'/connexion'}
  }

})

export default router
