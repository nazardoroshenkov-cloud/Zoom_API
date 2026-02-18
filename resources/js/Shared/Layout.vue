<template>
  <div class="wrapper">
    <!-- navbar -->
    <div class="navbar">
        <span></span>
      <div class="__container">
        <div class="navbar-body">
          <a href="#" class="navbar-logo">Logo</a>
          <nav class="navbar-menu">
            <ul class="navbar-list" :class="{ open: isBurgerOpen }">
              <li class="nav-link">
                <Link :href="route('home')" class="nav-text">
                  Home
                  <span class="hover">
                    <span class="hover_text">Home</span>
                  </span>
                </Link>
              </li>

              <li class="nav-link">
                <Link :href="route('about')" class="nav-text">
                  About
                  <span class="hover">
                    <span class="hover_text">About</span>
                  </span>
                </Link>
              </li>

              <li class="nav-link">
                <Link :href="route('contact')" class="nav-text">
                  Contact
                  <span class="hover">
                    <span class="hover_text">Contact</span>
                  </span>
                </Link>
              </li>
            </ul>
          </nav>
          <div
            class="navbar-burger"
            @click="toggleBurger"
            :class="{ open: isBurgerOpen }"
          >
            <span></span>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <slot></slot>
    </div>
    <!-- footer -->
    <div class="footer">123</div>
  </div>
</template>

<script>
import { Link } from "@inertiajs/vue3";

export default {
  components: {
    Link,
  },
  data() {
    return {
      isBurgerOpen: false,
    };
  },
  methods: {
    toggleBurger() {
      this.isBurgerOpen = !this.isBurgerOpen;
    },
  },
};
</script>

<style>
.wrapper {
  display: flex;
  flex-direction: column;
  width: 100%;
  height: 100%;
  background-color: #1b1b1b;
}
/* Navbar */
.navbar {
  width: 100%;
  color: #fff;
  position: fixed;
  top: 0;
  left: 0;
  z-index: 50;
}
.navbar::before {
  content: "";
  position: absolute;
  color: #fff;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: #1b1b1b;
}
.navbar-logo {
  position: relative;
  z-index: 5;
}
.navbar-body {
  position: relative;
  height: 80px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.navbar-list {
  display: flex;
}
.nav-link {
  margin: 0 5px;
  padding: 10px 30px;
}
.nav-link a {
  font-size: 23px;
  text-transform: uppercase;
}
.navbar-burger {
  display: none;
  cursor: pointer;
}

@media (max-width: 770px) {
  .navbar-list {
    position: fixed;
    transform: translateY(-100%);
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: #0e0e0ef5;
    padding: 150px 0 0 100px;
    flex-direction: column;
    z-index: 10;
  }
  .navbar::before {
    z-index: 3;
  }
  .navbar-list.open {
    transform: translateY(0);
    transition: transform 0.3s;
  }
  .navbar-burger {
    display: block;
    position: relative;
    width: 30px;
    height: 20px;
    position: relative;
    z-index: 5;
  }
  .navbar-burger span {
    content: "";
    background-color: #fff;
    position: absolute;
    width: 100%;
    height: 2px;
    top: 9px;
    left: 0;
    transition: transform 0.3s, opacity 0.3s;
    z-index: 5;
  }
  .navbar-burger.open {
    position: relative;
    z-index: 10;
  }
  .navbar-burger.open span {
    opacity: 0;
  }
  .navbar-burger.open::before {
    transform: rotate(45deg);
    top: 9px;
  }
  .navbar-burger.open::after {
    transform: rotate(-45deg);
    top: 9px;
  }
  .navbar-burger::before,
  .navbar-burger::after {
    content: "";
    background-color: #fff;
    position: absolute;
    width: 100%;
    height: 2px;
    left: 0;
    transition: transform 0.3s, opacity 0.3s;
  }
  .navbar-burger::before {
    top: 0;
  }
  .navbar-burger::after {
    bottom: 0;
  }
  .nav-link {
    margin: 0 0 20px 0;
    padding: 10px;
  }
  .nav-link a {
    font-size: 35px;
  }
}
.nav-link {
    position: relative;
    overflow: hidden;
}
.nav-link:hover .hover,
.nav-link:hover .hover_text {
    transform: translate3d(0px, 0%, 0px);
}

.hover {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    z-index: 2;
    background-color: #fff;
    will-change: transform;
    overflow: hidden;
    transform: translate3d(0px, 100%, 0px);
}

.hover_text {
    transition: transform 0.3s ease 0s;
    color: #333;
    padding: 10px 20px;
    text-align: center;
    display: block;
    will-change: transform;
    transform: translate3d(0px, -100%, 0px);
}
</style>
