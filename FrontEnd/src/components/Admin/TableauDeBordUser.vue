<script setup lang="ts">
import BlocsCounts from './elements/BlocsCounts.vue'
import conversation from '/src/assets/conversation.png'
import update from '/src/assets/uptade.png'
import User from '/src/assets/Utilisat.png'
import lien from '/src/assets/Nlien.png'
import signalement from '/src/assets/Signalement.png'
import { contComment, contUrls, contUser, totalComments } from '@/stores/counterAdmin';
import { onMounted, ref } from 'vue';

const comment = ref(0)
const urls = ref(0)
const users = ref(0)

onMounted(async function () {
  comment.value = await contComment()
  urls.value = await contUrls()
  users.value = await contUser()
})
</script>

<template>
  <div style="display: flex; flex-wrap: wrap; width: 100%; justify-content: center; gap: 30px;">
     <BlocsCounts titre="Commentaire" :image="conversation" :chiffre="comment" total="12% cette semaine" :images="update"/>
     <BlocsCounts titre="Utilisateurs" :image="User" :chiffre="totalComments" total="12% cette semaine" :images="update"/>
     <BlocsCounts titre="URLs indexées" :image="lien" :chiffre="urls" total="12% cette semaine" :images="update"/>
  </div>
</template>
