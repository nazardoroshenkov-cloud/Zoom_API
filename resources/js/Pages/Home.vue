<template>
  <div>
    <Head :title="title" />
    <Layout>
        <Title></Title>
        <Services></Services>
    </Layout>
  </div>
</template>

<script>
import { Head } from "@inertiajs/vue3";
import Layout from "../Shared/Layout.vue";
import Title from "../Shared/Home/Title.vue";
import Services from "../Shared/Home/Services.vue";

export default {
  components: {
    Layout,
    Head,
    Title,
    Services
  },
  props: {
    title: String,
  },
};
</script>

<style>
</style>
