<script setup lang="ts">
import router from '@/router'
import { useAuthStore } from '@/stores/auth';
import { affUser , rece} from '@/stores/counterAdmin';
import { onMounted } from 'vue';

onMounted( function(){
  affUser()
})
const rec=useAuthStore()
</script>

<template>
  <header class="Header">
    <div class="d1">
      <div class="logo"></div>
      <div><h8>Admin Dashboard</h8></div>
    </div>
    <div class="d2">
      <button class="logout" @click="rec.logout()">logout</button>
    </div>
  </header>
  <strong><h4>Tableau de bord</h4></strong>
</template>

<style scoped>
.Header {
  background: #10141f;
  width: 100%;
  color: white;
  display: flex;
  align-items: center;
  justify-content: space-between;

  font-weight: 500;
}

.d1 {
  width: 50%;
  display: flex;
  align-items: center;
  justify-content: start;
  gap: 5px;
}

.logo {
  width: 30px;
  height: 30px;
  background: linear-gradient(#393b91, #737373);
  border-radius: 5px;
  margin: 5px;
}

.d2 {
  width: 50%;
  display: flex;
  align-items: center;
  justify-content: end;
  margin: 5px;
  gap: 10px;
}

.logout {
  border: 1px solid #393b91;
  background: #0f172a;
  color: white;
  border-radius: 5px;
}

h4 {
  background: linear-gradient(to right, #2563eb, #9333ea);

  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;

  font-family: sans-serif;
  font-weight: 900;
  font-size: 1.8rem;
  display: inline-block;
  margin-top: 50px;
  margin-left: 8px;
}
</style>
