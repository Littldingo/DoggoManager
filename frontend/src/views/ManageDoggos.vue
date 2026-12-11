<script setup lang="ts">
import {marked} from 'marked';
import { computed, ref, onMounted } from 'vue'
interface Dog {
    id: number
    name: string
    age: number
    size_cm: number
    breed: string
    description: string
    tollwut_impfung: boolean
    birth_date: string
}


const dogs = ref<Dog[]>([]);
async function laden() {
    const antwort = await fetch('http://doggo/api/dogs')
    dogs.value = await antwort.json()
}

onMounted(laden)
function alter(hunde: Dog[]) {
    const aktuellesJahr: number = new Date().getFullYear();
    const alterswerte: number[] = []
    for (const dog of hunde) {
        let born_unused = dog.birth_date
        let born = born_unused.split('-')[0]
        let age: number = aktuellesJahr - Number(born)
        alterswerte.push(age);
    }
    return alterswerte
}

const hundeAlter = computed(() => alter(dogs.value))

</script>

<template>
    <header>
        <h1>Doggo Manager</h1>
    </header>
    <div class="doggo-grid">

        <table class="card">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Alter</th>
                    <th>Größe</th>
                    <th>Rasse</th>
                    <th>Impfstatus</th>
                    <th>Beschreibung</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(dog, index) in dogs" :key="dog.id">
                    <td>{{ dog.name }}</td>
                    <td>{{hundeAlter[index]}}</td>
                    <td>{{ dog.size_cm }} cm</td>
                    <td>{{ dog.breed }}</td>
                    <td>{{ dog.tollwut_impfung ? 'Ja' : 'nein' }}</td>
                    <td v-html="marked(dog.description)"></td>
                </tr>

            </tbody>
        </table>

    </div>
</template>
<style lang="scss" scoped>
.doggo-grid {
    display: grid;
    grid-template-columns: 200px 1fr 1fr;
    grid-template-rows: 200px 200px 1fr;

    table {
        grid-column: 2;
        width: 100%;
        thead{

            th{
                text-align: left;
            }
        }
        tbody{
            td{
                text-align: left;
            }
        }
    }

}

header {
    display: grid;
    grid-template-columns: 1fr;

    h1 {
        text-align: center;
        grid-column: 1;
    }
}
</style>