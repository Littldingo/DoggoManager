<script setup>
import { ref } from 'vue'
import { RouterView } from 'vue-router'

import navBar from '@/components/navBar.vue';
const dialog = ref(false)


</script>
<template>
  <v-app class="bg-transparent">
    <navBar />

    
    <v-main>
      <v-container>
        <RouterView />
      </v-container>
    </v-main>


  </v-app>
</template>
<style lang="scss" scoped>

</style>
