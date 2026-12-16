<script setup>
import { computed, ref, onMounted } from 'vue'
import { apiBaseUrl } from '@/api'
import DayCard from '@/components/DayCard.vue'

const flesh = ref([])
const bones = ref([])
const offal = ref([])
const eligibleDogs = ref([])
const feedingplan = ref([])
const selectedFlesh = ref()
console.log(flesh)

async function laden() {
  const response = await fetch(`${apiBaseUrl}/feed`)
  const daten = await response.json()

  feedingplan.value = daten.feeding_day
  flesh.value = daten.flesh
  bones.value = daten.bones
  offal.value = daten.offal
  eligibleDogs.value = daten.eligibleDogs
}
onMounted(laden)
console.log(feedingplan)
</script>
<template>
  <h2>Feeding Plan</h2>

  <v-container>
    <v-expansion-panels
      :rounded="[8,8]"
      gap="8"
      variant="accordion"
      static
    >
      <v-expansion-panel
        v-for="items in feedingplan"
        :key="items.id"
        
        :title="items.day"
      >
        <v-expansion-panel-text>
          <DayCard />
        </v-expansion-panel-text>
      </v-expansion-panel>
    </v-expansion-panels>
  </v-container>
</template>

<style lang="scss" scoped>
.v-btn,
input {
  margin-top: 5px;
}
</style>
