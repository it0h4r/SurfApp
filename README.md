# 🏄‍♂️ Taghazout Surf Expo - Système de Gestion

## 📋 Description du Projet

Application web complète pour la gestion d'une école de surf utilisant l'architecture MVC (Model-View-Controller) et la Programmation Orientée Objet (POO).

### Fonctionnalités Principales

#### 👨‍💼 Espace Gérant (Admin)
- ✅ **US1** : Tableau de bord avec statistiques (élèves, cours, taux de remplissage)
- ✅ **US2** : Création et gestion des sessions de surf
- ✅ **US3** : Modification du niveau des élèves (Débutant, Intermédiaire, Avancé)
- ✅ Inscription d'élèves aux cours
- ✅ Gestion des paiements
- ✅ **BONUS** : Statistiques avancées (moyenne d'élèves par cours)

#### 🏄 Espace Surfeur (Client)
- ✅ **US4** : Auto-inscription avec profil personnalisé
- ✅ **US5** : Consultation de l'agenda personnel et statut de paiement

---

## 🏗️ Architecture Technique

### Structure MVC Complète
```
taghazout-surf-expo/
├── index.php                    # Router principal (point d'entrée unique)
├── config/
│   └── Database.php            # Gestion de la connexion PDO
├── app/
│   ├── models/                 # Modèles (logique de données)
│   │   ├── User.php
│   │   ├── Student.php
│   │   ├── Lesson.php
│   │   └── Enrollment.php
│   ├── views/                  # Vues (interface utilisateur)
│   │   ├── auth/
│   │   │   ├── login.php
│   │   │   └── register.php
│   │   ├── admin/
│   │   │   ├── dashboard.php
│   │   │   ├── lessons.php
│   │   │   └── lesson_details.php
│   │   ├── student/
│   │   │   └── dashboard.php
│   │   └── partials/
│   │       ├── admin_nav.php
│   │       └── student_nav.php
│   └── controllers/            # Contrôleurs (logique métier)
│       ├── AuthController.php
│       ├── AdminController.php
│       └── StudentController.php
├── public/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── main.js
└── database/
    └── init.sql                # Script d'initialisation
```

### Base de Données Normalisée (3NF)
- **users** : Comptes utilisateurs (admin/student)
- **students** : Profils détaillés des surfeurs
- **lessons** : Sessions de surf
- **enrollments** : Table de liaison (inscriptions avec paiements)

### Sécurité Implémentée
- ✅ PDO avec Prepared Statements (protection contre injection SQL)
- ✅ Hachage des mots de passe (password_hash avec BCRYPT)
- ✅ Validation stricte des formulaires (htmlspecialchars, filter_var)
- ✅ Gestion de sessions sécurisée
- ✅ Contrôle d'accès par rôle (admin/student)

---

## 🚀 Installation

### Prérequis
- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache/Nginx) ou XAMPP/WAMP/MAMP

### Étapes d'Installation

#### 1. Extraire le projet
```bash
# Décompresser le fichier ZIP dans le dossier de votre serveur web
# Exemple pour XAMPP : C:/xampp/htdocs/
# Exemple pour WAMP : C:/wamp64/www/
```

#### 2. Configurer la base de données

