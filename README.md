# Chatbot IA PHP

Bienvenue dans **chatbot-php-ia**, un chatbot en PHP utilisant OpenAI pour générer des réponses intelligentes.  
Ce projet inclut également un **mode simulation** pour continuer le développement même sans quota OpenAI.

---

## ⚡ Vue d'ensemble
- **Stack** : PHP 8.x (XAMPP82), MySQL, HTML/JS front-end
- **Fonctionnement** : Front → `chatbot.php` → OpenAI → sauvegarde MySQL
- **Mode fallback** : si l’API est indisponible ou quota épuisé, le bot répond en mode simulation

---

## 📂 Structure du projet

chatbot-php-ia/
├─ index.html
├─ chatbot.php
├─ config.php # À garder hors GitHub
├─ config.example.php # Exemple de config
├─ test_openai.php # test local optionnel
├─ assets/
│ ├─ css/style.css
│ └─ js/app.js
├─ storage/
│ └─ history.json
└─ README.md

---

## 🔐 Sécurité GitHub
- **Ne jamais** committer ta clé OpenAI réelle.
- Ajouter `config.php` et `.env` à `.gitignore`.
- Fournir `config.example.php` pour montrer la structure.

Exemple `.gitignore` minimal :

👋 À propos

Ce projet te permet de développer ton chatbot en local et en toute sécurité, et de le connecter à OpenAI plus tard, une fois que tu auras un plan actif.