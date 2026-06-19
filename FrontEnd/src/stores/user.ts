import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../services/callerservice'

interface User {
  id: number
  name: string
  email: string
  password: string
  age: number
}

export const useUserStore = defineStore('user', () => {
  const users = ref<User[]>([])
  const user = ref<User | null>(null)

  async function fetchAllUsers() {
    try {
      const response = await api.get('/user')
      users.value = response.data
    } catch (error) {
      console.error('erreur fetchUsers', error)
    }
  }

  async function fetchUser(id: number) {
    try {
      const response = await api.get(`/user/${id}`)
      user.value = response.data
    } catch (error) {
      console.error('erreur fetchUser', error)
    }
  }



  async function updateUser(id: number, data: object) {
    try {
      const response = await api.put(`/profile/${id}`, data)

      users.value = response.data
    } catch (error) {
      console.error('erreur updateUser', error)
    }
  }

  async function deleteUser(id: number) {
    try {
      await api.delete(`/user/${id}`)
    } catch (error) {
      console.error('erreur deleteUser', error)
    }
  }

  return { users, user, fetchAllUsers, fetchUser, updateUser, deleteUser }
})
