<template>
    <v-list>
        <v-list-item v-for="link in links" :key="link.id" :prepend-icon="link.icon" :title="link.title" link @click="router.visit(route(link.href))"></v-list-item>
    </v-list>
</template>

<script setup>

import {router} from  '@inertiajs/vue3'
import { purple } from 'vuetify/util/colors';

const props = defineProps({
    links: Array
})



</script>

<style lang="scss" scoped></style>