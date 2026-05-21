# ULPGL Document Tracking

Système de suivi électronique des demandes de documents académiques et des dossiers d'honoraires de l'Université Libre des Pays des Grands Lacs (ULPGL) — Goma, République Démocratique du Congo.

---

## Sommaire

1. [Présentation](#présentation)
2. [Architecture](#architecture)
3. [Schéma de la base de données](#schéma-de-la-base-de-données)
   - [Tables principales](#tables-principales)
   - [Tables de sécurité et de configuration](#tables-de-sécurité-et-de-configuration)
   - [Tables auxiliaires](#tables-auxiliaires)
   - [Vues](#vues)
4. [Module 1 : Suivi des demandes de documents](#module-1--suivi-des-demandes-de-documents)
5. [Module 2 : Gestion des dossiers d'honoraires](#module-2--gestion-des-dossiers-dhonoraires)
6. [Rôles et permissions](#rôles-et-permissions)
7. [Chaînes de validation](#chaînes-de-validation)
8. [Paramètres système](#paramètres-système)
9. [Installation](#installation)
10. [Technologies](#technologies)

---

## Présentation

ULPGL Document Tracking est un système web de gestion des flux administratifs académiques. Il permet :

- Le suivi en temps réel des demandes de documents déposées par les étudiants (relevés de notes, attestations, diplômes, autres).
- L'orchestration des validations par étapes selon des circuits métier définis.
- La gestion des dossiers d'honoraires des enseignants, de leur création à leur paiement.
- La gestion complète des utilisateurs, des rôles et des permissions.
- La journalisation des actions et la notification des parties concernées par courriel.

La base de données `ulpgl_document_tracking` est conçue pour MariaDB 10.4+ / MySQL 8.0+, utilise le moteur InnoDB et l'encodage `utf8mb4_unicode_ci`.

---

## Architecture

Le système repose sur une architecture à **deux modules métier partageant un socle commun** :

```
┌─────────────────────────────────────────────────────────┐
│                 ULPGL Document Tracking                  │
├──────────────────────┬──────────────────────────────────┤
│   Module Étudiants   │    Module Honoraires             │
│   (demandes)         │    (dossiers_honoraires)         │
├──────────────────────┴──────────────────────────────────┤
│              Socle commun (sécurité, configuration)       │
│  utilisateurs · roles · permissions · logs · notifications │
└─────────────────────────────────────────────────────────┘
```

---

## Schéma de la base de données

### Tables principales

#### `demandes`

Stocke toutes les demandes de documents soumises par les étudiants.

| Colonne | Type | Description |
|---|---|---|
| `id` | int(11) PK | Identifiant unique |
| `reference` | varchar(50) UNIQUE | Référence unique de la demande |
| `etudiant_id` | int(11) FK → `utilisateurs.id` | Étudiant demandeur |
| `type_document` | enum | Type : `releve_notes`, `attestation`, `diplome`, `autres` |
| `description` | text | Description de la demande |
| `statut` | enum | Statut courant (voir [Chaînes de validation](#chaînes-de-validation)) |
| `commentaire` | text | Commentaire de traitement |
| `priorite` | enum | `basse`, `normale`, `haute`, `urgente` |
| `annee_academique_id` | int(11) FK → `annees_academiques.id` | Année académique concernée |
| `date_traitement_prevu` | date | Date de traitement prévue |
| `temps_traitement` | int(11) | Temps de traitement (secondes) |
| `date_soumission` | timestamp | Date de soumission |
| `date_mise_a_jour` | timestamp | Date de dernière modification |
| `promotion` | varchar(50) | Promotion de l'étudiant |
| `filiere` | varchar(100) | Filière |
| `faculte` | varchar(100) | Faculté |
| `preuve_fichier` | varchar(500) | Chemin du fichier de preuve |
| `preuve_nom_fichier` | varchar(255) | Nom original du fichier de preuve |
| `preuve_type_fichier` | varchar(50) | Type MIME du fichier |
| `preuve_taille` | int(11) | Taille en octets |
| `preuve_date_upload` | timestamp | Date d'upload du fichier |

#### `documents`

Stocke les documents générés et signés pour chaque demande.

| Colonne | Type | Description |
|---|---|---|
| `id` | int(11) PK | Identifiant unique |
| `demande_id` | int(11) FK → `demandes.id` | Demande associée |
| `nom_fichier` | varchar(255) | Nom du fichier |
| `chemin_fichier` | varchar(500) | Chemin de stockage |
| `type_fichier` | varchar(50) | Type MIME |
| `taille` | int(11) | Taille en octets |
| `hash_document` | varchar(64) | Hash d'intégrité |
| `signature_doyen` | tinyint(1) | Statut de signature du Doyen |
| `signature_sga` | tinyint(1) | Statut de signature du SGA |
| `date_signature_doyen` | datetime | Date de signature du Doyen |
| `date_signature_sga` | datetime | Date de signature du SGA |
| `empreinte_signature` | text | Empreinte de la signature |
| `date_upload` | timestamp | Date de génération du document |

#### `dossiers_honoraires`

Stocke les dossiers de paiement d'honoraires des enseignants.

| Colonne | Type | Description |
|---|---|---|
| `id` | int(11) PK | Identifiant unique |
| `reference` | varchar(50) UNIQUE | Référence unique du dossier |
| `enseignant_id` | int(11) FK → `enseignants.id` | Enseignant concerné |
| `unite_enseignement` | varchar(200) | Unité d'enseignement |
| `prix_horaire` | decimal(10,2) | Taux horaire |
| `nombre_heures` | int(11) | Nombre d'heures |
| `prix_total` | decimal(10,2) | Montant total |
| `description` | text | Description |
| `statut` | enum | Statut du dossier (voir [Chaînes de validation](#chaînes-de-validation)) |
| `commentaire` | text | Commentaire |
| `cree_par` | int(11) FK → `utilisateurs.id` | Utilisateur créateur |
| `date_creation` | timestamp | Date de création |
| `date_mise_a_jour` | timestamp | Date de modification |

#### `paiements_honoraires`

Enregistre les paiements effectués pour les dossiers d'honoraires.

| Colonne | Type | Description |
|---|---|---|
| `id` | int(11) PK | Identifiant unique |
| `dossier_id` | int(11) FK → `dossiers_honoraires.id` UNIQUE | Dossier payé |
| `montant` | decimal(10,2) | Montant payé |
| `mode_paiement` | enum | `especes`, `cheque`, `virement`, `mobile_money` |
| `reference_paiement` | varchar(100) | Référence du paiement |
| `date_paiement` | date | Date du paiement |
| `comptable_id` | int(11) FK → `utilisateurs.id` | Comptable ayant traité |
| `quittance_fichier` | varchar(500) | Chemin de la quittance |
| `statut` | enum | `effectue`, `attente`, `echoue` |
| `notes` | text | Notes de paiement |

#### `enseignants`

Répertoire des enseignants de l'ULPGL.

| Colonne | Type | Description |
|---|---|---|
| `id` | int(11) PK | Identifiant unique |
| `nom` | varchar(100) | Nom de famille |
| `prenom` | varchar(100) | Prénom |
| `email` | varchar(100) | Adresse électronique |
| `telephone` | varchar(20) | Numéro de téléphone |
| `grade` | varchar(50) | Grade (Professeur, Chef de travaux, Assistant, etc.) |
| `specialite` | varchar(100) | Spécialité |

#### `annees_academiques`

Gère les années académiques.

| Colonne | Type | Description |
|---|---|---|
| `id` | int(11) PK | Identifiant unique |
| `code` | varchar(20) UNIQUE | Code (ex. `2024-2025`) |
| `libelle` | varchar(100) | Libellé |
| `date_debut` | date | Date de début |
| `date_fin` | date | Date de fin |
| `est_active` | tinyint(1) | Indique si l'année est active |

---

### Tables de sécurité et de configuration

#### `utilisateurs`

Comptes utilisateurs du système.

| Colonne | Type | Description |
|---|---|---|
| `id` | int(11) PK | Identifiant unique |
| `matricule` | varchar(20) UNIQUE | Matricule unique |
| `nom` | varchar(100) | Nom de famille |
| `prenom` | varchar(100) | Prénom |
| `email` | varchar(100) UNIQUE | Adresse électronique (identifiant de connexion) |
| `password` | varchar(255) | Mot de passe haché (bcrypt `$2y$10$…`) |
| `telephone` | varchar(20) | Numéro de téléphone |
| `adresse` | text | Adresse |
| `photo_profil` | varchar(500) | Chemin de la photo de profil |
| `role_id` | int(11) FK → `roles.id` | Rôle attribué |
| `est_actif` | tinyint(1) | Compte actif / bloqué |
| `derniere_connexion` | datetime | Dernière connexion |
| `tentative_connexion` | int(11) | Nombre de tentatives échouées |
| `bloque_jusqua` | datetime | Date de fin de blocage |
| `created_by` | int(11) FK → `utilisateurs.id` | Créateur du compte |
| `date_activation` | datetime | Date d'activation |
| `date_creation` | timestamp | Date de création |
| `date_modif` | timestamp | Date de modification |

#### `roles`

Liste des rôles système.

| ID | Nom | Description |
|---|---|---|
| 1 | `admin` | Administrateur système — accès complet |
| 2 | `etudiant` | Étudiant — soumission de demandes |
| 3 | `saf` | Service Administratif et Financier |
| 4 | `comptable` | Service Comptable |
| 5 | `bibliotheque` | Service Bibliothèque |
| 6 | `direction_scolarite` | Direction de la Scolarité |
| 7 | `doyen` | Doyen de faculté — signature |
| 8 | `sga` | Secrétaire Général Académique — signature finale |
| 9 | `admin_budget` | Administrateur du Budget — validation budgétaire |
| 10 | `recteur` | Recteur — validation finale |

#### `permissions`

Liste des permissions granulaires disponibles (31 permissions).

| ID | Nom | Module |
|---|---|---|
| 1–6 | `users.view/create/edit/delete/block/roles` | `users` |
| 7–11 | `roles.view/create/edit/delete/permissions` | `roles` |
| 12–17 | `demandes.view/create/process/assign/delete/sign` | `demandes` |
| 18–22 | `honoraires.view/create/process/payment/validate` | `honoraires` |
| 23–24 | `logs.view/export` | `logs` |
| 25–27 | `backup.create/restore/delete` | `backup` |
| 28–29 | `settings.view/edit` | `settings` |
| 30–31 | `reports.view/export` | `reports` |

#### `role_permissions`

Table de jointure entre `roles` et `permissions` (modèle RBAC).  
Clé composite : (`role_id`, `permission_id`).

#### `parametres`

Paramètres clé/valeur configurables par l'administrateur (25 paramètres préconfigurés). Les catégories :

- **Site** : `site.nom`, `site.email`, `site.telephone`, `site.logo`
- **Sécurité** : `securite.tentatives_max`, `securite.blocage_duree`, `securite.session_duree`, `securite.hash_cost`
- **Notifications** : `notifications.email_actif`, `notifications.sms_actif`, `notifications.rappel_demandes`
- **Sauvegardes** : `backup.auto_frequence`, `backup.auto_conserver`, `backup.chemin`
- **Documents** : `documents.taille_max`, `documents.types_autorises`, `documents.upload_dir`
- **Email** : `email.smtp_host`, `email.smtp_port`, `email.smtp_secure`, `email.smtp_user`, `email.smtp_pass`, `email.from_name`
- **Métier** : `annee_academique.courante`, `delai_traitement_default`

---

### Tables auxiliaires

#### `validations`

Traçabilité de chaque action de validation/rejet/signature sur une demande.

| Colonne | Description |
|---|---|
| `demande_id` | FK → `demandes.id` |
| `validateur_id` | FK → `utilisateurs.id` |
| `role_validateur` | Rôle du validateur au moment de l'action |
| `action` | `valide`, `rejete`, `traite`, `signature` |
| `commentaire` | Raison du rejet ou observation |
| `date_action` | Horodatage |

#### `validations_honoraires`

Equivalent de `validations` pour les dossiers d'honoraires.

| Colonne | Description |
|---|---|
| `dossier_id` | FK → `dossiers_honoraires.id` |
| `validateur_id` | FK → `utilisateurs.id` |
| `role_validateur` | Rôle du validateur |
| `action` | `valide`, `rejete`, `transmis` |
| `commentaire` | Observation |
| `date_action` | Horodatage |

#### `notifications`

Notifications en attente de lecture par les utilisateurs.

| Colonne | Type | Description |
|---|---|---|
| `id` | int(11) PK | Identifiant |
| `user_id` | int(11) FK → `utilisateurs.id` | Destinataire |
| `titre` | varchar(255) | Titre court |
| `message` | text | Corps du message |
| `type` | enum | `info`, `success`, `warning`, `danger` |
| `est_lu` | tinyint(1) | Lu / non lu |
| `date_creation` | timestamp | Horodatage |

#### `email_logs`

Journal des courriels envoyés par le système.

| Colonne | Description |
|---|---|
| `user_id` | FK → `utilisateurs.id` (destinataire) |
| `subject` | Sujet du message |
| `recipient_email` | Adresse du destinataire |
| `sent_at` | Date d'envoi |
| `status` | `sent` ou `failed` |
| `error_message` | Détail de l'erreur si échec |

#### `logs`

Journal d'audit centralisé des actions utilisateur.

| Colonne | Description |
|---|---|
| `user_id` | FK → `utilisateurs.id` |
| `action` | Action effectuée |
| `description` | Description textuelle |
| `details` | JSON (données structurées) |
| `ip_address` | Adresse IP du client |
| `user_agent` | Navigateur |
| `date_log` | Horodatage |

#### `documents_honoraires`

Fichiers joints aux dossiers d'honoraires.

| Colonne | Description |
|---|---|
| `dossier_id` | FK → `dossiers_honoraires.id` |
| `nom_fichier` | Nom du fichier |
| `chemin_fichier` | Chemin de stockage |
| `type_fichier` | Type MIME |
| `taille` | Taille en octets |
| `date_upload` | Date d'upload |

#### `templates_documents`

Modèles de documents générés (relevés, attestations, diplômes, contrats).

| Colonne | Description |
|---|---|
| `nom` | Nom du modèle |
| `type` | Type : `releve`, `attestation`, `diplome`, `contrat` |
| `contenu` | Contenu du modèle |
| `chemin_fichier` | Chemin si fichier externe |
| `variables` | Liste des variables disponibles (JSON) |
| `est_defaut` | Indique le modèle par défaut |

#### `sauvegardes`

Historique des sauvegardes de la base de données.

| Colonne | Description |
|---|---|
| `nom_fichier` | Nom du fichier de sauvegarde |
| `chemin` | Chemin de stockage |
| `taille` | Taille en octets |
| `type` | `manuelle` ou `automatique` |
| `statut` | `en_cours`, `termine`, `echoue` |
| `commentaire` | Commentaire |
| `created_by` | FK → `utilisateurs.id` |

---

### Vues

#### `v_demandes_completes`

Vue agrégée des demandes. Joint `demandes`, `utilisateurs` (étudiant) et `annees_academiques`. Calcule le nombre de validations et de documents associés, plus un libellé lisible du statut (`Terminé`, `En cours`, `Rejeté`).

#### `v_honoraires_complets`

Vue agrégée des dossiers d'honoraires. Joint `dossiers_honoraires`, `enseignants`, `utilisateurs` (créateur) et `paiements_honoraires`. Calcule le nombre de validations par dossier.

#### `v_stats_utilisateurs`

Vue statistique par rôle : nombre total d'utilisateurs, nombre d'actifs, nombre d'inactifs, date du dernier ajout.

---

## Module 1 : Suivi des demandes de documents

### Workflow

```
Étudiant soumet une demande
         │
         ▼
 ┌───────────────────────┐
 │ en_attente_saf         │  Service Administratif et Financier
 └──────────┬────────────┘
            │ valide
            ▼
 ┌───────────────────────┐
 │ en_attente_comptable   │  Service Comptable
 └──────────┬────────────┘
            │ valide
            ▼
 ┌───────────────────────┐
 │ en_attente_bibliotheque │  Service Bibliothèque
 └──────────┬────────────┘
            │ valide
            ▼
 ┌───────────────────────┐
 │ en_attente_scolarite   │  Direction de la Scolarité
 └──────────┬────────────┘
            │ traite
            ▼
 ┌───────────────────────┐
 │ en_attente_doyen       │  Doyen de faculté — signature
 └──────────┬────────────┘
            │ signe
            ▼
 ┌───────────────────────┐
 │ en_attente_sga         │  Secrétaire Général Académique — signature finale
 └──────────┬────────────┘
            │ signe
            ▼
        finalise
      (document prêt)
```

### Statuts de demande

| Statut | Description |
|---|---|
| `en_attente_saf` | Soumise, en attente SAF |
| `en_attente_comptable` | Validée par SAF, transmise à la comptable |
| `en_attente_bibliotheque` | Validée par la comptable, transmise à la bibliothèque |
| `en_attente_scolarite` | Validée par la bibliothèque, transmise à la scolarité |
| `en_attente_doyen` | Document généré par la scolarité, en attente de la signature du Doyen |
| `en_attente_sga` | Signé par le Doyen, en attente de la signature du SGA |
| `valide` | Validée (état intermédiaire) |
| `rejete` | Demande rejetée |
| `finalise` | Document finalisé et signé, disponible |

### Types de documents

| Valeur | Description |
|---|---|
| `releve_notes` | Relevé de notes |
| `attestation` | Attestation |
| `diplome` | Diplôme |
| `autres` | Autre type |

### Priorités

`basse` · `normale` · `haute` · `urgente`

### Preuves jointes

L'étudiant peut joindre un fichier de preuve à sa demande. Les colonnes `preuve_fichier`, `preuve_nom_fichier`, `preuve_type_fichier`, `preuve_taille` et `preuve_date_upload` sur la table `demandes` stockent ces informations (chemin, nom original, type MIME, taille et horodatage).

---

## Module 2 : Gestion des dossiers d'honoraires

### Workflow

```
Création du dossier (brouillon)
         │
         ▼
 ┌───────────────────────┐
 │ en_attente_doyen       │  Doyen de faculté
 └──────────┬────────────┘
            │ valide
            ▼
 ┌───────────────────────┐
 │ en_attente_sga         │  SGA
 └──────────┬────────────┘
            │ valide
            ▼
 ┌───────────────────────┐
 │ en_attente_ab          │  Administrateur du Budget
 └──────────┬────────────┘
            │ valide
            ▼
 ┌───────────────────────┐
 │ en_attente_recteur     │  Recteur
 └──────────┬────────────┘
            │ valide
            ▼
 ┌───────────────────────┐
 │ en_attente_comptable   │  Comptable (prêt pour paiement)
 └──────────┬────────────┘
            │ paye
            ▼
        paye
```

### Statuts de dossier

| Statut | Description |
|---|---|
| `brouillon` | En cours de création |
| `en_attente_doyen` | Soumis au Doyen |
| `en_attente_sga` | Validé par le Doyen, transmis au SGA |
| `en_attente_ab` | Validé par le SGA, transmis au Budget |
| `en_attente_recteur` | Validé par le Budget, transmis au Recteur |
| `en_attente_comptable` | Validé par le Recteur, prêt pour paiement |
| `valide` | Validé |
| `rejete` | Rejeté |
| `paye` | Paiement effectué |

---

## Rôles et permissions

Le système utilise un modèle **RBAC** (Role-Based Access Control). Chaque utilisateur est rattaché à un et un seul rôle. Chaque rôle dispose d'un jeu de permissions granulaires.

| Rôle | ID | Responsabilités principales |
|---|---|---|
| `admin` | 1 | Gestion complète des utilisateurs, rôles, paramètres, sauvegardes |
| `etudiant` | 2 | Soumission de demandes, suivi de ses propres demandes |
| `saf` | 3 | Première validation des demandes d'étudiants, traitement des honoraires |
| `comptable` | 4 | Validation comptable, gestion des paiements d'honoraires |
| `bibliotheque` | 5 | Validation bibliothécaire des demandes |
| `direction_scolarite` | 6 | Traitement / génération des documents étudiants |
| `doyen` | 7 | Signature des documents étudiants et validation des honoraires |
| `sga` | 8 | Signature finale des documents et validation des honoraires |
| `admin_budget` | 9 | Validation budgétaire des honoraires |
| `recteur` | 10 | Validation finale des honoraires |

### Permissions par rôle

| Rôle | Permissions clés |
|---|---|
| admin | Toutes (31) |
| etudiant | `demandes.create` |
| saf | `demandes.view/process`, `honoraires.view/create/process` |
| comptable | `demandes.view/process`, `honoraires.view/payment` |
| bibliotheque | `demandes.view/process`, `honoraires.view` |
| direction_scolarite | `demandes.view/process`, `honoraires.view` |
| doyen | `demandes.view/process/sign`, `honoraires.view/validate` |
| sga | `demandes.view/process/sign`, `honoraires.view/validate` |
| admin_budget | `honoraires.view/validate` |
| recteur | `honoraires.view/validate` |

---

## Chaînes de validation

Chaque action de validation/rejet est enregistrée dans la table `validations` (demandes) ou `validations_honoraires` (honoraires) avec :

- Le validateur ayant effectué l'action
- Son rôle au moment de l'action
- Le type d'action (`valide`, `rejete`, `traite`, `signature`, `transmis`)
- Un commentaire optionnel

Les champs `signature_doyen` et `signature_sga` sur la table `documents` suivent l'état des signatures sur le document finalisé.

---

## Paramètres système

Tous les paramètres sont stockés dans la table `parametres` sous forme de clé/valeur. IS sont accessibles en lecture/écriture via l'interface d'administration.

| Clé | Valeur par défaut | Description |
|---|---|---|
| `site.nom` | `ADUL` | Nom du site |
| `site.email` | `contact@ulpgl.cd` | Email de contact |
| `securite.tentatives_max` | `5` | Nombre max de tentatives de connexion |
| `securite.blocage_duree` | `30` | Durée de blocage en minutes |
| `securite.session_duree` | `7200` | Durée de session en secondes |
| `securite.hash_cost` | `12` | Coût du hash bcrypt |
| `notifications.email_actif` | `true` | Activation des notifications par email |
| `notifications.rappel_demandes` | `48` | Délai de rappel en heures |
| `backup.auto_frequence` | `daily` | Fréquence des sauvegardes auto |
| `documents.taille_max` | `5242880` (5 Mo) | Taille max des fichiers |
| `documents.types_autorises` | JSON | Types de fichiers autorisés |
| `annee_academique.courante` | `2024-2025` | Année académique active |
| `email.smtp_host` | `smtp.gmail.com` | Serveur SMTP |
| `delai_traitement_default` | `7` | Délai de traitement par défaut (jours) |

---

## Installation

### Prérequis

- MariaDB 10.4+ ou MySQL 8.0+
- PHP 8.0+ (l'application backend)
- Serveur web Apache/Nginx

### Étapes

1. **Créer la base de données** :

```sql
CREATE DATABASE ulpgl_document_tracking
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

2. **Importer le dump** :

```bash
mysql -u root -p ulpgl_document_tracking < ulpgl_document_tracking.sql
```

3. **Configurer la connexion** dans les paramètres de l'application :
   - `email.smtp_user` — identifiant SMTP
   - `email.smtp_pass` — mot de passe SMTP

4. **Vérifier les données initiales** :

Les rôles, permissions, utilisateurs et annuées académiques sont préchargés. L'utilisateur admin par défaut :

| Matricule | Email | Rôle |
|---|---|---|
| `ADMIN001` | `admin@ulpgl.cd` | `admin` |

---

## Technologies

| Composant | Technologie |
|---|---|
| Base de données | MariaDB 10.4 / MySQL 8.0 |
| Langage SQL | SQL standard avec fonctions MySQL |
| Encodage | `utf8mb4_unicode_ci` |
| Moteur de stockage | InnoDB |
| Hash mots de passe | bcrypt (`$2y$10$…`) |
| Format des dates | Timestamps et DATETIME MySQL |

---

## Schéma relationnel simplifié

```
utilisateurs ──< demandes >── annees_academiques
     │               │
     │               ├──< documents
     │               └──< validations
     │
     ├──< role_permissions >── permissions
     └──< roles

enseignants <── dossiers_honoraires >── utilisateurs (cree_par)
                      │
                      ├──< documents_honoraires
                      ├──< validations_honoraires >── utilisateurs (validateur)
                      └──< paiements_honoraires >── utilisateurs (comptable)

utilisateurs <── notifications
utilisateurs <── email_logs
utilisateurs <── logs
utilisateurs <── sauvegardes (created_by)
```
