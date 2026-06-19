<script setup lang="ts">
const props = defineProps({
  phtoProfil: String,
  NomUtilisateur: String,
  DateInscription: String,
  NombreCommentaire: String,
})
</script>

<template>
  <div class="cards">
    <div class="card">
      <div class="avatar">
        <img :src="phtoProfil" alt="Profil" width="42px" height="42px" style="border-radius: 50%" />
      </div>
      <div class="info">
        <div class="name">{{ NomUtilisateur }}</div>
        <div class="meta">Inscrit {{ DateInscription }} . {{ NombreCommentaire }} commentaire</div>
      </div>
    </div>
  </div>
</template>

<style scoped>
h3 {
  color: #c8ccd8;
  font-size: 14px;
  font-weight: 500;
  margin-bottom: 16px;
}

.cards {
  display: flex;
  gap: 16px;
}

.card {
  background: #222639;
  border-radius: 10px;
  padding: 14px 18px;
  display: flex;
  align-items: center;
  justify-content: start;
  gap: 12px;
  min-width: 250px;
}

.avatar {
  width: 42px;
  height: 42px;
  border-radius: 50%;
  flex-shrink: 0;
  overflow: hidden;
}

.avatar svg {
  display: block;
}

.info .name {
  color: #d0d3de;
  font-size: 14px;
  font-weight: 600;
  margin-bottom: 4px;
}

.info .meta {
  color: #6b7090;
  font-size: 12px;
}
</style>
