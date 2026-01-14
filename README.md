# 💼 Application de Gestion de Prêts Employés

> Application web professionnelle complète pour la gestion des prêts et remboursements des employés, développée avec Laravel 10+, Blade et Tailwind CSS.

![Version](https://img.shields.io/badge/version-2.0-blue.svg)
![Laravel](https://img.shields.io/badge/Laravel-10%2B-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-purple.svg)
![License](https://img.shields.io/badge/license-MIT-green.svg)

---

## 📋 Table des matières

1. [Vue d'ensemble](#-vue-densemble)
2. [Fonctionnalités](#-fonctionnalités)
3. [Architecture](#-architecture)
4. [Prérequis](#-prérequis)
5. [Installation](#-installation)
6. [Configuration](#-configuration)
7. [Utilisation](#-utilisation)
8. [Gestion des paiements](#-gestion-des-paiements)
9. [Automatisation](#-automatisation)
10. [API et Extensions](#-api-et-extensions)
11. [Sécurité](#-sécurité)
12. [Déploiement](#-déploiement)
13. [Dépannage](#-dépannage)

---

## 🎯 Vue d'ensemble

Cette application offre une solution complète pour gérer le cycle de vie des prêts employés, de la demande initiale jusqu'au remboursement complet.

### Problème résolu

Les entreprises ont besoin de :
- ✅ Automatiser les demandes de prêts
- ✅ Valider l'éligibilité automatiquement
- ✅ Suivre les remboursements mensuels
- ✅ Gérer les retards et cas exceptionnels
- ✅ Générer des rapports pour la comptabilité

### Solution apportée

Application web centralisée avec :
- Interface employé pour soumettre et suivre les demandes
- Interface RH/Finance pour approuver et gérer les prêts
- Système automatisé de calcul d'éligibilité
- Gestion manuelle et automatique des remboursements
- Notifications en temps réel
- Exports comptables

---

## ✨ Fonctionnalités

### 👤 Pour les Employés

#### 1. Authentification sécurisée
- Connexion par email/mot de passe
- Session persistante (Remember me)
- Protection CSRF

#### 2. Dashboard personnalisé
- **Éligibilité en temps réel**
  - Statut : Éligible / Non éligible
  - Montant maximum autorisé
  - Raisons de non-éligibilité si applicable
  
- **Prêt en cours**
  - Montant initial
  - Reste à payer
  - Mensualité
  - Barre de progression visuelle
  - Lien vers détails complets

- **Historique complet**
  - Toutes les demandes passées
  - Statuts : En attente, Approuvé, Rejeté, Complété
  - Dates et montants
  - Accès aux détails

#### 3. Demande de prêt
- **Formulaire intelligent**
  - Vérification d'éligibilité préalable
  - Montant limité au maximum autorisé
  - Durée de 3 à 24 mois (par incréments de 3)
  - Motif obligatoire (10-500 caractères)
  
- **Aperçu en temps réel**
  - Calcul automatique de la mensualité
  - Mise à jour dynamique lors de la saisie

- **Validation robuste**
  - Côté client (JavaScript)
  - Côté serveur (Laravel)

#### 4. Suivi détaillé
- **Vue détaillée de chaque prêt**
  - Informations complètes
  - Plan de remboursement
  - Statut de chaque échéance
  - Progression visuelle
  - Historique de traitement

- **Notifications**
  - Changement de statut
  - Paiement enregistré
  - Information complémentaire demandée

### 👔 Pour les RH/Finance

#### 1. Dashboard RH
- **Statistiques en temps réel**
  - Demandes en attente
  - Prêts approuvés aujourd'hui
  - Total décaissé
  - Prêts actifs
  
- **Vue d'ensemble**
  - Liste des demandes en attente
  - Informations employé
  - Actions rapides

#### 2. Gestion des demandes
- **Examen complet**
  - Détails de la demande
  - Informations employé
  - Ancienneté et salaire
  - Montant maximum autorisé
  - Motif détaillé

- **Actions disponibles**
  - **Approuver** → Génère le plan de remboursement automatiquement
  - **Rejeter** → Avec motif obligatoire
  - **Demander info** → Message personnalisé à l'employé

#### 3. Gestion des prêts
- **Liste complète**
  - Tous les prêts (tous statuts)
  - Filtres multiples :
    - Par statut
    - Par employé (recherche)
  - Pagination
  
- **Informations détaillées**
  - Employé et département
  - Montants et durées
  - Progression du remboursement
  - Historique complet

#### 4. 🆕 Gestion des Remboursements

##### Interface de remboursements (`/hr/repayments`)

**Dashboard avec statistiques**
- Échéances en attente ce mois
- Échéances en retard
- Montant total en attente
- Paiements effectués ce mois

**Tableau de gestion**
- Liste toutes les échéances
- Filtres :
  - Par statut (Pending, Paid, Overdue)
  - Par mois (Janvier à Décembre)
- Informations affichées :
  - Employé et département
  - Prêt associé (lien)
  - Date d'échéance
  - Montant
  - Statut avec badge coloré
  - Date de paiement si payé

**Actions disponibles**

1. **Marquer un paiement individuel**
   - Modal de confirmation
   - Montant affiché
   - Option de paiement partiel
   - Champ de note (optionnel)
   - Confirmation visuelle

2. **Traitement par lot (Bulk)**
   - Sélection multiple avec checkboxes
   - Bouton "Select all"
   - Action "Marquer sélectionnés comme payés"
   - Confirmation du nombre traité

3. **Annulation de paiement**
   - En cas d'erreur
   - Restaure le solde du prêt
   - Remet l'échéance en "pending"

4. **Export CSV**
   - Toutes les données du mois
   - Format comptable
   - Colonnes : ID, Employé, Département, Montants, Dates, Statuts

##### Vue des retards (`/hr/repayments/overdue`)

**Alerte visuelle**
- Nombre total d'échéances en retard
- Montant total en retard
- Fond rouge pour visibilité

**Informations détaillées**
- Employé complet (nom, email, département)
- Lien vers le prêt
- Calcul du retard (jours)
- Affichage relatif ("il y a 5 jours")
- Paiements partiels si existants

**Actions rapides**
- Marquer comme payé
- Voir le détail du prêt
- Paiement partiel possible

---

## 🏗️ Architecture

### Stack Technique

**Backend**
- Laravel 10+ (PHP 8.1+)
- Eloquent ORM
- Blade Templates
- Laravel Notifications
- Laravel Commands (Artisan)

**Frontend**
- Tailwind CSS 3.x (via CDN)
- Vanilla JavaScript
- Font Awesome 6.x (icônes)
- Design responsive

**Base de données**
- MySQL 5.7+ / PostgreSQL 12+
- 4 tables principales
- Relations Eloquent

### Structure des Modèles

```
User (Employé/RH)
├─ hasMany → Loan
├─ belongsTo → Department
└─ méthodes d'éligibilité

Loan (Prêt)
├─ belongsTo → User
├─ belongsTo → User (processedBy)
├─ hasMany → LoanRepayment
└─ méthodes de gestion

LoanRepayment (Échéance)
├─ belongsTo → Loan
└─ méthodes de paiement

Department
└─ hasMany → User
```

### Base de données

**Table: users**
```sql
id, name, email, password, department_id, role, 
hire_date, monthly_salary, is_active, remember_token, 
created_at, updated_at
```

**Table: departments**
```sql
id, name, created_at, updated_at
```

**Table: loans**
```sql
id, user_id, amount, reason, duration_months, status,
rejection_reason, additional_info, processed_by, 
processed_at, disbursement_date, monthly_payment,
remaining_balance, created_at, updated_at
```

**Table: loan_repayments**
```sql
id, loan_id, due_date, amount, paid_amount, status,
paid_date, created_at, updated_at
```

**Table: notifications**
```sql
id, type, notifiable_type, notifiable_id, data,
read_at, created_at, updated_at
```

---

## 📦 Prérequis

### Serveur
- PHP >= 8.1
- Extensions PHP :
  - BCMath
  - Ctype
  - JSON
  - Mbstring
  - OpenSSL
  - PDO
  - Tokenizer
  - XML

### Base de données
- MySQL 5.7+ **OU**
- PostgreSQL 12+ **OU**
- SQLite 3.8.8+

### Outils
- Composer 2.x
- Git (recommandé)
- Serveur web (Apache/Nginx/Built-in PHP)

### Optionnel (pour production)
- Redis (cache/sessions)
- Supervisor (queues)
- Node.js & npm (si compilation assets)

---

## 🚀 Installation

### Méthode 1 : Installation complète (Recommandée)

#### Étape 1 : Créer le projet Laravel

```bash
# Créer un nouveau projet Laravel
composer create-project laravel/laravel loan-management

# Accéder au dossier
cd loan-management
```

#### Étape 2 : Extraire les fichiers de l'application

1. Téléchargez `loan-management-complete.zip`
2. Extrayez le contenu
3. Copiez TOUS les dossiers dans votre projet Laravel :
   - `app/` (remplacer)
   - `database/` (remplacer)
   - `resources/` (remplacer)
   - `routes/` (remplacer)

#### Étape 3 : Configurer l'environnement

```bash
# Copier le fichier d'environnement
cp .env.example .env

# Générer la clé d'application
php artisan key:generate
```

Modifier le fichier `.env` :

```env
APP_NAME="Gestion des Prêts"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Base de données
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=loan_management
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe

# Mail (optionnel pour notifications email)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

#### Étape 4 : Créer la base de données

```bash
# MySQL
mysql -u root -p
CREATE DATABASE loan_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;

# OU PostgreSQL
psql -U postgres
CREATE DATABASE loan_management;
\q
```

#### Étape 5 : Installer les dépendances

```bash
# Dépendances PHP
composer install

# Créer le lien symbolique pour le stockage
php artisan storage:link
```

#### Étape 6 : Migrations et données

```bash
# Créer la table des notifications
php artisan notifications:table

# Exécuter toutes les migrations
php artisan migrate

# Peupler avec des données de test
php artisan db:seed
```

#### Étape 7 : Lancer l'application

```bash
# Démarrer le serveur de développement
php artisan serve
```

Accédez à : **http://localhost:8000**

### Méthode 2 : Installation rapide (5 minutes)

```bash
# 1. Créer le projet
composer create-project laravel/laravel loan-management && cd loan-management

# 2. Extraire le ZIP dans le projet (remplacer les fichiers)

# 3. Configurer
cp .env.example .env
php artisan key:generate

# 4. Modifier .env (base de données)

# 5. Créer la base de données
mysql -u root -p -e "CREATE DATABASE loan_management"

# 6. Installer et migrer
composer install
php artisan notifications:table
php artisan migrate --seed

# 7. Lancer
php artisan serve
```

---

## ⚙️ Configuration

### Configuration de base

**Fuseau horaire** (config/app.php)
```php
'timezone' => 'Africa/Douala', // Cameroun
'locale' => 'fr',
```

**Règles d'éligibilité** (app/Models/User.php)

Modifier la méthode `getMaxLoanAmount()` :

```php
public function getMaxLoanAmount(): float
{
    $anciennetyYears = $this->getAnciennetyInYears();
    
    // PERSONNALISER CES RÈGLES
    if ($anciennetyYears < 1) {
        return $this->monthly_salary * 2; // 2x le salaire
    } elseif ($anciennetyYears < 3) {
        return $this->monthly_salary * 4; // 4x le salaire
    } elseif ($anciennetyYears < 5) {
        return $this->monthly_salary * 6; // 6x le salaire
    }
    
    return $this->monthly_salary * 8; // 8x le salaire
}
```

Modifier la méthode `isEligibleForLoan()` :

```php
// Ancienneté minimale (en mois)
if ($this->getAnciennetyInMonths() < 6) {
    $errors[] = "Ancienneté minimale requise : 6 mois";
}
```

### Configuration des notifications

**Email** (.env)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre-mot-de-passe
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@votreentreprise.com"
MAIL_FROM_NAME="Gestion des Prêts"
```

**Database Notifications** (déjà configuré)
- Les notifications sont stockées dans la table `notifications`
- Affichées dans l'interface utilisateur

### Configuration des rôles

**Rôles disponibles** (colonne `role` dans `users`)
- `employee` - Employé standard
- `hr` - Ressources Humaines
- `finance` - Finance
- `admin` - Administrateur

**Ajouter un utilisateur RH/Admin**

```bash
php artisan tinker
```

```php
$user = User::find(1); // Remplacer par l'ID
$user->role = 'hr'; // ou 'admin'
$user->save();
```

---

## 📖 Utilisation

### Comptes de test

Après `php artisan db:seed`, vous avez :

#### Compte RH/Admin
```
Email: hr@example.com
Mot de passe: password
```

#### Comptes Employés
```
Email: jean@example.com
Mot de passe: password

Email: sophie@example.com
Mot de passe: password

Email: pierre@example.com
Mot de passe: password

Email: lucie@example.com
Mot de passe: password
```

### Workflow employé

#### 1. Connexion
```
1. Aller sur http://localhost:8000
2. Entrer email et mot de passe
3. Cocher "Se souvenir de moi" (optionnel)
4. Cliquer "Se connecter"
```

#### 2. Vérifier éligibilité
```
Dashboard → Section "Éligibilité au prêt"

✅ Si éligible :
   - Badge vert
   - Montant maximum affiché
   - Bouton "Nouvelle demande" visible

❌ Si non éligible :
   - Badge rouge
   - Raisons listées
   - Pas de bouton de demande
```

#### 3. Demander un prêt
```
1. Cliquer "Nouvelle demande"
2. Remplir le formulaire :
   - Montant (max affiché)
   - Durée (3 à 24 mois)
   - Motif (min 10 caractères)
3. Voir l'aperçu de la mensualité
4. Cliquer "Soumettre la demande"
5. Confirmation affichée
```

#### 4. Suivre la demande
```
Dashboard → Section "Historique"
- Statut en temps réel
- Cliquer sur "Détails" pour voir :
  - Informations complètes
  - Motif de rejet (si applicable)
  - Plan de remboursement (si approuvé)
```

### Workflow RH/Finance

#### 1. Accès au dashboard RH
```
Connexion avec compte hr@example.com
Menu → "Tableau de bord RH"
Vue d'ensemble :
- Statistiques
- Demandes en attente
```

#### 2. Examiner une demande
```
1. Cliquer "Examiner" sur une demande
2. Voir :
   - Informations employé
   - Détails de la demande
   - Éligibilité calculée
3. Décider :
   - Approuver
   - Rejeter (motif obligatoire)
   - Demander info (message personnalisé)
```

#### 3. Approuver un prêt
```
1. Vérifier toutes les infos
2. Cliquer "Approuver le prêt"
3. Confirmer
4. Système génère automatiquement :
   - Plan de remboursement
   - Échéances mensuelles
   - Change statut à "Décaissé"
5. Employé notifié
```

#### 4. Rejeter un prêt
```
1. Cliquer "Rejeter le prêt"
2. Modal s'ouvre
3. Saisir motif du rejet (obligatoire)
4. Confirmer
5. Employé notifié avec le motif
```

#### 5. Demander des informations
```
1. Cliquer "Demander des infos"
2. Modal s'ouvre
3. Saisir le message pour l'employé
4. Confirmer
5. Employé notifié
6. Statut passe à "Info demandée"
```

#### 6. Voir tous les prêts
```
Menu → "Tous les prêts"
- Liste complète
- Filtrer par statut
- Rechercher par employé
- Pagination
- Export possible
```

---

## 💰 Gestion des Paiements

### Interface de gestion (`/hr/repayments`)

#### Accès
```
Connexion RH → Menu "Remboursements"
```

#### Dashboard
```
Vue d'ensemble avec 4 statistiques :

📊 En attente ce mois
   - Nombre d'échéances non payées
   - Du mois en cours

⚠️ En retard
   - Échéances dont la date est dépassée
   - Nécessitent action rapide

💰 Montant en attente
   - Total des paiements attendus
   - Du mois en cours

✅ Payés ce mois
   - Nombre de paiements enregistrés
   - Du mois en cours
```

#### Filtres
```
Par statut :
- Tous les statuts
- En attente
- Payé
- En retard

Par mois :
- Janvier à Décembre
- Par défaut : mois en cours

Boutons :
- "Filtrer" → Appliquer
- "Réinitialiser" → Retour aux défauts
```

#### Actions individuelles

**1. Marquer un paiement**
```
1. Trouver l'échéance dans la liste
2. Cliquer "Marquer payé"
3. Modal s'ouvre :
   - Montant de l'échéance affiché
   - Champ "Montant payé" (optionnel)
   - Champ "Note" (optionnel)
4. Options :
   a) Paiement complet → Laisser vide
   b) Paiement partiel → Saisir montant
5. Cliquer "Confirmer le paiement"
6. Système :
   - Marque comme payé
   - Met à jour le solde du prêt
   - Marque prêt "Complété" si terminé
   - Notifie l'employé
```

**Exemple - Paiement complet :**
```
Échéance : 100,000 FCFA
Montant payé : [vide]
Note : [vide]

→ Résultat :
- Échéance : Statut "Payé"
- Montant payé : 100,000 FCFA
- Date paiement : Aujourd'hui
- Solde prêt : -100,000 FCFA
```

**Exemple - Paiement partiel :**
```
Échéance : 100,000 FCFA
Montant payé : 50,000
Note : "Paiement partiel - accord du 15/01"

→ Résultat :
- Échéance : Reste "En attente"
- Montant payé : 50,000 FCFA
- Solde prêt : -50,000 FCFA
- Reste à payer : 50,000 FCFA
```

**2. Annuler un paiement**
```
Si erreur de saisie :
1. Trouver le paiement (statut "Payé")
2. Cliquer "Annuler"
3. Confirmer
4. Système :
   - Remet en "En attente"
   - Restaure le solde du prêt
   - Remet prêt en "Décaissé" si était "Complété"
```

#### Actions par lot (Bulk)

```
Traiter plusieurs paiements en une fois :

1. Cocher les cases des échéances à traiter
2. OU cliquer "Select all" (en-tête du tableau)
3. Cliquer "Marquer sélectionnés comme payés"
4. Système traite tous les paiements cochés
5. Message : "X paiement(s) enregistré(s)"
6. Tous les employés notifiés

💡 Cas d'usage :
- Fin de mois : traiter toutes les échéances
- Après vérification des fiches de paie
- Validation groupe par groupe
```

#### Export CSV

```
1. En haut à droite → "Exporter CSV"
2. Télécharge fichier : remboursements_YYYY_MM.csv
3. Contenu :
   - ID échéance
   - Employé (nom, département)
   - Prêt ID
   - Date échéance
   - Montant
   - Montant payé
   - Statut
   - Date paiement

💡 Utilité :
- Rapports mensuels
- Comptabilité
- Audit
- Réconciliation bancaire
```

### Vue des retards (`/hr/repayments/overdue`)

#### Accès
```
Menu "Remboursements" → Lien "En retard"
OU
URL directe : /hr/repayments/overdue
```

#### Affichage
```
🚨 Alerte visuelle :
- Fond rouge clair
- Nombre total d'échéances
- Montant total en retard

📋 Tableau détaillé :
- Employé (nom, email, département)
- Prêt associé (lien)
- Date d'échéance
- Temps de retard ("il y a X jours")
- Nombre de jours
- Montant
- Actions rapides

💡 Fond de ligne rouge pour visibilité
```

#### Actions disponibles
```
Pour chaque échéance en retard :

1. "Marquer payé"
   → Même modal que vue principale
   → Paiement complet ou partiel

2. "Voir prêt"
   → Détail complet du prêt
   → Contexte employé
   → Historique

💡 Traiter rapidement les retards
💡 Contacter les employés si nécessaire
```

---

## 🤖 Automatisation

### Commande Artisan : Traitement automatique des paiements

#### Vue d'ensemble
```
Commande : php artisan loans:process-payments
Emplacement : app/Console/Commands/ProcessMonthlyLoanPayments.php
But : Traiter automatiquement les échéances mensuelles
```

#### Utilisation

**1. Mode simulation (dry-run)**
```bash
php artisan loans:process-payments --dry-run
```

**Ce que ça fait :**
- ✅ Récupère toutes les échéances du jour
- ✅ Vérifie l'éligibilité (employé actif, salaire)
- ✅ Affiche ce qui serait traité
- ❌ N'enregistre AUCUN paiement
- 📊 Affiche le résumé

**Résumé affiché :**
```
=== Traitement des paiements pour le 31/01/2024 ===
MODE SIMULATION - Aucun paiement ne sera enregistré
Échéances trouvées : 45

[Barre de progression]

=== RÉSUMÉ ===
+------------------+-------+
| Statistique      | Valeur|
+------------------+-------+
| Total échéances  | 45    |
| ✅ Traités       | 42    |
| ❌ Échecs        | 3     |
| 💰 Montant total | 4,200,000 FCFA |
+------------------+-------+

⚠️ SIMULATION UNIQUEMENT - Aucun paiement n'a été enregistré
Mise à jour des statuts en retard...
3 échéance(s) marquée(s) comme en retard
```

**2. Traitement réel**
```bash
php artisan loans:process-payments
```

**Ce que ça fait :**
- ✅ Récupère toutes les échéances du jour
- ✅ Vérifie l'éligibilité
- ✅ Marque comme payé via `markAsPaid()`
- ✅ Met à jour les soldes des prêts
- ✅ Marque prêts "Complétés" si terminés
- ✅ Enregistre des logs détaillés
- ✅ Notifie les employés
- ✅ Met à jour les retards
- 📊 Affiche le résumé

**3. Date spécifique**
```bash
php artisan loans:process-payments --date=2024-01-31
```

**Utilité :**
- Traiter rétroactivement
- Rattraper des jours manqués
- Tester avec dates passées

#### Fonctionnement détaillé

**Étape 1 : Récupération**
```
SELECT * FROM loan_repayments 
WHERE status = 'pending' 
AND due_date <= 'date_traitement'
```

**Étape 2 : Vérifications (pour chaque échéance)**
```
✅ Employé actif ?
   → Si non : Skip + Log "Compte inactif"

✅ Salaire suffisant ?
   → Si non : Skip + Log "Salaire insuffisant"

✅ Prêt valide ?
   → Vérifie que le prêt existe et est actif
```

**Étape 3 : Traitement**
```
Pour chaque échéance validée :

1. Début transaction
2. Appel $repayment->markAsPaid()
   → Marque comme payé
   → Met à jour solde prêt
   → Marque prêt "Complété" si terminé
3. Log dans storage/logs/laravel.log
4. Commit transaction
5. Notification employé

En cas d'erreur :
- Rollback transaction
- Log erreur
- Continue avec suivant
```

**Étape 4 : Mise à jour des retards**
```
UPDATE loan_repayments 
SET status = 'overdue' 
WHERE status = 'pending' 
AND due_date < NOW()
```

**Étape 5 : Résumé**
```
Affichage :
- Total traité
- Succès
- Échecs
- Montant total
- Nombre de retards mis à jour
```

#### Planification automatique

**Configuration** (app/Console/Kernel.php)

```php
protected function schedule(Schedule $schedule)
{
    // Option 1 : Tous les jours à 3h du matin
    $schedule->command('loans:process-payments')
             ->dailyAt('03:00')
             ->emailOutputOnFailure('finance@example.com');
    
    // Option 2 : Dernier jour du mois
    $schedule->command('loans:process-payments')
             ->monthlyOn(28, '03:00') // 28 pour gérer février
             ->emailOutputOnFailure('finance@example.com');
    
    // Option 3 : Premier jour du mois (pour mois précédent)
    $schedule->command('loans:process-payments')
             ->monthlyOn(1, '03:00')
             ->emailOutputOnFailure('finance@example.com');
}
```

**Activation du cron**

```bash
# Éditer crontab
crontab -e

# Ajouter cette ligne
* * * * * cd /chemin/vers/loan-management && php artisan schedule:run >> /dev/null 2>&1
```

**Vérification**
```bash
# Voir les tâches planifiées
php artisan schedule:list

# Tester manuellement
php artisan schedule:run
```

#### Logs et monitoring

**Logs d'application** (storage/logs/laravel.log)
```
[2024-01-31 03:00:15] local.INFO: Paiement automatique traité {
    "repayment_id": 123,
    "user_id": 45,
    "amount": 100000,
    "date": "2024-01-31",
    "processed_by": "SYSTEM"
}
```

**Monitoring recommandé**
```bash
# Installer Laravel Telescope (optionnel)
composer require laravel/telescope
php artisan telescope:install
php artisan migrate

# Accès : http://localhost:8000/telescope
```

#### Cas d'usage et exemples

**Cas 1 : Première utilisation**
```bash
# Toujours commencer par simulation
php artisan loans:process-payments --dry-run

# Vérifier le résumé
# Si OK :
php artisan loans:process-payments
```

**Cas 2 : Fin de mois standard**
```bash
# Le 28 ou 29 du mois
php artisan loans:process-payments

# Vérifier dans l'interface web
# Menu Remboursements → Filtre "Payé"

# Exporter pour compta
# Bouton "Exporter CSV"
```

**Cas 3 : Rattrapage**
```bash
# Oublié de traiter le 30/01
php artisan loans:process-payments --date=2024-01-30

# Puis traiter aujourd'hui
php artisan loans:process-payments
```

**Cas 4 : Debugging**
```bash
# Mode verbose (plus de détails)
php artisan loans:process-payments -v

# Ou très verbose
php artisan loans:process-payments -vv
```

#### Notification email (optionnel)

**Configuration** (.env)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre-app-password
MAIL_ENCRYPTION=tls
```

**Email automatique en cas d'échec**
```php
// Dans Kernel.php, déjà configuré :
->emailOutputOnFailure('finance@example.com')
```

#### Bonnes pratiques

✅ **À faire**
```
1. Toujours tester en --dry-run d'abord
2. Vérifier les logs après chaque exécution
3. Configurer l'email d'alerte
4. Exécuter à heure fixe (ex: 3h du matin)
5. Vérifier manuellement le premier mois
6. Garder un backup de la base avant première exec
```

❌ **À éviter**
```
1. Exécuter sans --dry-run la première fois
2. Ignorer les échecs dans le résumé
3. Ne pas vérifier les logs
4. Exécuter en heures de bureau (charge serveur)
```

---

## 🔌 API et Extensions

### Extensions possibles

#### 1. Pénalités de retard

**Ajouter dans LoanRepayment.php**

```php
public function calculateLateFee(): float
{
    if (!$this->isOverdue()) {
        return 0;
    }
    
    $daysLate = now()->diffInDays($this->due_date);
    $dailyFee = 500; // 500 FCFA par jour
    $maxFee = $this->amount * 0.05; // Max 5% du montant
    
    return min($daysLate * $dailyFee, $maxFee);
}

public function getTotalDue(): float
{
    return $this->amount + $this->calculateLateFee();
}
```

**Migration pour ajouter colonne**
```bash
php artisan make:migration add_late_fee_to_loan_repayments
```

```php
Schema::table('loan_repayments', function (Blueprint $table) {
    $table->decimal('late_fee', 10, 2)->default(0)->after('amount');
});
```

#### 2. Rappels automatiques

**Créer notification**
```bash
php artisan make:notification PaymentReminderNotification
```

**Créer commande**
```bash
php artisan make:command SendPaymentReminders
```

```php
public function handle()
{
    $upcoming = LoanRepayment::upcoming(3)->get(); // 3 jours avant
    
    foreach ($upcoming as $repayment) {
        $repayment->loan->user->notify(
            new PaymentReminderNotification($repayment)
        );
    }
    
    $this->info('Rappels envoyés : ' . $upcoming->count());
}
```

**Planifier**
```php
$schedule->command('loans:send-reminders')
         ->dailyAt('09:00');
```

#### 3. Historique des paiements partiels

**Migration**
```bash
php artisan make:migration create_repayment_payments_table
```

```php
Schema::create('repayment_payments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('loan_repayment_id')->constrained()->onDelete('cascade');
    $table->decimal('amount', 10, 2);
    $table->date('payment_date');
    $table->string('payment_method')->nullable();
    $table->text('note')->nullable();
    $table->foreignId('recorded_by')->constrained('users');
    $table->timestamps();
});
```

**Modèle**
```php
class RepaymentPayment extends Model
{
    public function repayment()
    {
        return $this->belongsTo(LoanRepayment::class, 'loan_repayment_id');
    }
}
```

#### 4. API REST (pour applications mobiles)

**Installation Sanctum**
```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

**Routes API** (routes/api.php)
```php
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/loans', [Api\LoanController::class, 'index']);
    Route::post('/loans', [Api\LoanController::class, 'store']);
    Route::get('/loans/{loan}', [Api\LoanController::class, 'show']);
    Route::get('/repayments', [Api\RepaymentController::class, 'index']);
});
```

#### 5. Export Excel (au lieu de CSV)

**Installation**
```bash
composer require maatwebsite/excel
```

**Export class**
```php
use Maatwebsite\Excel\Concerns\FromCollection;

class RepaymentsExport implements FromCollection
{
    public function collection()
    {
        return LoanRepayment::with('loan.user')
            ->whereMonth('due_date', now()->month)
            ->get();
    }
}
```

**Controller**
```php
use Maatwebsite\Excel\Facades\Excel;

public function exportExcel()
{
    return Excel::download(new RepaymentsExport, 'remboursements.xlsx');
}
```

---

## 🔒 Sécurité

### Authentification

**Laravel breeze (déjà intégré)**
- Hachage bcrypt des mots de passe
- Protection CSRF sur tous les formulaires
- Validation des sessions
- Rate limiting sur login

### Autorisation

**Policies (app/Policies/LoanPolicy.php)**

```php
// Seul l'employé ou RH peut voir un prêt
public function view(User $user, Loan $loan): bool
{
    return $user->id === $loan->user_id || $user->isHR();
}

// Seuls RH peuvent traiter
public function process(User $user): bool
{
    return $user->isHR();
}
```

**Middleware**
```php
// Dans routes/web.php
Route::middleware(['auth', 'can:process,App\Models\Loan'])
```

### Protection des données

**Validation**
- Toutes les entrées validées côté serveur
- Types vérifiés (numeric, email, date)
- Longueurs limitées

**SQL Injection**
- Eloquent ORM (requêtes préparées)
- Jamais de SQL brut avec données utilisateur

**XSS (Cross-Site Scripting)**
- Blade échappe automatiquement : `{{ $variable }}`
- HTML brut seulement si nécessaire : `{!! $html !!}`

### Bonnes pratiques

```php
// ✅ BON
$loan = Loan::find($id);

// ❌ MAUVAIS
$loan = DB::select("SELECT * FROM loans WHERE id = $id");

// ✅ BON - Validation
$validated = $request->validate([
    'amount' => 'required|numeric|min:100',
]);

// ❌ MAUVAIS - Pas de validation
$amount = $request->amount;
```

### En production

**Variables d'environnement**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com
```

**HTTPS**
```php
// Dans AppServiceProvider
if ($this->app->environment('production')) {
    \URL::forceScheme('https');
}
```

**Rate Limiting**
```php
// Dans RouteServiceProvider
RateLimiter::for('api', function (Request $request) {
    return Limit::perMinute(60);
});
```

---

## 🚀 Déploiement

### Préparation

**1. Optimisations**
```bash
# Cacher les configurations
php artisan config:cache

# Cacher les routes
php artisan route:cache

# Cacher les vues
php artisan view:cache

# Optimiser l'autoloader
composer install --optimize-autoloader --no-dev
```

**2. Variables d'environnement**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com
DB_CONNECTION=mysql
DB_HOST=votre-serveur-db
# ... autres configs production
```

### Serveur partagé (cPanel)

**1. Préparer les fichiers**
```bash
# Localement
composer install --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Créer archive
tar -czf loan-management.tar.gz *
```

**2. Upload**
- Connectez-vous à cPanel
- File Manager → `public_html` (ou sous-dossier)
- Upload `loan-management.tar.gz`
- Extraire l'archive

**3. Configuration**
- Renommer `.env.example` en `.env`
- Éditer `.env` (base de données, etc.)
- Permissions :
  ```
  chmod -R 755 storage bootstrap/cache
  ```

**4. Base de données**
- Créer DB via phpMyAdmin
- Importer ou migrer :
  ```bash
  php artisan migrate --force
  ```

**5. Document root**
- Pointer vers `/public_html/loan-management/public`
- Via cPanel → "Domains"

### VPS (Ubuntu/Debian)

**1. Installation serveur**
```bash
# Mettre à jour
sudo apt update && sudo apt upgrade -y

# Installer prérequis
sudo apt install -y php8.1 php8.1-fpm php8.1-mysql php8.1-mbstring \
    php8.1-xml php8.1-bcmath php8.1-curl nginx mysql-server

# Installer Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

**2. Cloner le projet**
```bash
cd /var/www
sudo git clone votre-repo loan-management
cd loan-management
```

**3. Permissions**
```bash
sudo chown -R www-data:www-data /var/www/loan-management
sudo chmod -R 755 storage bootstrap/cache
```

**4. Configuration Nginx**
```nginx
server {
    listen 80;
    server_name votre-domaine.com;
    root /var/www/loan-management/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

**5. SSL avec Let's Encrypt**
```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d votre-domaine.com
```

**6. Cron pour scheduler**
```bash
sudo crontab -e -u www-data
```
Ajouter :
```
* * * * * cd /var/www/loan-management && php artisan schedule:run >> /dev/null 2>&1
```

**7. Supervisor pour queues (optionnel)**
```bash
sudo apt install supervisor

# Créer config
sudo nano /etc/supervisor/conf.d/loan-management.conf
```

```ini
[program:loan-management-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/loan-management/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/loan-management/storage/logs/worker.log
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start loan-management-worker:*
```

---

## 🔧 Dépannage

### Problèmes courants

#### 1. Erreur 500

**Symptôme :** Page blanche ou erreur 500

**Solutions :**
```bash
# Vérifier les logs
tail -f storage/logs/laravel.log

# Permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Vider les caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

#### 2. Base de données inaccessible

**Symptôme :** SQLSTATE[HY000] [2002]

**Solutions :**
```bash
# Vérifier .env
DB_HOST=127.0.0.1  # Pas localhost
DB_DATABASE=loan_management
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe

# Tester connexion
php artisan tinker
DB::connection()->getPdo();

# Vérifier MySQL
sudo systemctl status mysql
sudo systemctl start mysql
```

#### 3. Routes ne fonctionnent pas

**Symptôme :** 404 sur toutes les routes sauf /

**Solutions :**
```bash
# Vérifier .htaccess dans /public
# Vider cache routes
php artisan route:clear

# Re-générer routes
php artisan route:cache

# Apache : Activer mod_rewrite
sudo a2enmod rewrite
sudo systemctl restart apache2
```

#### 4. CSRF Token Mismatch

**Symptôme :** 419 Page Expired

**Solutions :**
```bash
# Vérifier session driver (.env)
SESSION_DRIVER=file

# Vider sessions
php artisan session:clear

# Permissions
chmod -R 755 storage/framework/sessions
```

#### 5. Composer install échoue

**Symptôme :** Erreurs lors de composer install

**Solutions :**
```bash
# Augmenter mémoire PHP
php -d memory_limit=-1 /usr/local/bin/composer install

# Ou dans php.ini
memory_limit = 512M

# Nettoyer cache Composer
composer clear-cache
composer install
```

#### 6. Notifications ne fonctionnent pas

**Symptôme :** Pas de notifications affichées

**Solutions :**
```bash
# Vérifier table notifications existe
php artisan notifications:table
php artisan migrate

# Vérifier dans User.php
use Notifiable; // Doit être présent
```

#### 7. Commande loans:process-payments ne marche pas

**Symptôme :** Erreur lors de l'exécution

**Solutions :**
```bash
# Vérifier que la commande est enregistrée
php artisan list | grep loans

# Devrait afficher :
# loans:process-payments

# Si absent, vérifier que le fichier existe :
# app/Console/Commands/ProcessMonthlyLoanPayments.php

# Nettoyer cache
php artisan optimize:clear
```

### Logs et debugging

**Activer debug** (.env)
```env
APP_DEBUG=true
LOG_LEVEL=debug
```

**Consulter les logs**
```bash
# Laravel
tail -f storage/logs/laravel.log

# Nginx
tail -f /var/log/nginx/error.log

# PHP-FPM
tail -f /var/log/php8.1-fpm.log
```

**Mode debug Eloquent**
```php
// Ajouter dans AppServiceProvider
\DB::listen(function($query) {
    \Log::info($query->sql);
    \Log::info($query->bindings);
});
```

---

## 📚 Ressources supplémentaires

### Documentation officielle

- [Laravel Documentation](https://laravel.com/docs)
- [Tailwind CSS](https://tailwindcss.com/docs)
- [Blade Templates](https://laravel.com/docs/blade)
- [Eloquent ORM](https://laravel.com/docs/eloquent)

### Commandes utiles

```bash
# Artisan
php artisan list                    # Toutes les commandes
php artisan make:model Nom          # Créer modèle
php artisan make:controller Nom     # Créer contrôleur
php artisan make:migration nom      # Créer migration
php artisan migrate                 # Exécuter migrations
php artisan migrate:rollback        # Annuler dernière migration
php artisan migrate:fresh           # Drop tout et re-migrer
php artisan db:seed                 # Peupler base
php artisan tinker                  # Console interactive

# Cache
php artisan config:cache            # Cacher config
php artisan route:cache             # Cacher routes
php artisan view:cache              # Cacher vues
php artisan optimize                # Tout optimiser
php artisan optimize:clear          # Tout nettoyer

# Queue (si utilisée)
php artisan queue:work              # Traiter queue
php artisan queue:listen            # Écouter queue
php artisan queue:failed            # Jobs échoués

# Maintenance
php artisan down                    # Mode maintenance
php artisan up                      # Sortir maintenance
```

### Structure des fichiers clés

```
loan-management/
├── app/
│   ├── Console/
│   │   └── Commands/
│   │       └── ProcessMonthlyLoanPayments.php
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php
│   │       ├── DashboardController.php
│   │       ├── LoanController.php
│   │       ├── HRController.php
│   │       └── RepaymentController.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Department.php
│   │   ├── Loan.php
│   │   └── LoanRepayment.php
│   ├── Notifications/
│   │   ├── LoanStatusNotification.php
│   │   └── PaymentRecordedNotification.php
│   └── Policies/
│       └── LoanPolicy.php
├── database/
│   ├── migrations/
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       ├── auth/
│       ├── layouts/
│       ├── loans/
│       └── hr/
│           └── repayments/
├── routes/
│   └── web.php
└── .env
```

---

## 🤝 Support et contribution

### Obtenir de l'aide

1. **Documentation** - Lire les guides fournis
2. **Logs** - Consulter `storage/logs/laravel.log`
3. **Issues** - Si projet Git, ouvrir une issue

### Contribuer

Si vous souhaitez améliorer l'application :

1. Fork le projet
2. Créer une branche (`git checkout -b feature/AmazingFeature`)
3. Commit (`git commit -m 'Add AmazingFeature'`)
4. Push (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

---

## 📝 Changelog

### Version 2.0 (Actuelle)
- ✅ Ajout gestion complète des remboursements
- ✅ Interface dédiée pour RH/Finance
- ✅ Traitement automatique via Artisan
- ✅ Vue des échéances en retard
- ✅ Export CSV
- ✅ Paiements partiels
- ✅ Notifications améliorées

### Version 1.0
- ✅ Système de demande de prêt
- ✅ Validation d'éligibilité automatique
- ✅ Interface employé
- ✅ Interface RH
- ✅ Approbation/rejet de prêts
- ✅ Génération plan de remboursement
- ✅ Notifications de base

---

## 📄 License

MIT License - Libre d'utilisation pour usage interne

---

## 👥 Crédits

Développé avec Laravel, Blade et Tailwind CSS

---

**Version :** 2.0  
**Dernière mise à jour :** Janvier 2024  
**Status :** Production Ready ✅

Pour toute question ou problème, consultez la documentation ou les logs de l'application.

🎉 **Bonne utilisation !**