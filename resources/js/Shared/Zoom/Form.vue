<template>
  <div class="form">
    <form @submit.prevent="createMeeting" class="form-body">
      <div class="form-item">
        <label class="form-title" for="title">Meeting title:</label>
        <input type="text" class="form-imput" v-model="meetingData.title" />
      </div>
      <div class="form-item">
        <label class="form-title" for="start_time">Start Time:</label>
        <input
          type="datetime-local"
          class="form-imput"
          v-model="meetingData.start_time"
          required
        />
      </div>
      <div class="form-item">
        <label class="form-title" for="duration">Duration (in minutes):</label>
        <input
          type="number"
          class="form-imput"
          v-model="meetingData.duration"
          required
        />
      </div>
      <div class="form-item">
        <label class="form-title" for="email">Email:</label>
        <input
          type="email"
          class="form-imput"
          v-model="meetingData.email"
          required
        />
      </div>
      <button type="submit" class="form-button">Create Meeting</button>
    </form>
    <div v-if="meeting" class="zoom-body">
      <div>
        <h2>Meeting Created!</h2>
        <p><strong>Topic:</strong> {{ meeting.title }}</p>
        <p><strong>Start Time:</strong> {{ meeting?.start_time }}</p>
        <p>
          <strong>Join URL:</strong>
          <a :href="meeting?.join_url" target="_blank">{{
            meeting?.join_url
          }}</a>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import axios from "axios";

const meetingData = ref({
  title: "",
  start_time: "",
  duration: 30,
  email: "",
});

const meeting = ref(null);

const createMeeting = async () => {
  try {
    const response = await axios.post("/zoom/meetings", meetingData.value);
    meeting.value = response.data;
  } catch (error) {
    console.error("Error creating meeting:", error);
  }
};
</script>

<style scoped>
.form {
  display: flex;
  flex-direction: column-reverse;
  justify-content: center;
  align-items: center;
  color: #fff;
  padding: 40px 0;
}
.form-body {
  width: 500px;
  font-size: 24px;
}
.form-title {
  margin: 0 0 10px 0;
}
.form-item {
  display: flex;
  flex-direction: column;
  margin: 0 0 20px 0;
}
.form-imput {
  height: 36px;
  font-size: 24px;
}
.form-button {
  margin: 20px 0 0 0;
  height: 55px;
  width: 100%;
  font-size: 24px;
}

.zoom-body {
  display: flex;
  flex-wrap: wrap;
  margin: 0 -25px 0 0;
  height: 100%;
  font-size: 24px;
}
</style>
