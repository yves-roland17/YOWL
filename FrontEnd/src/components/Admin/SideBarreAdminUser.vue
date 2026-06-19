<script setup lang="ts">
import search from '/src/assets/search.png'
import { RouterLink } from 'vue-router'
</script>

<template>
  <div class="col">
    <div
      style="
        display: flex;
        width: 90%;
        height: 50px;
        background: white;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        margin-top: 10px;
      "
    >
      <input type="text" id="search" placeholder="Search" />
      <img :src="search" alt="" srcset="" width="25px" />
    </div>
    <!-- un Router-Link -->
    <router-link
      to="/admin/AdminPage"
      style="
        width: 90%;
        height: 50px;
        display: flex;
        border-radius: 20px;
        margin-top: 20px;
        align-items: center;
        justify-content: center;
        background: black;
        color: white;
        text-decoration: none;
      "
    >
      <p
        style="
          width: 90%;
          height: 50px;
          display: flex;
          border-radius: 20px;
          margin-top: 20px;
          align-items: center;
          justify-content: center;
          background: black;
          color: white;
        "
      >
        POST
      </p></router-link
    >
    <p
      style="
        width: 90%;
        height: 50px;
        display: flex;
        border-radius: 20px;
        margin-top: 20px;
        align-items: center;
        justify-content: center;
        background: white;
        color: black;
      "
    >
      USER
    </p>
    <router-link
      to="/"
      style="
        width: 90%;
        height: 50px;
        display: flex;
        border-radius: 20px;
        margin-top: 20px;
        align-items: center;
        justify-content: center;
        background: black;
        color: white;
        text-decoration: none;
      "
    >
      <p
        style="
          width: 90%;
          height: 50px;
          display: flex;
          border-radius: 20px;
          margin-top: 20px;
          align-items: center;
          justify-content: center;
          background: black;
          color: white;
        "
      >
        Voir le Site
      </p>
    </router-link>
  </div>
</template>

<style scoped>
.col {
  width: 180px;
  height: 40vh;
  background-color: #0f172a;
  margin-left: 8px;
  border-radius: 20px;
  display: flex;
  flex-direction: column;
  align-items: center;
}

input {
  width: 65%;
  border-radius: 30px;
  border: 1px solid white;
  margin-top: 5px;
}

p:hover {
  opacity: 0.5;
}
</style>
