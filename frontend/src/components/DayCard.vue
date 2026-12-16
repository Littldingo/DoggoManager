<script>
import { ref } from 'vue'

const day = ref('')
</script>

<template>
  <v-autocomplete
  density="compact"
    label="Meat"
    :items="[]"
  ></v-autocomplete>
  <v-number-input
  density="compact"
    :reverse="false"
    controlVariant="split"
    label="Amount in g"
    :hideInput="false"
    :inset="false"
  ></v-number-input>
  <v-autocomplete
  density="compact"
  label="Bones"
  :items="['California', 'Colorado', 'Florida', 'Georgia', 'Texas', 'Wyoming']"
></v-autocomplete>
<v-number-input
density="compact"
  :reverse="false"
  controlVariant="split"
  label="Amount"
  :hideInput="false"
  :inset="false"
></v-number-input>
  <v-autocomplete
  density="compact"
  label="Offal"
  :items="['California', 'Colorado', 'Florida', 'Georgia', 'Texas', 'Wyoming']"
></v-autocomplete>
<v-number-input
density="compact"
    :reverse="false"
    controlVariant="split"
    label="Amount in g"
    :hideInput="false"
    :inset="false"
  ></v-number-input>
  <v-autocomplete
  density="compact"
  label="Fat"
  :items="['California', 'Colorado', 'Florida', 'Georgia', 'Texas', 'Wyoming']"
></v-autocomplete>
<v-number-input
density="compact"
    :reverse="false"
    controlVariant="split"
    label="Amount in g"
    :hideInput="false"
    :inset="false"
  ></v-number-input>
  <v-autocomplete
  density="compact"
  label="Vegetables"
  :items="['California', 'Colorado', 'Florida', 'Georgia', 'Texas', 'Wyoming']"
></v-autocomplete>
<v-number-input
density="compact"
    :reverse="false"
    controlVariant="split"
    label="Amount in g"
    :hideInput="false"
    :inset="false"
  ></v-number-input>
</template>
