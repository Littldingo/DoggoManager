<script setup>
import { marked } from 'marked'
import { computed, ref, onMounted } from 'vue'
import { apiBaseUrl } from '@/api'

const dogs = ref([])
const pic = ref([])

async function loadDogs() {
  const response = await fetch(`${apiBaseUrl}/dogs`)
  dogs.value = await response.json()
}

function getAvatar(dogId) {
  const image = pic.value.find((item) => item.dog_id === dogId)

  if (image) {
    return 'http://doggo/storage/' + image.file_path
  }
}

async function loadFiles() {
  const response = await fetch(`${apiBaseUrl}/pic`)
  pic.value = await response.json()
}
onMounted(loadFiles)
onMounted(loadDogs)
</script>

<template>
  <h1>Dogs</h1>

  <v-container>
    <v-card
      class="mb-4"
      v-for="dog in dogs"
      :key="dog.id"
    >
      <v-card-item
        :title="dog.name"
        :subtitle="dog.breed"
        :prepend-avatar="getAvatar(dog.id)"
      >
        <template v-slot:prepend>
          <v-avatar
            :image="getAvatar(dog.id)"
            size="80"
          ></v-avatar>
        </template>
        <div>Height: {{ dog.size_cm }} cm</div>
        <div>Weight: {{ dog.weight_kg }} kg</div>
        <div>Vaccinated: {{ dog.rabies_vaccinated ? 'Yes' : 'No' }}</div>
      </v-card-item>
      <v-expansion-panels>
        <v-expansion-panel title="Description">
          <v-expansion-panel-text>
            <v-card-text v-html="marked(dog.description)"></v-card-text>
          </v-expansion-panel-text>
        </v-expansion-panel>
      </v-expansion-panels>
    </v-card>
  </v-container>
</template>
<style lang="scss" scoped>
.doggo-grid {
  display: grid;
  grid-template-columns: 1fr;
  grid-template-rows: 1fr;
  padding: 5px;
}
table {
  thead th {
    font-size: 18px;
  }
}
</style>
