# 🎁 DonConnect - Plateforme Communautaire de Dons

## Stack Technique
- **Backend** : Laravel 10 (PHP 8.1+)
- **Base de données** : MySQL 8
- **Cartes** : Leaflet.js + OpenStreetMap
- **Frontend** : Bootstrap 5 + Chart.js

---

## 🚀 Installation Complète

### 1. Prérequis
```
PHP >= 8.1
Composer
MySQL 8
```

### 2. Installer les dépendances
```bash
cd donconnect
composer install
```

### 3. Configuration
```bash
cp .env.example .env
php artisan key:generate
```

Modifiez `.env` :
```env
DB_DATABASE=donconnect
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

### 4. Créer la base de données MySQL
```sql
CREATE DATABASE donconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Migrations + données de démo
```bash
php artisan migrate --seed
```

### 6. Lien de stockage
```bash
php artisan storage:link
```

### 7. Lancer
```bash
php artisan serve
```

🌐 http://localhost:8000

---

## 🔑 Comptes de Démonstration

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| **Admin** | admin@donconnect.com | password |
| **Étudiant** | etudiant@donconnect.com | password |
| **Étudiant 2** | sarra@donconnect.com | password |

---

## 📋 Fonctionnalités

### Admin
- Dashboard avec statistiques
- Gérer utilisateurs (activer/désactiver/supprimer)
- Valider ou rejeter les dons
- Répondre aux réclamations
- Graphiques (Chart.js)

### Étudiant
- Publier/modifier/supprimer des dons
- Sélectionner une position sur la carte Leaflet
- Gérer les réservations reçues (accepter/refuser)
- Faire des réclamations
- Modifier son profil

### Visiteur
- Parcourir les dons disponibles
- Voir la carte interactive Leaflet
- S'inscrire

---

## 🗂 Structure
```
app/
  Http/Controllers/
    AuthController.php
    AdminController.php
    EtudiantController.php
    DonController.php
  Http/Middleware/
    RoleMiddleware.php
    (+ tous les middleware Laravel standards)
  Models/
    User.php, Don.php, Reservation.php, Reclamation.php
  Providers/
    AuthServiceProvider.php (avec DonPolicy)
    RouteServiceProvider.php
database/
  migrations/          4 tables
  seeders/             Données de démo
resources/views/
  layouts/             app.blade.php, admin.blade.php
  auth/                login, register
  visiteur/            index, show, carte
  admin/               dashboard, utilisateurs, dons, reclamations, statistiques
  etudiant/            dashboard, profil, mes-dons, creer-don, edit-don,
                       reservations, reclamations, creer-reclamation
routes/
  web.php              Toutes les routes (public, admin, etudiant)
```

---

## ⚙️ Commandes utiles
```bash
# Réinitialiser complètement
php artisan migrate:fresh --seed

# Vider les caches
php artisan cache:clear && php artisan config:clear && php artisan view:clear

# Relancer
php artisan serve
```
