# Prompt Generator - Générateur de Prompts IA

Application web moderne pour créer des prompts efficaces pour vos modèles d'IA.

## 🚀 Installation

### Prérequis
- PHP 7.4+ (recommandé PHP 8.0+)
- Serveur web (Apache/Nginx) ou serveur de développement PHP
- Extension cURL activée (pour les intégrations API)

### Étapes d'installation

1. **Cloner ou télécharger le projet**
   ```bash
   cd "C:\xampp\htdocs\php\Projet 0\prompt-generator"
   ```

2. **Configurer l'environnement**
   ```bash
   cp .env.example .env
   ```
   Puis éditez `.env` et configurez :
   - `APP_URL` : URL de votre application
   - `OPENAI_API_KEY` : Votre clé API OpenAI (optionnel, pour l'exécution de prompts)

3. **Configurer le serveur web**

   **Option A : Apache avec mod_rewrite**
   - Assurez-vous que `mod_rewrite` est activé
   - Le fichier `.htaccess` dans `public/` est déjà configuré

   **Option B : Serveur de développement PHP**
   ```bash
   cd public
   php -S localhost:8000
   ```
   Puis accédez à `http://localhost:8000`

4. **Point d'entrée**
   - L'application doit être accessible via le dossier `public/`
   - Pour XAMPP : `http://localhost/php/Projet%200/prompt-generator/public/`

## 📁 Structure du projet

```
prompt-generator/
├── app/
│   ├── Config/          # Configuration
│   ├── Controllers/     # Contrôleurs MVC
│   ├── Services/        # Services métier
│   └── Support/          # Classes utilitaires
├── public/              # Point d'entrée public
│   ├── index.php        # Front controller
│   ├── css/             # Feuilles de style
│   ├── js/              # Scripts JavaScript
│   └── .htaccess        # Configuration Apache
├── resources/
│   └── views/           # Vues/templates
│       ├── layouts/     # Layouts principaux
│       ├── partials/    # Composants réutilisables
│       └── ...          # Pages
├── .env                 # Variables d'environnement (à créer)
├── .env.example         # Exemple de configuration
└── README.md            # Ce fichier
```

## 🎯 Fonctionnalités

### Mode Débutant
- Interface simplifiée
- Presets de prompts prédéfinis
- Suggestions d'IA automatiques

### Mode Professionnel
- Paramètres avancés (objectifs, contraintes, audience, format)
- Export multiple (TXT, Markdown, JSON)
- Partage de liens
- Historique local

### Intégrations
- **OpenAI** : Exécution directe de prompts (ChatGPT, GPT-4)
- Support pour d'autres IA (Claude, Midjourney, etc.) via suggestions

## 🔧 Configuration

### Variables d'environnement (.env)

```env
APP_ENV=development          # development | production
APP_URL=http://localhost/... # URL de base
TIMEZONE=Europe/Paris        # Fuseau horaire
OPENAI_API_KEY=sk-...        # Clé API OpenAI (optionnel)
```

### Sécurité

- CSP (Content Security Policy) avec nonces
- Échappement systématique des entrées
- Validation des données
- En-têtes de sécurité HTTP

## 📝 Utilisation

1. **Accueil** : Page de présentation
2. **Sélection d'IA** : Wizard pour choisir ou suggérer une IA
3. **Générateur** : Création et personnalisation du prompt
4. **Export/Partage** : Téléchargement ou partage du prompt

## 🛠️ Développement

### Architecture

- **MVC** : Séparation claire des responsabilités
- **Routing** : Système de routage simple et extensible
- **Services** : Logique métier isolée
- **Vues** : Templates avec layout réutilisable

### Ajouter une nouvelle route

1. Ajouter la route dans `app/Support/Router.php`
2. Créer le contrôleur dans `app/Controllers/`
3. Créer la vue dans `resources/views/`

### Ajouter une nouvelle IA

1. Ajouter les mots-clés dans `app/Services/AISuggestionService.php`
2. Ajouter l'intégration dans `app/Services/AIExecutorService.php` si nécessaire

## 📄 Licence

Tous droits réservés - 2024

## 🤝 Contribution

Les contributions sont les bienvenues ! N'hésitez pas à ouvrir une issue ou une pull request.

