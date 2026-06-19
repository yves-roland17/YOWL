<script setup lang="ts">
import { affUser, rece, supp , rol} from '@/stores/counterAdmin'
import { onMounted, ref } from 'vue'

onMounted(async function () {
  affUser()
})

const props = defineProps({
  Utilisateurs: String,
  ContenuEmail: String,
  RaisonAge: String,
  actions: String,
  UtlisateursBAse: String,
  ContenuEmailBase: String,
  RaisonAgeBase: String,
})
</script>

<template>
  <table>
    <thead>
      <tr>
        <th>{{ Utilisateurs }}</th>
        <th>{{ ContenuEmail }}</th>
        <th>{{ RaisonAge }}</th>
        <th>{{ actions }}</th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="recs in rece">
        <td>
          <span class="user">{{ recs.name }}</span>
        </td>
        <td>
          <span class="content">{{ recs.email }}</span>
        </td>
        <td>
          <span class="badge">{{ recs.age }}</span>
        </td>
        <td>
          <div class="actions">
            <button class="btn-supprimer" @click="supp(recs.id)">Supprimer</button>
            <button class="btn-ignorer" @click="rol(recs.id , recs.role)">{{ recs.role }}</button>
          </div>
        </td>
      </tr>
    </tbody>
  </table>
</template>

<style scoped>
table {
  width: 80%;
  border-collapse: collapse;
}

thead th {
  padding: 12px 20px;
  text-align: left;
  font-size: 13px;
  font-weight: 500;
  color: #cdd0d9;
  border-bottom: 1px solid #2a2f40;
  background-color: #232737;
  font-family: 'Segoe UI', sans-serif;
}

tbody tr {
  border-bottom: 1px solid #232737;
}

tbody tr:last-child {
  border-bottom: none;
}

tbody td {
  padding: 18px 20px;
  vertical-align: middle;
  font-family: 'Segoe UI', sans-serif;
}

.user {
  color: #d0d3de;
  font-size: 14px;
}

.content {
  color: #8b90a5;
  font-size: 14px;
}

.badge {
  display: inline-block;
  background: #e07840;
  color: #fff;
  padding: 6px 18px;
  border-radius: 20px;
  font-size: 13px;
  font-weight: 500;
}

.actions {
  display: flex;
  gap: 10px;
  align-items: center;
}

.btn-supprimer {
  background: #6b1f1f;
  color: #c0403a;
  border: none;
  padding: 7px 14px;
  border-radius: 6px;
  font-size: 13px;
  cursor: pointer;
}

.btn-ignorer {
  background: transparent;
  color: #4caf72;
  border: 1.5px solid #2e6b42;
  padding: 6px 14px;
  border-radius: 6px;
  font-size: 13px;
  cursor: pointer;
}
</style>
