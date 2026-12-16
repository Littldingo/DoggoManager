import 'vuetify/styles'
import './assets/main.css'

import { createApp } from 'vue'
import { createVuetify } from 'vuetify'
import { aliases, mdi } from 'vuetify/iconsets/mdi-svg'
import App from './App.vue'
import router from './router'

const app = createApp(App)
const vuetify = createVuetify({
  defaults: {
    glaubal: {
      density: 'compact',
    },
  },

  theme: {
    themes: {
      light: {
        colors: {
          background: '#FBF3E8',
          'on-background': '#3A251D',
          surface: '#F6E8D8',
          'on-surface': '#3A251D',
          'surface-light': '#EAD3BB',
          primary: '#884221',
          'on-primary': '#FFF7EE',
        },
        variables: {
          'border-color': '#71503A',
          'shadow-color': '#56331F',
        },
      },
      dark: {
        colors: {
          background: '#241A15',
          'on-background': '#F6E5D6',
          surface: '#34251D',
          'on-surface': '#F6E5D6',
          'surface-light': '#4C3327',
          primary: '#EFAB84',
          'on-primary': '#3A251D',
        },
        variables: {
          'border-color': '#E0B395',
          'shadow-color': '#160E0A',
        },
      },
    },
  },
  icons: {
    defaultSet: 'mdi',
    aliases,
    sets: { mdi },
  },
})

app.use(router)
app.use(vuetify)

app.mount('#app')
