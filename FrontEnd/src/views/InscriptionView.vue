<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const AuthStore = useAuthStore()
const router = useRouter()

const errors = ref({
  name: '',
  email: '',
  password: '',
  age: '',
})

const dataUser = ref({
  name: '',
  email: '',
  age: '',
  password: '',
  password_confirmation: '',
})

const SubmitUser = async () => {
  errors.value = {
    name: '',
    email: '',
    password: '',
    age: '',
  }

  if (!dataUser.value.name.trim()) {
    errors.value.name = 'le nom est obligatoire'
  }

  if (!dataUser.value.email.trim()) {
    errors.value.email = "l'email est  obligatoire"
  }

  if (
    !dataUser.value.password ||
    dataUser.value.password.length < 8 ||
    dataUser.value.password.length > 35
  ) {
    errors.value.password = 'mot de passe trop court (doit être compris entre 8-35) '
  }
  if (

  dataUser.value.password !==
  dataUser.value.password_confirmation
) {
  errors.value.password = 'les mots de passe ne correspondent pas'
}


  const age = Number(dataUser.value.age)
  if (!dataUser.value.age || !Number.isInteger(age) || age < 13 || age > 35) {
    errors.value.age = " Vous devez avoir l'age compris entre 13 et 35 ans"
  }
  const hasErrors = errors.value.name || errors.value.email || errors.value.password || errors.value.age

  if (!hasErrors) {
    const datausers = dataUser.value
    console.log('bien vérrifier')

    try {
      await AuthStore.register(datausers)
      router.push('/')
    } catch (error) {
      console.log('erreur ', error)
    }
  }
}
</script>

<template>
  <body>
    <div class="login-container">
      <div class="login-header">
        <div class="user-icon"><img src="" alt="" /></div>
        <h1>Inscription</h1>
      </div>

      <div class="login-box">
        <form action="" @submit.prevent="SubmitUser">
          <div class="input-group">
            <label>Username</label>
            <input v-model="dataUser.name" type="text" />
            <p v-if="errors.name" class="erreur">{{ errors.name }}</p>
          </div>

          <div class="input-group">
            <label>Email</label>
            <input v-model="dataUser.email" type="email" />
            <p v-if="errors.email" class="erreur">{{ errors.email }}</p>
          </div>

          <div class="input-group">
            <label>Mot de passe</label>
            <input v-model="dataUser.password" type="password" />
            <p v-if="errors.password" class="erreur">{{ errors.password }}</p>
          </div>

          <div class="input-group">
            <label>Confirmation du mot de passe</label>
            <input v-model="dataUser.password_confirmation" type="password" />
            <p v-if="errors.password" class="erreur">{{ errors.password }}</p>
          </div>

          <div class="input-group">
            <label>Age</label>
            <input
              v-model="dataUser.age"
              type="number"
              name=""
              placeholder="Age compris entre 13-35"
            />
            <p v-if="errors.age" class="erreur">{{ errors.age }}</p>
          </div>

          <button type="submit" class="btn-login">S'inscrire</button>
        </form>
      </div>

      <div class="login-footer">
        <div class="link">
          <span>Déjà un compte ?</span>
          <router-link to="/connexion"
            ><button class="signup-link">Se connecter</button></router-link
          >
        </div>

        <div>
          <router-link to="/"><button class="back-link">← Retour à l'accueil</button></router-link>
        </div>
      </div>
    </div>
  </body>
</template>

<style scoped>
body {
  background-color: #0f111a;
  color: white;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  margin: 0;
}

.login-container {
  width: 100%;
  max-width: 400px;
  text-align: center;
}

.login-header h1 {
  font-size: 1.5rem;
  margin: 15px 0 30px;
}

.user-icon {
  width: 60px;
  height: 60px;
  background: #4a3b8a;
  border-radius: 12px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
  position: relative;
}

.login-box {
  border: 1px solid #4a3b8a;
  padding: 30px;
  border-radius: 4px;
  margin-bottom: 20px;
}

.input-group {
  text-align: left;
  margin-bottom: 20px;
}

.input-group label {
  display: block;
  font-size: 0.85rem;
  margin-bottom: 8px;
  color: #ccc;
}
.erreur {
  font-size: 0.85rem;
  color: rgb(235, 107, 107);
}

.input-group input {
  width: 100%;
  background: transparent;
  border: 1px solid #4a3b8a;
  border-radius: 8px;
  padding: 12px;
  color: white;
  box-sizing: border-box;
}

.input-group input:focus {
  outline: none;
  border-color: #7d5fff;
  box-shadow: 0 0 5px rgba(125, 95, 255, 0.3);
}

.btn-login {
  width: 100%;
  background: #7d5fff;
  color: white;
  border: none;
  padding: 12px;
  border-radius: 8px;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
}

.btn-login:hover {
  transform: scale(1.02);
}

.login-footer span {
  color: #8a8f9d;
  text-decoration: none;
  font-size: 0.9rem;
  display: inline;
  margin-top: 15px;
  text-decoration: none;
}

.login-footer button {
  border: none;
  background-color: transparent;
  color: #8a8f9d;
  font-size: 0.9rem;
  margin-top: 15px;
}

.signup-link {
  color: #7d5fff !important;
  display: inline !important;
  font-weight: bold;
}

.back-link {
  margin-top: 30px !important;
  color: white !important;
}
</style>