##### Option A : Via phpMyAdmin
1. Ouvrir phpMyAdmin (http://localhost/phpmyadmin)
2. Créer une nouvelle base de données nommée `taghazout_surf`
3. Importer le fichier `database/init.sql`

##### Option B : Via ligne de commande
```bash
mysql -u root -p
source /chemin/vers/database/init.sql
```

#### 3. Configurer la connexion (si nécessaire)

Modifier `config/Database.php` si vos paramètres diffèrent :
```php
private $host = 'localhost';
private $dbName = 'taghazout_surf';
private $username = 'root';
private $password = '';  // Votre mot de passe MySQL
```

#### 4. Accéder à l'application
```
http://localhost/taghazout-surf-expo/
```

---

## 👤 Comptes de Démonstration

### Compte Administrateur
- **Email** : `admin@taghazout.com`
- **Mot de passe** : `admin123`

### Compte Surfeur
- **Email** : `john@surf.com`
- **Mot de passe** : `admin123`

---

## 📖 Guide d'Utilisation

### Pour les Gérants

1. **Connexion**
   - Accéder à la page de connexion
   - Utiliser les identifiants admin

2. **Créer une session de surf**
   - Aller dans "Cours" → "Créer une nouvelle session"
   - Remplir : Titre, Coach, Date, Heure, Max élèves
   - Cliquer sur "Créer le cours"

3. **Inscrire un élève**
   - Cliquer sur "Détails" d'un cours
   - Sélectionner un élève dans la liste
   - Cliquer sur "Inscrire"

4. **Modifier le niveau d'un élève**
   - Sur le dashboard, utiliser le menu déroulant dans la colonne "Action"
   - Sélectionner le nouveau niveau (changement automatique)

5. **Gérer les paiements**
   - Dans les détails d'un cours, modifier le statut "Payé/En attente"

### Pour les Surfeurs

1. **Créer un compte**
   - Cliquer sur "S'inscrire"
   - Remplir le formulaire (Nom, Email, Pays, Niveau)
   - Cliquer sur "Créer mon compte"

2. **Consulter ses cours**
   - Se connecter avec son email/mot de passe
   - Voir la liste de ses cours à venir
   - Vérifier le statut de paiement

---

## 🔧 Technologies Utilisées

### Backend
- **PHP 7.4+** : Langage principal
- **MySQL** : Base de données relationnelle
- **PDO** : Couche d'abstraction pour la base de données

### Frontend
- **HTML5** : Structure sémantique
- **CSS3** : Design responsive et moderne
- **JavaScript** : Interactions dynamiques

### Patterns & Architecture
- **MVC** : Séparation claire des responsabilités
- **POO** : Classes avec encapsulation stricte (private/public)
- **Router** : Point d'entrée unique (index.php)
- **Singleton** : Pattern pour la connexion DB

---

## 📊 Fonctionnalités Bonus Implémentées

1. ✅ **Router MVC** : Point d'entrée unique avec système de routage
2. ✅ **Statistiques avancées** : Taux de remplissage moyen des cours
3. ✅ **Interface moderne** : Design responsive avec gradient
4. ✅ **Gestion complète des paiements** : Statut modifiable
5. ✅ **Validation en temps réel** : JavaScript pour UX améliorée
6. ✅ **Alerts auto-dismiss** : Notifications qui disparaissent automatiquement

---

## 🎨 Captures d'Écran Fonctionnelles

### Espace Admin
- Dashboard avec statistiques en temps réel
- Gestion complète des cours et inscriptions
- Modification du niveau des élèves en un clic

### Espace Surfeur
- Profil personnalisé avec badge de niveau
- Liste des cours à venir
- Indicateurs visuels du statut de paiement

---

## 🔒 Sécurité

- Toutes les entrées utilisateur sont validées et nettoyées
- Les mots de passe sont hachés avec BCRYPT (coût de 10)
- Protection contre les injections SQL via PDO
- Sessions sécurisées avec vérification de rôle
- Protection CSRF possible (à activer si nécessaire)

---

## 📝 Code Quality

### Clean Code Appliqué
- Nommage explicite des variables et fonctions
- Commentaires PHPDoc pour toutes les méthodes
- Séparation stricte des responsabilités
- Pas de code dupliqué (DRY principle)
- Indentation et formatage cohérents

### Standards PHP
- PSR-1 : Nommage des classes et méthodes
- PSR-4 : Autoloading (manuel via require_once)
- Gestion des erreurs avec try-catch

---

## 🐛 Dépannage

### Erreur de connexion à la base de données
- Vérifier que MySQL est démarré
- Vérifier les identifiants dans `config/Database.php`
- S'assurer que la base `taghazout_surf` existe

### Page blanche
- Activer l'affichage des erreurs PHP :
  ```php
  ini_set('display_errors', 1);
  error_reporting(E_ALL);
  ```

### Sessions ne fonctionnent pas
- Vérifier que `session_start()` est appelé
- Vérifier les permissions du dossier de session PHP

---

## 📧 Support

Pour toute question ou problème :
- Vérifier la documentation ci-dessus
- Consulter les commentaires dans le code source
- Analyser les messages d'erreur dans les alerts

---

## 📜 Licence

Ce projet est développé dans un cadre éducatif pour **PixelCraft Agency**.

---

## 🎓 Concepts Pédagogiques Couverts

1. **Architecture MVC** : Séparation Model-View-Controller
2. **POO** : Classes, encapsulation, héritage, polymorphisme
3. **Base de données** : Normalisation, relations, clés étrangères
4. **Sécurité web** : PDO, hachage, validation, sessions
5. **Design patterns** : Singleton, Router
6. **UX/UI** : Interface responsive et intuitive

---

**Développé avec ❤️ pour Taghazout Surf Expo**
