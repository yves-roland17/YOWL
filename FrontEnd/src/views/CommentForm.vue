<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useCommentsStore } from '../stores/comments'

const commentStore = useCommentsStore()

const router = useRouter()
const errors = ref('')
const dataComment = ref({
  title: '',
  content: '',
  link: '',
})

const SubmitComment = async () => {
  errors.value = ''

  if (
    !dataComment.value.title.trim() ||
    !dataComment.value.content.trim() ||
    !dataComment.value.link.trim()
  ) {
    errors.value = 'tous les champs sont obligatoires';
    return
  }

  const datacomment = dataComment.value

    try {
      await commentStore.addComment(datacomment)
      if (commentStore.erreur) {
        errors.value = commentStore.erreur

      }else{
        router.push('/')
      }



    } catch (error) {
      console.log('erreur ', error)
      errors.value = "impossible de publier le commentaire"
    }

}
</script>

<template>
  <div class="container d-flex align-items-center justify-content-center mt-5">
    <div class="cardre">
      <div>
        <p v-if="errors" class="erreur">{{ errors }}</p>
      </div>
      <form action="" @submit.prevent="SubmitComment">
        <div class="mb-3">
          <input v-model="dataComment.title" type="text" placeholder="Titre" />
        </div>
        <div class="mb-3">
          <input v-model="dataComment.link" type="text" placeholder="Collez une URL" />
        </div>

        <div class="mb-3">
          <textarea
            v-model="dataComment.content"
            name=""
            placeholder="Votre commentaire..."
          ></textarea>
        </div>

        <div class="text-end">
          <button type="submit" class="btn-publier">Publier</button>
        </div>
      </form>
    </div>
  </div>
  <div class="text-center">
    <router-link to="/"><button class="back-link">← Retour à l'accueil</button></router-link>
  </div>
</template>

<style scoped>
.cardre {
  background: #0f172a;

  border: 1px solid #b2a1f7;
  border-radius: 15px;
  padding: 25px;
  width: 100%;
  max-width: 600px;
  transition: box-shadow 0.3s ease;
}

.cardre:focus-within {
  box-shadow: 0 0 15px rgba(157, 133, 255, 0.2);
  border-color: #9481dd;
}
.erreur {
  font-size: 0.85rem;
  color: rgb(235, 107, 107);
}

input,
textarea {
  width: 100%;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid #9481dd;
  border-radius: 10px;
  padding: 12px;
  color: white;
  outline: none;
  transition: all 0.3s;
}

input:focus,
textarea:focus {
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

.btn-publier {
  background: #9481dd;
  color: #fff;
}
button:hover {
  transform: translateY(-2px);
  opacity: 0.9;
}

.back-link {
  margin-top: 30px !important;
  color: white !important;
  border: none;
  background-color: transparent;
  color: #8a8f9d;
  font-size: 0.9rem;
  margin-top: 15px;
}
</style>
