
<script setup lang="ts">
import { ref } from 'vue'
import { useRouter,useRoute } from 'vue-router'
import { useCommentsStore } from '../stores/comments'
import { onMounted } from 'vue';

const commentStore = useCommentsStore()

const router = useRouter()
const route = useRoute();

const idComment = Number(route.params.id)

const errors = ref('')
const dataComment = ref({
  title: '',
  content: '',
  link: '',
})

onMounted(async() => {

  try {
    const Onecomment = await commentStore.getComment(idComment)

     if (commentStore.erreur) {
        errors.value = commentStore.erreur
      }else{
        dataComment.value = {
          title: Onecomment.title ,
          content: Onecomment.content,
          link: Onecomment.url.link,
        }
      }

  } catch (error) {
    console.log("pas trouvé: ",error)
  }

})


const SubmitComment = async () => {
  errors.value = ''

  if (
    !dataComment.value.title.trim() ||
    !dataComment.value.content.trim()
  ) {
    errors.value = 'tous les champs sont obligatoires'
  } else {
    const datacomment = dataComment.value

    try {
      await commentStore.putComment(datacomment,idComment)
      if (idComment) {
        router.push('/comment/CommentPage')
      }else{
        console.log("pas trouvé")
      }

    } catch (error) {
      console.log('erreur ', error)
    }
  }
}
</script>

<template>
      <h1 class="text-center ">Modifier Votre Commentaire</h1>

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
    <router-link to="/comment/CommentPage"><button class="back-link">← Retour</button></router-link>
  </div>
</template>

<style scoped>
h1{
  color: #fff;
}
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
