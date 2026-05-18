# 🌿 Ferme ENAGNON - Site Web Professionnel

Une solution web moderne et professionnelle pour la Ferme ENAGNON, spécialisée dans l'élevage moderne et l'agriculture durable à Tatonnonkon, Plateau (Bénin).

## 📋 Table des Matières

- [À Propos](#à-propos)
- [Fonctionnalités](#fonctionnalités)
- [Technologies](#technologies)
- [Installation](#installation)
- [Configuration](#configuration)
- [Structure du Projet](#structure-du-projet)
- [Administration](#administration)
- [Déploiement](#déploiement)
- [Support](#support)

## 🌟 À Propos

La Ferme ENAGNON est une entreprise agro-pastorale moderne spécialisée dans :

- 🐖 Élevage de porcs de race améliorée
- 🦫 Élevage d'aulacodes (grands rongeurs)
- 🐔 Élevage de volailles (poulets de chair et pondeuses)
- 🌾 Agriculture moderne et durable
- 🎓 Formations professionnelles en élevage
- 🤝 Partenariats commerciaux et investissements

## ✨ Fonctionnalités

### 🏠 Frontend
- **Design moderne et responsive** avec Bootstrap 5
- **Navigation fluide** avec animations AOS
- **7 pages principales** : Accueil, À Propos, Élevages, Formations, Partenariat, Galerie, Contact
- **Formulaires interactifs** avec validation en temps réel
- **Galerie photo** avec lightbox
- **Intégration WhatsApp** pour contact direct
- **Carte Google Maps** pour localisation
- **Newsletter** avec inscription automatique

### 🎯 Pages Principales

1. **Accueil** : Hero section, présentation PDG, domaines d'activités, chiffres clés
2. **À Propos** : Histoire, vision, mission, valeurs, présentation détaillée du PDG
3. **Élevages** : Porcs, aulacodes, volailles, produits agricoles avec détails
4. **Formations** : Programme complet, inscription en ligne, certificats
5. **Partenariat** : Types de partenariats, processus, formulaire de demande
6. **Galerie** : Photos et vidéos avec système de filtrage
7. **Contact** : Formulaire AJAX, coordonnées, carte interactive

### 🛠 Backend & Administration

- **Dashboard admin** sécurisé avec authentification
- **Gestion des messages** avec statuts (non lu/lu/traité)
- **Administration des formations** CRUD complet
- **Gestion des inscriptions** avec suivi
- **Suivi des partenariats** avec évaluation
- **Statistiques en temps réel** avec graphiques
- **Newsletter management**
- **Upload d'images** avec validation

## 🛠 Technologies

### Frontend
- **HTML5** - Sémantique et moderne
- **CSS3** - Design responsive avec Bootstrap 5
- **JavaScript** - Interactivité et animations
- **jQuery** - Manipulation DOM et AJAX
- **Font Awesome 6** - Icônes professionnelles
- **AOS (Animate On Scroll)** - Animations fluides
- **Google Fonts (Inter)** - Typographie moderne

### Backend
- **PHP 8+** - Logique serveur
- **MySQL** - Base de données relationnelle
- **Architecture MVC** - Structure organisée
- **PDO** - Connexion sécurisée BDD
- **Sessions PHP** - Gestion authentification
- **JSON API** - Communication AJAX

### Outils & Librairies
- **Bootstrap 5** - Framework CSS responsive
- **Chart.js** - Graphiques statistiques
- **Google Maps API** - Cartes et localisation
- **Font Awesome** - Icônes vectorielles

## 🚀 Installation

### Prérequis

- **PHP 8.0+** avec extensions :
  - `pdo_mysql`
  - `mbstring`
  - `json`
  - `curl`
- **MySQL 5.7+** ou **MariaDB 10.2+**
- **Serveur web** (Apache, Nginx, ou WAMP/XAMPP pour développement)
- **Composer** (recommandé pour la gestion des dépendances)

### Étapes d'Installation

1. **Cloner le projet**
   ```bash
   git clone <repository-url>
   cd Enagnon
   ```

2. **Configurer la base de données**
   ```sql
   CREATE DATABASE ferme_enagnon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   
   Importer le fichier `database.sql` :
   ```bash
   mysql -u root -p ferme_enagnon < database.sql
   ```

3. **Configurer les paramètres**
   
   Éditer `config/config.php` et modifier :
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'ferme_enagnon');
   define('DB_USER', 'votre_utilisateur');
   define('DB_PASS', 'votre_mot_de_passe');
   
   define('FERME_TELEPHONE', '+229 XX XX XX XX');
   define('FERME_EMAIL', 'contact@enagnon.bj');
   define('FERME_WHATSAPP', '+229 XX XX XX XX');
   ```

4. **Configurer les permissions**
   ```bash
   chmod 755 assets/uploads/
   chmod 644 assets/uploads/*
   ```

5. **Accéder au site**
   - Frontend : `http://localhost/Enagnon/`
   - Admin : `http://localhost/Enagnon/admin/`

### Identifiants par Défaut

- **Email admin** : `admin@enagnon.bj`
- **Mot de passe** : `admin123`

> ⚠️ **Important** : Changez le mot de passe admin après la première connexion !

## 📁 Structure du Projet

```
Enagnon/
├── 📄 index.php                 # Routeur principal
├── 📄 database.sql              # Script SQL d'initialisation
├── 📄 README.md                  # Documentation
│
├── 📁 config/                   # Configuration
│   ├── config.php               # Paramètres globaux
│   └── database.php             # Connexion BDD
│
├── 📁 models/                   # Modèles MVC
│   ├── AdminModel.php           # Gestion admin
│   ├── FormationModel.php       # Formations et inscriptions
│   ├── ProduitModel.php         # Produits/Élevages
│   └── ContactModel.php         # Messages et contact
│
├── 📁 views/                    # Vues frontend
│   ├── includes/               # Header, footer
│   │   ├── header.php
│   │   └── footer.php
│   ├── accueil.php              # Page d'accueil
│   ├── a-propos.php             # Page à propos
│   ├── elevages.php             # Élevages et produits
│   ├── formations.php           # Formations
│   ├── partenariat.php          # Partenariats
│   ├── galerie.php              # Galerie
│   └── contact.php              # Contact
│
├── 📁 controllers/              # Contrôleurs AJAX
│   ├── contact.php              # Formulaire contact
│   ├── newsletter.php           # Newsletter
│   ├── inscription.php          # Inscriptions formations
│   └── partenariat.php          # Demandes partenariat
│
├── 📁 admin/                    # Administration
│   ├── index.php                # Connexion admin
│   ├── dashboard.php            # Tableau de bord
│   ├── messages.php             # Gestion messages
│   ├── formations.php           # Admin formations
│   ├── inscriptions.php         # Admin inscriptions
│   └── logout.php               # Déconnexion
│
└── 📁 assets/                   # Ressources
    ├── css/
    │   └── style.css             # Styles personnalisés
    ├── js/
    ├── images/
    └── uploads/                 # Uploads images
```

## 🔐 Administration

### Accès au Dashboard

1. **Connexion** : `http://localhost/Enagnon/admin/`
2. **Identifiants** : `admin@enagnon.bj` / `admin123`
3. **Fonctionnalités** :
   - 📊 Statistiques en temps réel
   - 📧 Gestion des messages
   - 🎓 Administration des formations
   - 👥 Suivi des inscriptions
   - 🤝 Gestion des partenariats
   - 📸 Gestion de la galerie
   - 📰 Newsletter management

### Sécurité

- 🔒 **Sessions sécurisées** avec timeout
- 🛡️ **Validation des entrées** contre XSS/SQL Injection
- 🔐 **Hashage des mots de passe** (bcrypt)
- 📝 **Logging des erreurs** en mode debug
- 🚫 **Protection CSRF** sur formulaires

## 📊 Base de Données

### Tables Principales

| Table | Description |
|-------|-------------|
| `admins` | Utilisateurs administrateurs |
| `formations` | Formations proposées |
| `inscriptions` | Inscriptions aux formations |
| `partenariats` | Demandes de partenariat |
| `messages` | Messages de contact |
| `produits` | Produits/Élevages |
| `galerie` | Photos et vidéos |
| `newsletter` | Abonnés newsletter |
| `temoignages` | Témoignages clients |
| `statistiques` | Données statistiques |

## 🚀 Déploiement

### Production

1. **Serveur requis** :
   - PHP 8.0+ avec extensions
   - MySQL 5.7+
   - SSL/TLS configuré
   - Domaine configuré

2. **Optimisations** :
   - Compression GZIP activée
   - Cache navigateur configuré
   - Images optimisées
   - Minification CSS/JS

3. **Sécurité** :
   - HTTPS obligatoire
   - Fail2ban configuré
   - Mises à jour régulières
   - Backup automatique

### Hébergement Recommandé

- **Mutualisé** : Pour petites/familles
- **VPS** : Pour sites à trafic moyen
- **Dédié** : Pour sites à fort trafic

## 📞 Support

### Documentation

- 📖 **README** : Documentation complète
- 📝 **Commentaires** : Code documenté
- 🔧 **Config** : Paramètres expliqués

### Assistance

Pour toute question ou problème technique :

📧 **Email** : `support@enagnon.bj`  
📱 **WhatsApp** : `+229 XX XX XX XX`  
🌐 **Site web** : `https://enagnon.bj`

### Maintenance

- 🔄 **Mises à jour** régulières
- 📊 **Monitoring** performance
- 🛡️ **Sécurité** renforcée
- 📈 **Évolution** continue

## 🎯 Roadmap

### Version 2.0 (Prévue)
- 📱 **Application mobile** native
- 🤖 **Chatbot** intelligent
- 💳 **Paiement en ligne** intégré
- 📊 **Analytics** avancés
- 🌍 **Multilingue** (FR/EN)

### Fonctionnalités Futures
- 🔄 **Synchronisation** cloud
- 📦 **Gestion stocks** automatique
- 🎓 **E-learning** avancé
- 🤝 **Place de marché** intégrée

## 📝 License

Ce projet est sous license **propriétaire** - © 2026 Ferme ENAGNON.

---

**Développé avec ❤️ par l'équipe ENAGNON Tech**

*Pour une agriculture moderne et durable au Bénin* 🌿
