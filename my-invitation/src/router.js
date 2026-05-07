import { createRouter, createWebHistory } from 'vue-router'
import Setup from './views/Setup.vue'       // Path diubah tambah /views
import Invitation from './views/Invitation.vue' // Path diubah tambah /views

const routes = [
  { path: '/', component: Invitation },
  { path: '/setup', component: Setup }
]

export const router = createRouter({
  history: createWebHistory(),
  routes
})