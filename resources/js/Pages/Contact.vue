<template>
  <div>
    <Head :title="title" />
    <Layout>
      <h1>{{ title }}</h1>
    </Layout>
  </div>
</template>

<script>
import Layout from "../Shared/Layout.vue";
import { Head } from "@inertiajs/vue3";

export default {
  components: {
    Layout,
    Head,
  },
  props: {
    title: String,
  },
};
</script>

<style>
</style>

