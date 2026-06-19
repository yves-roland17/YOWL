<script setup lang="ts">
import CommentCard from '../components/CommentCard.vue'
import { onMounted } from 'vue'
import { Bootstrap5Pagination } from 'laravel-vue-pagination';
import { useCommentsStore } from '@/stores/comments'

import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()

const commentStore = useCommentsStore()

onMounted(() => {
  commentStore.fetchComments(commentStore.pageActuelle)
})

const changePage = (page: number) => {
  commentStore.fetchComments(page)
}
</script>

<template>
  <main class="container d-flex flex-column align-items-center justify-content-center mt-3">
    <div class="wrapper">
      <div class="text text-center">
        <h1>Commenter tout contenu visible sur Internet</h1>
        <p>partagez vos avis sur n’importe quel contenu sur internet. Réjoignez la communauté.</p>
      </div>

      <div class="d-flex align-items-center w-100 gap-3">
        <div class="searh-bar flex-grow-1">
          <form class="d-flex gap-2" @submit.prevent="">
            <input type="search" placeholder="Recherchez..." />
            <button type="submit" class="btn-recherche">Recherche</button>
          </form>
        </div>

        <div class="comment ms-auto" v-if="auth.isAuthenticated">
          <router-link to="/comment/CommentForm">
            <button class=" btn btn-primary">Ajouter un commentaire</button>
          </router-link>
        </div>
      </div>

      <section class="commentaire">
        <Transition name="fade">
          <div v-if="commentStore.comments.length === 0" class="text-center">
            Pas de commentaires pour l'instant.
          </div>
          <div v-else>
            <CommentCard v-for="comment in commentStore.comments" :key="comment.id" :comment="comment" />
          </div>
        </Transition>
      </section>

      <Bootstrap5Pagination v-if="commentStore.pagination" :data="commentStore.pagination"
        @pagination-change-page="changePage" />
    </div>
  </main>
</template>

<style scoped>
main {
  color: white;
  font-family: 'Segoe UI', sans-serif;
}

.wrapper {
  width: 100%;
  max-width: 800px;
}

.text h1 {
  font-size: 1.8rem;
  font-weight: bold;
  margin-bottom: 10px;
}

.text p {
  color: #a0a0a0;
  font-size: 0.9rem;
}

input,
input[type='search'] {
  width: 100%;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid #9481dd;
  border-radius: 10px;
  padding: 12px;
  color: white;
  outline: none;
  transition: all 0.3s;
}

input:focus {
  border-color: #9481dd;
  background: rgba(255, 255, 255, 0.08);
}

button {
  border-radius: 20px;
  padding: 8px 25px;
  border: none;
  font-weight: bold;
  cursor: pointer;
  transition:
    transform 0.2s,
    opacity 0.2s;
}

.btn-recherche {
  background: #b2a1f7;
  color: white;
}

button:hover {
  transform: translateY(-2px);
  opacity: 0.9;
}

.searh-bar {
  width: 100%;
  max-width: 600px;
}

.searh-bar form {
  padding: 10px;
  border-radius: 15px;
}

.comment button {
  font-size: 1rem;
  border: 1px solid #9481dd;
  border-radius: 10px;
  padding: 4px;
  transition: all 0.3s ease;
  background-color: transparent;
  color: white;
}

.comment button:hover {
  background-color: #9481dd;
  transform: scale(1.1);
  color: #0f172a;
}

.commentaire {
  width: 100%;
  max-width: 800px;
}
/**
Transition pour affichage des commentaires.
 */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.5s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
