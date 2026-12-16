<script setup>
import { ref } from 'vue'
const drawer = ref(false)
</script>
<template>
    <v-app-bar color="primary">
        <v-app-bar-nav-icon
            variant="text"
            @click.stop="drawer = !drawer"
        ></v-app-bar-nav-icon>
    </v-app-bar>

    <v-navigation-drawer v-model="drawer">
        <v-list>
            <v-list-item to="/">
                Doggos
            </v-list-item>
            <v-list-item to="/new">
                New Doggo
            </v-list-item>
            <v-list-item to="/feedingPlans">
                Feeding Plan
            </v-list-item>
        </v-list>
    </v-navigation-drawer>
</template>
<style lang="scss" scoped>
nav {
  a {
    text-decoration: none;

    :visited {
      color: black;
    }
  }
}

.v-btn {
  background: transparent;
  border: none;
  box-shadow: none;

  :hover {
    background-color: none;
  }
}
</style>
