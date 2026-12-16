<script setup>
import { ref } from 'vue'
import { apiBaseUrl } from '@/api'
//#region Const
const dialog = defineModel({ type: Boolean });
const dogName = ref('');
const birth_date = ref('');
const weight_kg = ref(0);
const size_cm = ref(0);
const rabiesVaccinated = ref(true);
const breed = ref('');
const description = ref('');
const success = ref(false);
//#endregion

async function store() {
    const dog = {
        name: dogName.value,
        birth_date: birth_date.value,
        weight_kg: weight_kg.value,
        size_cm: size_cm.value,
        rabies_vaccinated: rabiesVaccinated.value,
        breed: breed.value,
        description: description.value
    }

    const response = await fetch(`${apiBaseUrl}/dogs`, {
        method: 'POST',
        body: JSON.stringify(dog),
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    if (response.ok) {
        dialog.value = false
        success.value = true;
       
    }
    else {

        console.log(response.status)
    }



}



</script>

<template>

    <v-dialog class="card" v-model="dialog" max-width="500">

        <label required for="name">Name </label>
        <input v-model="dogName" class="rounded-lg" type="text" id="name">

        <label required for="birth_date">Date of birth </label>
        <input v-model="birth_date" class="rounded-lg" type="date" id="birth_date">

        <label required for="weight_kg">Weight in kg </label>
        <input v-model="weight_kg" class="rounded-lg" type="number" id="weight_kg">

        <label required for="size_cm">Size in cm </label>
        <input v-model="size_cm" class="rounded-lg" type="number" id="size_cm">

        <v-switch v-model="rabiesVaccinated" label="Vaccinated against rabies" color="blue">
        </v-switch>

        <label required for="breed">Breed </label>
        <input v-model="breed" class="rounded-lg" type="text" id="breed">

        <label required for="description">Description </label>
        <input v-model="description" class="rounded-lg" type="text">

        <v-btn color="primary" class="rounded-lg" type="submit" @click="store">Save</v-btn>





    </v-dialog>

    <v-snackbar v-model="success" color="success" location="center" prepend-icon="$success" text="The dog has been saved."
        timeout="3000">
    </v-snackbar>


</template>

<style lang="scss" scoped>
.v-btn,
input {
    margin-top: 5px;
}

.v-alert {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 9999;
}
</style>
