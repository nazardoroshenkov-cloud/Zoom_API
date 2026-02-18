<template>
  <div class="title">
    <div class="__container">
      <div class="title-body">
        <h1 class="subtitle" :class="{ visible: isVisible }" ref="block">
          My Project
        </h1>
        <div class="title-text">
          Lorem ipsum dolor sit, amet consectetur adipisicing elit. Pariatur hic
          excepturi nam, repudiandae voluptas, facilis cupiditate sequi quasi,
          accusamus veniam non quis eum! Consequatur nihil ipsa illum quis velit
          eos.
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      isVisible: false,
    };
  },
  methods: {
    handleScroll() {
      const blockTop = this.$refs.block.getBoundingClientRect().top;
      const windowHeight = window.innerHeight;

      if (blockTop < windowHeight) {
        this.isVisible = true;
      }
    },
  },
  mounted() {
    window.addEventListener("scroll", this.handleScroll);
    this.handleScroll();
  },
};
</script>

<style>
.title {
  background-color: #1b1b1bf6;
  color: #fff;
  padding: 80px 0 200px 0;
}
.title-body {
  text-align: center;
  display: flex;
  flex-direction: column;
  align-items: center;
  position: relative;
  z-index: 2;
}
.subtitle {
  font-size: 80px;
  opacity: 0;
  position: relative;
  top: 70px;
  transition: transform 1s ease-in-out, opacity 1s ease;
}
.subtitle.visible {
  transform: translateY(-70px);
  opacity: 1;
}
.title-text {
  max-width: 600px;
  line-height: 28px;
}
</style>
