import { ref,computed } from 'vue'
import api from '../services/callerservice'
import { useAuthStore } from './auth'

interface PaginatedResponse<T> {
  users: T[]
  data:T[]
  total: number
  current_page: number
  last_page: number
  per_page: number
}

interface comments{
  id:number
  title:string
  content:string
  url:{
    id:number
    link:string
  }
}

interface UserItem {
  id: number
  name: string
  email: string
  age: string
  email_verified_at:string
  role: string,
  created_at: string,
  updated_at: string,
  avatar: null
}

export const totalComments = ref<number>(0)
export const totalUrls     = ref<number>(0)
export const rece          = ref<UserItem[]>([])
export const comment=ref<comments[]>([])



export const contComment = async function (): Promise<number> {
  const response = await api.get('/comments')
  const role: PaginatedResponse<never> = response.data
  totalComments.value = role.total
  return totalComments.value
}

export const affComment = async function (): Promise<typeof comment> {
  const response = await api.get('/comments')
  const role: PaginatedResponse<comments> = response.data
  comment.value= role.data
  return comment
}

export const contUrls = async function (): Promise<number> {
  const response = await api.get('/urls')
  const role: PaginatedResponse<never> = response.data
  totalUrls.value = role.total
  return totalUrls.value
}

export const contUser = async function (): Promise<number> {
  const response = await api.get('/admin/users')
  const role:PaginatedResponse<UserItem> = response.data
   const rest= computed(()=>role.users.length)
   return rest.value
}



export const affUser = async function (): Promise<typeof rece> {
  const response = await api.get('/admin/users')
  const role: PaginatedResponse<UserItem> = response.data
  rece.value = role.users
  return rece
}

export const supp = async function (id: number): Promise<void> {
  await api.delete(`/admin/users/${id}`)
  rece.value = rece.value.filter(rec => rec.id !== id)
  await contUser()
  await affUser()
}

export const rol= async function name(id: number , role:string) {
  
  let rec= await affUser()
  rec.value.forEach(async rec=>{
    if(role="user"){
       await api.patch(`/admin/users/${id}/role`)
       rec.role="admin"
    }else{
      await api.patch(`/admin/users/${id}/role`)
       rec.role="user"
    }
  })
}
