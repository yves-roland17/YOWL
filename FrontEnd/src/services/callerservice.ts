import axios from 'axios'

export const api = axios.create({
  baseURL: 'http://yow-project.alwaysdata.net/api',
})

api.interceptors.request.use((request) => {
  const token = localStorage.getItem('access_token')
  if (token) {
    request.headers.Authorization = `Bearer ${token}`
  }
  return request
})

export default api
