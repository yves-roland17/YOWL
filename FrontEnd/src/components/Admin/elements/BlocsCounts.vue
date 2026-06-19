<script setup lang="ts">
const props = defineProps({
  image: String,
  images: String,
  chiffre: Number,
  titre: String,
  total: String,
})
</script>

<template>
  <div class="meres">
    <div
      style="
        display: flex;
        align-items: center;
        width: 100%;
        justify-content: start;
        height: 20px;
        background: #141823;
        gap: 10px;
        border-radius: 20px 20px 0px 0px;
      "
    >
      <img :src="image" alt="" width="18px" style="margin-left: 10px" />
      <p
        style="
          display: flex;
          align-items: center;
          justify-content: center;
          text-align: center;
          margin-top: 16px;
          color: white;
        "
      >
        {{ titre }}
      </p>
    </div>
    <h1
      style="
        width: 100%;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: start;
        margin-left: 10px;
        color: white;
      "
    >
      {{ chiffre }}
    </h1>
    <div
      style="
        display: flex;
        align-items: center;
        width: 100%;
        justify-content: start;
        height: 20px;
        border-radius: 0px 0px 20px 20px;
      "
    >
      <img :src="images" alt="" srcset="" width="18px" style="margin-left: 10px" />
      <p
        style="
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 0.9rem;
          margin-top: 16px;
          color: #196610;
        "
      >
        {{ total }}
      </p>
    </div>
  </div>
</template>

<style scoped>
.meres {
  width: 200px;
  height: 120px;
  background: #15203a;
  border-radius: 20px;
  margin-left: 20px;
  display: flex;
  flex-direction: column;
  align-items: center;
  border: 1px solid black;
}
</style>
