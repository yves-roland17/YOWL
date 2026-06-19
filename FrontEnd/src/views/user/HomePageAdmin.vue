<script setup lang="ts">
import Header_Admin from '../../components/Admin/Header_Admin.vue'
import SideBarreAdmin from '../../components/Admin/SideBarreAdmin.vue'
import TableauDeBord from '../../components/Admin/TableauDeBord.vue'
import TableauElement from '../../components/Admin/TableauElement.vue'
import UtilisateursConnecte from '../../components/Admin/elements/UtilisateursConnecte.vue'
import Conversation from '/src/assets/conversation.png'
import { affUser, rece , comment, affComment} from '@/stores/counterAdmin'
import { onMounted, computed } from 'vue'
import TableauElementComment from '@/components/Admin/TableauElementComment.vue'


const ders = computed(() => rece.value.slice(-5))

onMounted(async function () {
  try {
    await affComment()   
    await affUser()
  } catch (e) {
    console.error('Erreur chargement utilisateurs :', e)
  }
})
</script>

<template>
  <Header_Admin/>
  <div class="mere">
    <SideBarreAdmin/>
    <div class="rec">
      <TableauDeBord/>

      <h5 style="color: white;">Commentaires</h5>
      <TableauElementComment
        Utilisateurs="Commentaires"
        ContenuEmail="liens indexés"
        RaisonAge="Raison"
        actions="liens indexés"
        UtlisateursBAse="John Doe"
        ContenuEmailBase="Lorem ipsum dolor sit amet, consectetur adipiscing elit."
        RaisonAgeBase="Inapproprié"
      />

      <h5 style="color: white;">Derniers Utilisateurs inscrits</h5>
      <div style="display: flex; gap: 20px; flex-wrap: wrap;">
        <div v-for="user in ders" :key="user.id">
          <UtilisateursConnecte
            :phtoProfil="Conversation"
            :NomUtilisateur="user.name"
            :DateInscription="user.created_at"
            NombreCommentaire="0"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.mere {
  display: flex;
  gap: 60px;
}
.rec {
  width: 85%;
  align-items: center;
  display: flex;
  flex-direction: column;
  gap: 50px;
}
</style>