import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../services/callerservice'

export interface Comment {
  id: number
  title: string
  content: string
  user_id: number
  url_id: number
  parent_id: number | null
  created_at: string
  updated_at: string
  comments_count: number
  likes_count: number
  total: number

  url: {
    id: number
    link: string
  }

  user: {
    id: number
    name: string
    avatar: string | null
  }

  comments: Comment[]
}
interface paginationForPage {
  current_page: number,
  data: [],
  first_page_url: string,
  from: number,
  last_page: number,
  last_page_url: string,
  next_page_url: string,
  path: string,
  per_page: number,
  prev_page_url: string | null,
  to: number,
  total: number
}

export const useCommentsStore = defineStore('comment', () => {

  const comments = ref<Comment[]>([])
  const pageActuelle = ref<number>()
  const erreur = ref<string>("")
  const pagination = ref<paginationForPage | null>(null);

  async function fetchComments(page = 1) {
    try {
      const response = await api.get(`/comments?page=${page}`)
      pageActuelle.value = page
      if (response.data.error) {
        erreur.value =response.data.error;

      }
      comments.value = response.data.data;
      pagination.value = response.data
    } catch (error) {
      erreur.value = `${error}`
    }
  }

  async function getComment(id: number) {

    try {
      const response = await api.get(`/comments/${id}`)
      if (response.data.error) {
        erreur.value ="requete rejeté";

      }
      comments.value = response.data;
      return response.data
    } catch (error) {
      erreur.value = `${error}`
    }
  }

  async function userComment(page = 1) {
    try {
      const response = await api.get(`/comments/user?page=${page}`)
      comments.value = response.data.data
      pagination.value = response.data

    } catch (error) {
      console.log('erreur de chargement', error)
    }
  }

  async function addComment(data: { title?: string, content: string, link?: string, parent_id?: number | null }) {
    erreur.value = ""
    try {
      const response = await api.post('/comments', data)
      if (response.data && response.data.success === false) {
        erreur.value = response.data.message
        return response.data
      }
     await fetchComments(pageActuelle.value)
    } catch (error) {
      console.error(error)
    }
  }

  async function putComment(data: object, id: number) {
    try {
      const response = await api.patch(`/comments/${id}`, data)

      comments.value = response.data
      await fetchComments(pageActuelle.value)
    } catch (error) {
      console.error(error)
    }
  }

  async function deleteComment(id: number) {
    try {
       await api.delete(`/comments/${id}`)

      await fetchComments(pageActuelle.value)
    } catch (error) {
      console.error(error)
    }
  }

  async function toggleLike(comment_id: number) {
    try {
      await api.post('/likes/toggle', { comment_id })
      await fetchComments(pageActuelle.value)
    } catch (error) {
      console.error("Erreur", error)
    }
  }

  return { comments,getComment, fetchComments, userComment, addComment, putComment, deleteComment, erreur, pagination, toggleLike, pageActuelle }
})
