<script setup lang="ts">
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
</script>

<template>
  <nav class="navbar">
    <div class="logo">
      <img src="../assets/logo.png" alt="Logo" width="30" height="24" class="d-inline-block align-text-top" />
      <span>YOWL</span>
    </div>

    <div class="icon-center d-flex gap-5" v-if="auth.isAuthenticated">
      <div class="icon">
        <router-link to="/comment/CommentPage" class="nav-link">
          <button class="btn btn-dark">
            <i class="bi bi-speedometer2"></i>
            Mes commentaires
          </button>
        </router-link>
      </div>

      <div class="icon" v-if="auth.isAdmin">
        <router-link to="/admin/AdminPage" class="nav-link">
          <button class="btn btn-dark">
            <i class="bi bi-person-gear"></i>
            Dashboard Admin
          </button>
        </router-link>
      </div>
    </div>

    <div v-if="auth.isAuthenticated" class="d-flex ">
      <p class="mt-3 me-2">{{ auth.user?.name }}</p>
      <img src="https://picsum.photos/200" alt="avatar" class="avatar me-2">
      <button class="home me-4" @click="auth.logout()">
        Logout
      </button>
    </div>

    <div class="auth d-flex gap-3" v-else>
      <router-link to="/connexion">
        <button>Connexion</button>
      </router-link>

      <router-link to="/Inscription">
        <button>Incription</button>
      </router-link>
    </div>
  </nav>
</template>

<style scoped>
.navbar {
  border-bottom: 1px solid #9481dd;
  color: white;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 5px;
}

.logo {
  font-size: 2rem;
  font-weight: bold;
}

.logo img {
  width: 4rem;
  height: 4rem;
}

.icon-center {
  display: flex;
  font-size: 1.5rem;
  gap: 10px;

}

.icon {
  border-bottom: 2px solid;
  border-image: linear-gradient(45deg, #6614fd, #ff3dec) 1;
}

a {
  text-decoration: none;
  color: white;
}

.auth button {
  font-size: 1rem;
  border: 1px solid #9481dd;
  border-radius: 10px;
  padding: 4px;
  transition: all 0.3s ease;
  background-color: transparent;
  color: white;
}

.auth button:hover {
  background-color: #9481dd;
  transform: scale(1.1);
  color: #0f172a;
}

.icon {
  display: flex;
  justify-content: center;
  align-items: center;
}


.home {
  background: transparent;
  border: 1px solid#7d5fff;
  color: #7d5fff;
  padding: 6px 12px;
  border-radius: 6px;
  cursor: pointer;
  margin: 10px;
}

.home:hover {
  background: #7d5fff;
  color: white;
}

.avatar {
  width: 50px;
  height: 50px;
  border-radius: 50%;
}
</style>
