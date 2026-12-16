<script setup>
//#region import
import { ref, onMounted } from 'vue'
import { apiBaseUrl } from '@/api'
//#endregion
//#region Const
const flesh = ref([])
const bones = ref([])
const offal = ref([])
const eligibleDogs = ref([])
const feedingplan = ref([])
const doggos = ref([])
const chosen = ref()

//#endregion
//#region Function
async function ladenDoggo() {
  const response = await fetch(`${apiBaseUrl}/dogs`)
  const daten = await response.json()
  doggos.value = daten
}
async function laden() {
  const response = await fetch(`${apiBaseUrl}/feed`)
  const daten = await response.json()

  feedingplan.value = daten.feeding_day
  flesh.value = daten.flesh
  bones.value = daten.bones
  offal.value = daten.offal
  eligibleDogs.value = daten.eligibleDogs
}

function chosenDog(chosen){
    if (chosen.value === doggos.id)
    return doggo.name

}

//#endregion
onMounted(laden)
onMounted(ladenDoggo)
</script>
<template>
  <h2>Feeding Plan</h2>
{{ chosenDog(chosen) }}
  <v-select
    v-model="chosen"
    label="Choose Doggo"
    density="compact"
    variant="solo"
    :items="doggos"
    item-title="name"
    item-value="id"
  ></v-select>
  <v-container> </v-container>
</template>

<style lang="scss" scoped>
.v-btn,
input {
  margin-top: 5px;
}
</style>
