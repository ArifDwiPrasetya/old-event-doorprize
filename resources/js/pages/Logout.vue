<script setup>
import axios from '../axios';
import { useRouter } from 'vue-router';

const router = useRouter();

async function logout() {
  await axios.post('/api/logout');
  router.push('/login');
}
</script>


<template>
    <div>
      <h2>Logout</h2>
      <button @click="logout">Logout</button>
    </div>
  </template>
  
<style scoped>

</style>