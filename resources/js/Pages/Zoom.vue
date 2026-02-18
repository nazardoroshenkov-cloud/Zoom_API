<template>
  <div>
    <layout>
      <Head :title="title" />
      <div>
        <div class="__container">
          <h1 class="title">{{ title }}</h1>
          <Link class="form-button" :href="route('zoom.create.page')">
            <div label="Create Meeting">Create Meeting</div>
          </Link>
        </div>
      </div>
    </layout>
  </div>
</template>

<script setup>
import Layout from "../Shared/Layout.vue";
import { Head } from "@inertiajs/vue3";
import { Link } from "@inertiajs/vue3";

defineProps({
  title: String,
});
</script>

<style>
.title {
  background-color: #1b1b1bf6;
  color: #fff;
  padding: 40px 0;
}
.form-button{
    margin: 20px 0 0 0;
    height: 55px;
    width: 20%;
    font-size: 24px;
    background-color: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
}
</style>
