<script setup lang="ts">
  import {  onMounted} from "vue";
  import { useAuthStore } from '../src/stores/auth'

  const AuthStore = useAuthStore()
  onMounted(() => {
    AuthStore.fetchMe()
  })
</script>

<template>
  <routerView />
</template>
