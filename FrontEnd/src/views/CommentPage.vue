<script setup lang="ts">
import { onMounted } from 'vue'
import { useCommentsStore } from '../stores/comments'
import { useAuthStore } from '../stores/auth'
import { Bootstrap5Pagination } from 'laravel-vue-pagination';


 const auth = useAuthStore()

 const commentStore = useCommentsStore()


 const changePage = (page: number) => {

   commentStore.userComment(page)
  }
  onMounted(async () => {

    if (auth.isAuthenticated) {
      try {
          await commentStore.userComment(commentStore.pageActuelle)
      } catch (error) {
          console.log('erreur', error)
      }
    }
  })


</script>

<template>
  <body>
    <header class="navbar">
      <h2>User Dashboard</h2>

      <div class="nav-actions">
        <button class="home" @click="$router.push('/')">Accueil</button>

        <button class="home " @click="auth.logout()">Logout</button>

      </div>
    </header>

    <main class="container">
      <h1>Vos commentaires</h1>

       <div v-if="commentStore.comments.length === 0" class="text-center">
          Pas de commentaires pour l'instant.
        </div>
      <table v-else class="table-style">
        <thead>
          <tr class="table-header">
            <th>Titre</th>
            <th>Contenu</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="comment in commentStore.comments" :key="comment.id" class="table-row">
            <td >{{ comment.title }}</td>
            <td class="content">{{ comment.content }}</td>
            <td class="actions mt-3 ms-10">
              <button class="edit" @click="$router.push(`/comment/EditComment/${comment.id}`)">Modifier</button>
              <button class="delete" @click="commentStore.deleteComment(comment.id)">Supprimer</button>
            </td>
          </tr>
        </tbody>
      </table>
      <Bootstrap5Pagination class="mt-5" v-if="commentStore.pagination" :data="commentStore.pagination"
        @pagination-change-page="changePage" />
    </main>

  </body>
</template>

<style scoped>
body {
  background-color: #0f172a;
  color: white;
  min-height: 100vh;
}

.navbar {
  display: flex;
  justify-content: space-between;
  padding: 15px 30px;
  background: transparent;
}

.nav-actions {
  display: flex;
  gap: 15px;
  align-items: center;
}

.home {
  background: transparent;
  border: 1px solid#7d5fff;
  color: #7d5fff;
  padding: 6px 12px;
  border-radius: 6px;
  cursor: pointer;
}

.home:hover {
  background: #7d5fff;
  color: white;
}



.container {
  width: 80%;
  margin: 80px auto;
  text-align: center;
}

.container h1 {
  margin-bottom: 30px;
}
.actions {
  display: flex;
  gap: 10px;
  justify-content: center;
}

button {
  padding: 6px 12px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  font-size: 14px;
}

.edit {
  background: transparent;
  border: 1px solid #22c55e;
  color: #22c55e;
}

.edit:hover {
  background: #22c55e;
  color: black;
}

.delete {
  background: rgba(239, 68, 68, 0.2);
  color: #ef4444;
}

.delete:hover {
  background: #ef4444;
  color: white;
}

.editword{
    background: transparent;

}

.table-style {
  width: 100%;
  border-collapse: collapse;
  background: #0f172a;
  border-radius: 10px;
  overflow: hidden;
  border-style: hidden;
  box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.05);
}

.table-header {
  background: #020617;
}

.table-header th {
  padding: 15px;
  text-align: left;
  font-weight: bold;
  color: white;
}

.table-row {
  border-top: 1px solid rgba(255, 255, 255, 0.05);
}

.table-row:hover {
  background: rgba(255, 255, 255, 0.02);
}


.table-row .content {
  padding: 15px;
  color: white;
  text-align: left;
  white-space: normal;
  word-break: break-word;
  white-space: normal;
}

.actions {
  display: flex;
  gap: 10px;
  justify-content: center;
  align-items: center;
}

.text-center {
  text-align: center !important;
}


@media (max-width: 768px) {
  thead {
    display: none ;
  }

  .container {
    width: 95%;
    margin: 20px auto;
  }

  .table-style {
    background: transparent;
    box-shadow: none;
  }

  .table-row {
    display: block;
    background: #1e293b;
    margin-bottom: 20px;
    padding: 20px;
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.1);
  }

  .table-row td {
    display: block;
    width: 100%;
    padding: 12px 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    text-align: left;
  }

  .table-row td:nth-child(1)::before { content: "TITRE"; }
  .table-row td:nth-child(2)::before { content: "CONTENU"; }
  .table-row td:nth-child(3)::before { content: "URL"; }

  .table-row td::before {
    display: block;
    font-size: 0.7rem;
    font-weight: 800;
    color: #7d5fff;
    margin-bottom: 6px;
    letter-spacing: 1px;
  }

  .table-row td:last-child {
    border-bottom: none;
    padding-top: 15px;
    display: flex;
    gap: 10px;
  }

  .table-row td:last-child::before {
    display: none;
  }

  .navbar {
    flex-direction: column;
    padding: 20px;
    gap: 10px;
  }

}




</style>
