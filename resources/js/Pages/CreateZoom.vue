<template>
  <div>
    <Head :title="title" />
    <layout>
      <div class="__container">
        <h1 class="title">{{ title }}</h1>
        <Form></Form>
      </div>
    </layout>
  </div>
</template>

<script setup>
import Layout from "../Shared/Layout.vue";
import { Head } from "@inertiajs/vue3";
import Form from "../Shared/Zoom/Form.vue";

defineProps({
  title: String,
});
</script>

<style>
.zoom-body {
  display: flex;
  flex-wrap: wrap;
  margin: 0 -25px 0 0;
  height: 100%;
}
.title {
  background-color: #1b1b1bf6;
  color: #fff;
  padding: 40px 0;
}
</style>
