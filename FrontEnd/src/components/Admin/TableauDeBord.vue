<script setup lang="ts">
import BlocsCounts from './elements/BlocsCounts.vue'
import conversation from '/src/assets/conversation.png'
import update from '/src/assets/uptade.png'
import User from '/src/assets/Utilisat.png'
import lien from '/src/assets/Nlien.png'
import signalement from '/src/assets/Signalement.png'
import { contUser, contComment, contUrls } from '@/stores/counterAdmin'
import { onMounted, ref } from 'vue'

const Users    = ref<number>(0)
const Comments = ref<number>(0)
const Urls     = ref<number>(0)

onMounted(async function () {        
  try {
    Comments.value = await contComment()   
    Users.value    = await contUser()      
    Urls.value     = await contUrls()      
  } catch (e) {
    console.error('Erreur chargement dashboard :', e)
  }
})
</script>

<template>
  <div style="display: flex; flex-wrap: wrap; width: 100%; justify-content: center; gap: 30px;">
    <BlocsCounts titre="Commentaire"   :image="conversation" :chiffre="Comments" total="12% cette semaine" :images="update"/>
    <BlocsCounts titre="Utilisateurs"  :image="User"         :chiffre="Users"    total="12% cette semaine" :images="update"/>
    <BlocsCounts titre="URLs indexées" :image="lien"         :chiffre="Urls"     total="12% cette semaine" :images="update"/>
    <BlocsCounts titre="Signalement"   :image="signalement"  :chiffre="Urls"     total="12% cette semaine" :images="update"/>
  </div>
</template>
