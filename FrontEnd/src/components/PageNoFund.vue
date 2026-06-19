<script setup lang="ts">
import BackHome from './BackHome.vue';

</script>

<template>
  <BackHome/>
  <p class="ms-10 mt-10 text-danger text-center">
    Cette page n'existe pas .
  </p>
  <div class="noFund">

  </div>
</template>
<style>
.noFund{
  background: url("@/assets/404.svg") no-repeat center;
  background-size: contain;
  height: 20em;
  width: 100%;
}
</style>

