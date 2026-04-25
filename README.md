# Système de Réservation de Salles

Un système complet de gestion de réservations pour salles de réunion, espaces de coworking et bureaux individuels, développé en PHP avec une architecture MVC stricte.

## Features

- **Gestion des salles** : Ajout, modification, suppression des salles avec description, capacité, type et équipements
- **Gestion des employés** : Administration des employés avec départements
- **Système de réservation** : Réservation de créneaux horaires avec gestion des conflits
- **Statuts de réservation** : Confirmée, Annulée, En cours, Fini avec mise à jour automatique
- **Filtrage intelligent** : Filtrer par salle, utilisateur, date, type de salle et statut
- **Tri des réservations** : Basculer entre affichage croissant et décroissant par date
- **Rôles utilisateurs** : Administrateur, Employé, Membre avec permissions adaptées
- **Authentification sécurisée** : Login, inscription, gestion de session
- **Interface moderne** : Bootstrap 5 avec design responsive
- **Sécurité** : CSRF tokens, validation des entrées, mots de passe hashés

## Architecture

```
/reservation-app
|-- /app
|   |-- /controllers     # AuthController, AdminController, EmployeController, MembreController
|   |-- /models         # User, Salle, Creneau, Reservation
|   |-- /views          # Templates PHP avec Bootstrap 5
|-- /config
|   |-- database.php     # Configuration PDO
|-- /core
|   |-- Router.php      # Routage URL
|   |-- Controller.php  # Contrôleur de base
|   |-- Model.php       # Modèle de base
|   |-- Session.php     # Gestion de session
|-- /public
|   |-- /css            # Styles personnalisés
|   |-- /js             # JavaScript
|-- .htaccess           # URL rewriting
|-- index.php           # Point d'entrée unique
```

## Installation

### Prérequis

- XAMPP (Apache + MySQL + PHP 8.0+)
- PHP extensions : PDO, PDO_MYSQL

### Étapes d'installation

1. **Copier les fichiers** dans le répertoire `htdocs` de XAMPP
2. **Créer la base de données** :
   ```sql
   CREATE DATABASE gestion_reservations;
   ```
3. **Importer la structure** :
   ```sql
   -- Exécuter le script SQL fourni dans la documentation
   ```
4. **Importer les données de test** :
   ```bash
   mysql -u root gestion_reservations < seed_data.sql
   ```
5. **Configurer Apache** :
   - Assurer que `mod_rewrite` est activé
   - Redémarrer Apache

### Configuration

- **Base de données** : `config/database.php`
  - Host : `localhost`
  - Database : `gestion_reservations`
  - User : `root`
  - Password : (vide)

## Utilisateurs par défaut

| Rôle | Login | Mot de passe |
|------|-------|--------------|
| Administrateur | admin | (voir seed_data.sql) |
| Employé | jdupont | (voir seed_data.sql) |
| Employé | mmartin | (voir seed_data.sql) |
| Membre | pdurand | (voir seed_data.sql) |
| Membre | slefebvre | (voir seed_data.sql) |
| Membre | tbernard | (voir seed_data.sql) |

*Note : Les mots de passe sont definis dans `seed_data.sql`

## Fonctionnalités par rôle

### Administrateur
- Tableau de bord avec statistiques
- Gestion complète des salles (CRUD) avec types
- Gestion des employés (CRUD)
- Vue de toutes les réservations avec filtrage avancé
- Filtrer par salle, utilisateur, date et statut
- Trier les réservations par date (croissant/décroissant)
- Annulation de réservations
- Accès aux détails des employés

### Employé
- Tableau de bord personnel
- Création de réservations pour des salles
- Annulation de ses réservations (24h avant)
- Historique des réservations
- Filtre par salle et date

### Membre
- Consultation des salles disponibles avec filtrage par type
- Réservation de créneaux horaires
- Suivi de ses réservations (à venir et historique)
- Annulation de ses réservations
- Recherche et filtrage des salles par texte
- Visualisation des statuts : Confirmée, En cours, Fini, Annulée

## Statuts de réservation

- **Confirmée** : Réservation active depuis sa création jusqu'à la date/heure de la salle
- **En cours** : Réservation actuellement en cours (le jour même, entre heure_debut et heure_fin)
- **Fini** : Réservation terminée (après l'heure de fin du créneau)
- **Annulée** : Réservation annulée par l'utilisateur ou l'administrateur

Les statuts sont mis à jour automatiquement en fonction de la date et de l'heure actuelle.

## Sécurité

- **Mots de passe** : Hashés avec `password_hash()`
- **CSRF** : Tokens sur tous les formulaires POST
- **Validation** : Validation serveur de toutes les entrées
- **SQL Injection** : Utilisation exclusive de requêtes préparées
- **XSS** : Échappement avec `htmlspecialchars()`

## URL Structure

Le système utilise un routage avec le format :
```
index.php?url=controller/methode/paramètre
```

Exemples :
- `index.php?url=auth/login` - Page de connexion
- `index.php?url=admin/dashboard` - Tableau de bord admin
- `index.php?url=membre/salles` - Liste des salles pour membres

## Créneaux horaires

6 créneaux disponibles :
- Matin 1 : 08:00 - 10:00
- Matin 2 : 10:00 - 12:00
- Matin 3 : 09:00 - 11:00
- Après-midi 1 : 13:00 - 15:00
- Après-midi 2 : 15:00 - 17:00
- Soir : 17:00 - 19:00

## Règles de réservation

- Pas de réservation dans le passé
- Un seul créneau par salle par date
- Annulation possible jusqu'à 24h avant
- Validation automatique des conflits

## Développement

### Ajouter une nouvelle fonctionnalité

1. **Modèle** : Créer la méthode dans le Model approprié
2. **Contrôleur** : Ajouter la méthode dans le Controller
3. **Vue** : Créer le template dans `app/views/`
4. **Routage** : Accéder via `index.php?url=controller/methode`

### Conventions

- **Noms de fichiers** : PascalCase (UserController.php)
- **Noms de méthodes** : camelCase (getUserById)
- **Noms de tables** : snake_case (utilisateurs)
- **Noms de colonnes** : snake_case (mot_de_passe)

## Support

Pour toute question ou problème :
1. Vérifier les logs Apache et PHP
2. Consulter la documentation XAMPP
3. Vérifier la configuration de la base de données

## Licence

Ce projet est fourni à des fins éducatives et de démonstration.
