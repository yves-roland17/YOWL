import { acceptHMRUpdate, defineStore } from 'pinia'
import { computed, ref } from 'vue'
import api from '../services/callerservice'

export const useAuthStore = defineStore('auth', () => {
  interface User {
    id: number
    name: string
    email: string
    age: number
    avatar: string | null
    role: 'user' | 'admin'

  }

  const user = ref<User | null>(null)
  const token = ref<string | null>(localStorage.getItem('access_token'))

  const isAuthenticated = computed(()=> token.value !== null )

  const isAdmin = computed(()=> {
    if (user.value && user.value.role === 'admin') {
     return true
    }else{
      return false
    }
  })



  async function authenticate(data: object) {
    try {
      const response = await api.post('/login', data)

      user.value = response.data.user
      token.value = response.data.access_token
      if (token.value) {
        localStorage.setItem('access_token', token.value)
      }


      return response.data
    } catch (error) {
      console.error('erreur login', error)
      token.value = null
      localStorage.removeItem('access_token')
    }
  }


    async function fetchMe() {
      try {
        const response = await api.get('/user')
        user.value = response.data
      } catch (error) {
        console.error('erreur fetchUser', error)
        logout()
      }
    }

   async function register(data: object) {
    try {
      const response = await api.post('/register', data)
      user.value = response.data.user
      token.value = response.data.access_token
      localStorage.setItem('access_token', response.data.access_token)
      console.log(response.data)

      return response.data
    } catch (error) {
      console.error('erreur addUser', error)
    }
  }


  async function logout() {
    try {
      await api.post('/logout')
      user.value = null
      token.value = null
      localStorage.removeItem('access_token')


    } catch (error) {
      console.error('erreur de déconnexion', error)
    }

  }

  return { user, token, authenticate, logout,register,fetchMe,isAdmin,isAuthenticated }
})

if (import.meta.hot) {
  import.meta.hot.accept(acceptHMRUpdate(useAuthStore, import.meta.hot))
}
