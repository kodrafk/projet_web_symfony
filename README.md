# Nutri Coach Pro - Application Symfony 6.4

Application web dédiée à l'alimentation saine et au bien-être.

## Prérequis

- PHP 8.1+
- Composer
- Extension PHP : ctype, iconv, json, xml

## Installation

1. **Installer les dépendances :**
   ```bash
   composer install
   ```

2. **Copier les assets dans le dossier public :**
   
   **Méthode simple** : Double-cliquez sur `copy-assets.bat` dans l'explorateur de fichiers.
   
   **Ou en ligne de commande** (depuis le dossier du projet) :
   ```cmd
   copy-assets.bat
   ```
   
   **Ou manuellement** : Créez le dossier `public\css` puis copiez `styles.css` vers `public\css\styles.css`

3. **Lancer le serveur Symfony :**
   ```bash
   symfony server:start
   # ou
   php -S localhost:8000 -t public
   ```

4. Accédez à http://localhost:8000

## Structure du projet

```
├── config/           # Configuration Symfony
├── public/           # Point d'entrée web
│   ├── css/          # Feuilles de style
│   ├── images/       # Images (logo)
│   └── js/           # Scripts JavaScript
├── src/
│   ├── Controller/   # Contrôleurs
│   └── Kernel.php
├── templates/        # Templates Twig
│   ├── base.html.twig
│   ├── home/         # Page d'accueil
│   ├── cuisine/      # Ma Cuisine (Ingrédients, Recettes)
│   └── page/         # Autres pages
├── styles.css        # CSS source (à copier dans public/css/)
└── script.js         # JS source
```

## Routes principales

- `/` - Home
- `/about` - À propos
- `/cuisine` - Ma Cuisine (Ingrédients & Recettes)
- `/cuisine/ingredients` - Ingrédients
- `/cuisine/recettes` - Recettes
- `/profil` - Profil utilisateur
- `/contact` - Contact

## Navigation

La barre de navigation contient :
- Home, About
- Ma Cuisine (Ingrédients, Recettes)
- Journée Alimentaire (Journée alimentaire, Repas)
- Événements (Événements, Offres)
- Bien-être (Sommeil, Bien-être)
- Blog (Publications, Commentaires)
- Contact
- Profil
