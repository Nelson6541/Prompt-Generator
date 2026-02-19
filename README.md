# Prompt Generator - Générateur de Prompts IA

Application web moderne pour créer des prompts efficaces pour vos modèles d'IA.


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

