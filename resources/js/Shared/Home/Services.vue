<template>
  <div class="services">
    <div class="__container">
      <div class="services-body">
        <div
          v-for="(service, index) in services"
          :key="index"
          class="services-item"
          :class="{ visible: isVisible[index] }"
          ref="block"
        >
          <a
            v-if="service.route === 'telegram'"
            :href="service.url"
            target="_blank"
            rel="noopener noreferrer"
          >
            <div class="services-image">
              <img :src="service.image" alt="services-image" />
            </div>
            <div class="services-title">{{ service.title }}</div>
          </a>

          <!-- Условие для остальных сервисов -->
          <Link v-else :href="route(service.route)">
            <div class="services-image">
              <img :src="service.image" alt="services-image" />
            </div>
            <div class="services-title">{{ service.title }}</div>
          </Link>
        </div>
      </div>
    </div>
  </div>
</template>

  <script setup>
import { ref, onMounted, onBeforeUnmount } from "vue";
import { Link } from "@inertiajs/vue3";

const services = [
  {
    title: "Zoom",
    route: "zoom",
    image:
      "https://pbs.twimg.com/profile_images/1772205124372336640/tHyk4TL1_400x400.jpg",
  },
  {
    title: "Telegram",
    route: "telegram",
    url: "https://t.me/svdkilinvwoin_bot?start",
    image:
      "https://img.freepik.com/free-vector/telegram-icon_23-2147894417.jpg",
  },
];

const isVisible = ref(Array(services.length).fill(false));
const block = ref([]);

const handleScroll = () => {
  block.value.forEach((el, index) => {
    const blockTop = el.getBoundingClientRect().top;
    const windowHeight = window.innerHeight;
    isVisible.value[index] = blockTop < windowHeight;
  });
};

onMounted(() => {
  window.addEventListener("scroll", handleScroll);
  handleScroll();
});

onBeforeUnmount(() => {
  window.removeEventListener("scroll", handleScroll);
});
</script>

<style>
.services-body {
  display: flex;
  flex-wrap: wrap;
  margin: 0 -25px 0 0;
}
.services-item {
  flex: 0 1 30%;
  margin: 0 20px 40px 0;
  opacity: 0;
  transform: translateY(20px);
  transition: opacity 0.5s ease, transform 0.3s ease-in-out;
}
.services-item.visible {
  opacity: 1;
  transform: translateY(0);
  transition-delay: 0.3s;
}
.services-image {
  border: 3px solid #6464647a;
  display: flex;
  transition: transform 0.3s ease-in-out;
}
.services-image img {
  width: 100%;
}
.services-title {
  text-align: center;
  padding: 20px 0;
  color: #fff;
  text-transform: uppercase;
  font-weight: 700;
  letter-spacing: 1.5px;
}

.services-image:hover {
  position: relative;
  transform: translateY(-20px);
}
@media (max-width: 768px) {
  .services-item {
    flex: 0 1 100%;
    padding: 0 30px;
  }
}
</style>
