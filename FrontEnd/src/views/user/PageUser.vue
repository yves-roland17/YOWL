<script setup lang="ts">
import Header_Admin from '../../components/Admin/Header_Admin.vue'
import SideBarreAdminUser from '../../components/Admin/SideBarreAdminUser.vue'
import TableauElement from '../../components/Admin/TableauElement.vue'
import UtilisateursConnecte from '../../components/Admin/elements/UtilisateursConnecte.vue'
import Conversation from '/src/assets/conversation.png'
import TableauDeBordUser from '@/components/Admin/TableauDeBord.vue'
import { affUser, rece, supp } from '@/stores/counterAdmin'
import { onMounted, computed } from 'vue'


const ders = computed(() => rece.value.slice(-5))

onMounted(async function () {
  try {
    await affUser()   
  } catch (e) {
    console.error('Erreur chargement utilisateurs :', e)
  }
})
</script>

<template>
  <Header_Admin/>
  <div class="mere">
    <SideBarreAdminUser/>
    <div class="rec">
      <TableauDeBordUser/>

      <h5 style="color: white;">Utilisateurs</h5>
      <TableauElement
        Utilisateurs="Utilisateurs"
        ContenuEmail="email"
        RaisonAge="âges"
        actions="Actions"
      />

      <h5 style="color: white;">Derniers Utilisateurs inscrits</h5>
      <div style="display: flex; gap: 20px; flex-wrap: wrap;">
        <div v-for="recs in ders" :key="recs.id">
          <UtilisateursConnecte
            :phtoProfil="Conversation"
            :NomUtilisateur="recs.name"
            DateInscription="Aujourd'hui"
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