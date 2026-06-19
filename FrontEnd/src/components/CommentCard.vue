<script setup lang="ts">
import { ref } from 'vue';
import { useAuthStore } from '../stores/auth'
import { useCommentsStore, type Comment } from "../stores/comments";

const commentStore = useCommentsStore()

const auth = useAuthStore()

const props = defineProps<{
  comment: Comment
}>()

const answer = ref<boolean>(false);
const showReplies = ref<boolean>(false);
const userResponse = ref<string>("");

const toggleReplies = () => {
  showReplies.value = !showReplies.value
}
const toggleBtn = () => {
  answer.value = !answer.value
}


const submitUserResponse = async () => {
  const send = {
    content: userResponse.value || "",
    parent_id: props.comment.id,
    user_id: auth.user?.id || 0,
  }
  await commentStore.addComment(send)
  userResponse.value = ""
  answer.value = false
}

</script>

<template>
  <div v-if="comment && comment.user" class="card mb-3 p-3">
    <div class="d-flex align-items-center mb-2">
      <img src="https://picsum.photos/id/237/200/300" alt="avatar" class="avatar" />
      <div class="ms-2">
        <strong>
          {{ comment.user.name }}
        </strong>
        <p>
          Le {{ new Date(comment.created_at).toLocaleDateString('fr-FR') }}
          à {{ comment.created_at.split('T')[1]?.split('.')[0] }}
        </p>
      </div>
    </div>

    <h2 class="title text-center">{{ comment.title }}</h2>

    <p class="link">
      <a :href="comment.url.link" target="_blank">
        {{ comment.url.link }}
      </a>
    </p>

    <p class="content">{{ comment.content }}</p>

    <div class="d-flex justify-content-between">
      <div>
        <span class="me-2">
          <button class="btn btn-dark" @click="toggleReplies">
            <i class="bi bi-chat"></i>
            {{ comment.comments_count }}
          </button>
        </span>
        <span @click="commentStore.toggleLike(comment.id)">
          <button class="btn btn-dark">
            <i class="bi bi-hand-thumbs-up"></i>
            {{ comment.likes_count }}
          </button>

        </span>
      </div>
      <div>
        <button type="button" class="btn btn-dark me-3" @click="toggleBtn" v-if="auth.isAuthenticated"
          :disabled="showReplies">
          Répondre
        </button>

        <button type="button" class="btn btn-dark" @click="toggleReplies" :disabled="answer">
          {{ comment.comments_count > 1 ? 'Réponses' : 'Réponse' }}
        </button>
      </div>
    </div>
    <Transition>
      <form @submit.prevent="submitUserResponse" v-if="answer">
        <div class="mb-3">
          <label for="answer" class="form-label">Votre réponse:</label>
          <textarea class="form-control" id="answer" rows="3" v-model="userResponse"></textarea>
          <button type="submit" class="btn btn-success mt-3" :disabled="!userResponse?.trim()">
            Envoyez
          </button>
          <button type="button" class="btn btn-danger mt-3 ms-3" @click="toggleBtn">
            Annuler
          </button>
        </div>

      </form>
    </Transition>

    <Transition>
      <div v-if="showReplies">
        <div v-if="props.comment.comments.length > 0">
          <div v-for="reply in props.comment.comments" :key="reply.id" class="card mb-3 p-3 mt-4">
            <div class="d-flex align-items-center mb-2">
              <img src="https://picsum.photos/200" alt="avatar" class="avatar" />
              <div class="ms-2">
                <strong class="name">
                  {{ reply.user.name }}
                </strong>
                <span class="name text-break">
                  Le {{ new Date(reply.created_at).toLocaleDateString('fr-FR') }}
                </span>
                <p class="name">
                  {{ reply.created_at.split('T')[1]?.split('.')[0] }}
                </p>
              </div>
            </div>
            <div>
              {{ reply.content }}
            </div>
          </div>
        </div>

        <div v-else class="mt-4">
          Pas encore de réponse.
        </div>
      </div>

    </Transition>
  </div>
</template>

<style scoped>
.card {
  text-align: left;
  color: white;
  background: rgba(255, 255, 255, 0.05);
  border-color: #9481DD;
}

.avatar {
  width: 50px;
  height: 50px;
  border-radius: 50%;
}

.title {
  color: #9481DD;
  margin-bottom: 8px;
}

.content {
  font-size: small;
}

/* Transtion de reponse */
.v-enter-active,
.v-leave-active {
  transition: opacity 0.5s ease;
}

.v-enter-from,
.v-leave-to {
  opacity: 0;
}

.name {
  font-size: small;
}
</style>
