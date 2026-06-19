#  Bienvenue sur Yowl !

Salut ! Tu viens de tomber sur **Yowl**, un petit projet hyper sympa pour partager des liens (comme des vidéos YouTube, des articles, etc.) et en discuter avec tes potes. C'est un peu un mélange entre un mini Reddit et les previews de WhatsApp.

On l'a fait avec deux gros morceaux : un **Backend** (le cerveau) et un **FrontEnd** (ce que tu vois).

Rendez-vous sur le site web Yowl en cliquant [ICI](http://yow-project.alwaysdata.net/)
---

##  C'est fait avec quoi ?

- **Backend** : C'est du [Laravel](https://laravel.com/) (du PHP quoi). C'est lui qui gère la base de données et les calculs.
- **FrontEnd** : C'est du [Vue.js](https://vuejs.org/) (du JavaScript moderne). C'est ce qui rend l'appli toute jolie et fluide.

---

## Comment on lance le projet ? 

Pas de panique, on va faire ça étape par étape.

### 1. Le Backend 

Ouvre un terminal dans le dossier `Backend` et tape ça :

1.  **Installer les dépendances** : 
    ```bash
    composer install
    ```
    *(Si ça râle, vérifie que tu as bien installé PHP et Composer)*

2.  **Préparer le fichier de config** :
    Copie le fichier `.env.example` et renomme-le en `.env`.

3.  **Générer une clé de sécurité** :
    ```bash
    php artisan key:generate
    ```

4.  **Allumer le serveur** :
    ```bash
    php artisan serve
    ```
    C'est bon, le cerveau est en marche sur `http://127.0.0.1:8000` !

---

### 2. Le FrontEnd 

Ouvre un **autre** terminal dans le dossier `FrontEnd` :

1.  **Installer les trucs de JS** :
    ```bash
    npm install
    ```

2.  **Lancer le projet** :
    ```bash
    npm run dev
    ```

Et voilà ! Normalement, Vite va te donner un lien (souvent `http://localhost:5173` ou `http://localhost:5174`). Clique dessus et kiffe !

---

## Ce qu'on peut faire sur Yowl

-   **Poster des commentaires** : Tu mets un lien et paf, ça s'affiche !
-   **Link Preview** : Si tu mets un lien vers un site, on essaie de récupérer l'image et le titre tout seul (trop stylé).
-   **Liker** : Parce que c'est important de donner de l'amour aux posts.

---

## Un petit lexique pour comprendre

-   **Backend** : Les coulisses. On ne les voit pas, mais c'est là que tout se passe (le cerveau).
-   **FrontEnd** : La vitrine du magasin. C'est ce que l'utilisateur touche et voit (le design).
-   **API** : Le pont qui permet au FrontEnd de parler au Backend (la communication).
-   **npm / composer** : Des genre de "catalogues" qui téléchargent automatiquement les outils dont on a besoin pour coder (la boite à outils).

---

Amuse-toi bien avec Yowl ! Si t'as un souci, regarde si t'as bien lancé les deux terminaux en même temps. 
