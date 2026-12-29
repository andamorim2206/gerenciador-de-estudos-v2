<script setup>
import { onMounted, ref } from 'vue'

const apiStatus = ref('verificando...')

onMounted(async () => {
  try {
    const response = await fetch('/up', { headers: { Accept: 'application/json' } })
    apiStatus.value = response.ok ? 'no ar' : `erro ${response.status}`
  } catch {
    apiStatus.value = 'indisponível'
  }
})
</script>

<template>
  <main>
    <h1>Gerenciador de Estudo</h1>
    <p>API Laravel: {{ apiStatus }}</p>
  </main>
</template>
