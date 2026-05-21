-- =====================================================
-- ULPGL-GOMA - SYSTÈME DE SUIVI DE DOCUMENTS
-- Version finale complète
-- =====================================================

-- Création de la base de données
DROP DATABASE IF EXISTS ulpgl_document_tracking;
CREATE DATABASE ulpgl_document_tracking
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE ulpgl_document_tracking;

-- =====================================================
-- 1. TABLES DE BASE (RÔLES, PERMISSIONS)
-- =====================================================

-- Table des rôles
CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) UNIQUE NOT NULL,
    description TEXT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des permissions
CREATE TABLE permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    module VARCHAR(50),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table de liaison rôles-permissions
CREATE TABLE role_permissions (
    role_id INT NOT NULL,
    permission_id INT NOT NULL,
    date_attribution TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (role_id, permission_id),
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 2. TABLE DES UTILISATEURS
-- =====================================================

CREATE TABLE utilisateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    matricule VARCHAR(20) UNIQUE NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    telephone VARCHAR(20),
    adresse TEXT,
    photo_profil VARCHAR(500),
    role_id INT NOT NULL,
    est_actif BOOLEAN DEFAULT TRUE,
    derniere_connexion DATETIME,
    tentative_connexion INT DEFAULT 0,
    bloque_jusqua DATETIME NULL,
    created_by INT NULL,
    date_activation DATETIME,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modif TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id),
    FOREIGN KEY (created_by) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    INDEX idx_email (email),
    INDEX idx_matricule (matricule),
    INDEX idx_role (role_id),
    INDEX idx_actif (est_actif)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 3. TABLE DES ANNÉES ACADÉMIQUES
-- =====================================================

CREATE TABLE annees_academiques (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(20) UNIQUE NOT NULL,
    libelle VARCHAR(100) NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    est_active BOOLEAN DEFAULT FALSE,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_active (est_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 4. TABLES DES DEMANDES ÉTUDIANTS
-- =====================================================

-- Table des demandes
CREATE TABLE demandes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    reference VARCHAR(50) UNIQUE NOT NULL,
    etudiant_id INT NOT NULL,
    type_document ENUM('releve_notes', 'attestation', 'diplome', 'autres') DEFAULT 'releve_notes',
    description TEXT NOT NULL,
    faculte VARCHAR(100) NOT NULL,
    filiere VARCHAR(100) NOT NULL,
    promotion VARCHAR(50) NOT NULL,
    statut ENUM(
        'en_attente_saf', 
        'en_attente_comptable', 
        'en_attente_bibliotheque',
        'en_attente_scolarite', 
        'en_attente_doyen', 
        'en_attente_sga', 
        'valide', 
        'rejete', 
        'finalise'
    ) DEFAULT 'en_attente_saf',
    commentaire TEXT,
    priorite ENUM('basse', 'normale', 'haute', 'urgente') DEFAULT 'normale',
    annee_academique_id INT,
    date_traitement_prevu DATE,
    temps_traitement INT, -- en minutes
    date_soumission TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_mise_a_jour TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (etudiant_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (annee_academique_id) REFERENCES annees_academiques(id) ON DELETE SET NULL,
    INDEX idx_etudiant (etudiant_id),
    INDEX idx_statut (statut),
    INDEX idx_reference (reference),
    INDEX idx_date_soumission (date_soumission)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des documents (pour les demandes)
CREATE TABLE documents (
    id INT PRIMARY KEY AUTO_INCREMENT,
    demande_id INT NOT NULL,
    nom_fichier VARCHAR(255) NOT NULL,
    chemin_fichier VARCHAR(500) NOT NULL,
    type_fichier VARCHAR(50),
    taille INT,
    hash_document VARCHAR(64),
    signature_doyen BOOLEAN DEFAULT FALSE,
    signature_sga BOOLEAN DEFAULT FALSE,
    date_signature_doyen DATETIME,
    date_signature_sga DATETIME,
    empreinte_signature TEXT,
    date_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (demande_id) REFERENCES demandes(id) ON DELETE CASCADE,
    INDEX idx_demande (demande_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des validations (pour les demandes)
CREATE TABLE validations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    demande_id INT NOT NULL,
    validateur_id INT NOT NULL,
    role_validateur VARCHAR(50),
    action ENUM('valide', 'rejete', 'traite', 'signature') NOT NULL,
    commentaire TEXT,
    date_action TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (demande_id) REFERENCES demandes(id) ON DELETE CASCADE,
    FOREIGN KEY (validateur_id) REFERENCES utilisateurs(id),
    INDEX idx_demande (demande_id),
    INDEX idx_validateur (validateur_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 5. TABLES DES HONORAIRES ENSEIGNANTS
-- =====================================================

-- Table des enseignants (sans compte)
CREATE TABLE enseignants (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    grade VARCHAR(50),
    specialite VARCHAR(100),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modif TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_nom (nom, prenom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des dossiers honoraires
CREATE TABLE dossiers_honoraires (
    id INT PRIMARY KEY AUTO_INCREMENT,
    reference VARCHAR(50) UNIQUE NOT NULL,
    enseignant_id INT NOT NULL,
    unite_enseignement VARCHAR(200) NOT NULL,
    prix_horaire DECIMAL(10,2) NOT NULL,
    nombre_heures INT NOT NULL,
    prix_total DECIMAL(10,2) NOT NULL,
    description TEXT,
    statut ENUM(
        'brouillon', 
        'en_attente_doyen', 
        'en_attente_sga', 
        'en_attente_ab',
        'en_attente_recteur',
        'en_attente_comptable', 
        'valide', 
        'rejete', 
        'paye'
    ) DEFAULT 'brouillon',
    commentaire TEXT,
    cree_par INT NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_mise_a_jour TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (enseignant_id) REFERENCES enseignants(id) ON DELETE CASCADE,
    FOREIGN KEY (cree_par) REFERENCES utilisateurs(id),
    INDEX idx_enseignant (enseignant_id),
    INDEX idx_statut (statut),
    INDEX idx_reference (reference),
    INDEX idx_cree_par (cree_par)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des documents honoraires
CREATE TABLE documents_honoraires (
    id INT PRIMARY KEY AUTO_INCREMENT,
    dossier_id INT NOT NULL,
    nom_fichier VARCHAR(255) NOT NULL,
    chemin_fichier VARCHAR(500) NOT NULL,
    type_fichier VARCHAR(50),
    taille INT,
    date_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (dossier_id) REFERENCES dossiers_honoraires(id) ON DELETE CASCADE,
    INDEX idx_dossier (dossier_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des validations honoraires
CREATE TABLE validations_honoraires (
    id INT PRIMARY KEY AUTO_INCREMENT,
    dossier_id INT NOT NULL,
    validateur_id INT NOT NULL,
    role_validateur VARCHAR(50),
    action ENUM('valide', 'rejete', 'transmis') NOT NULL,
    commentaire TEXT,
    date_action TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (dossier_id) REFERENCES dossiers_honoraires(id) ON DELETE CASCADE,
    FOREIGN KEY (validateur_id) REFERENCES utilisateurs(id),
    INDEX idx_dossier (dossier_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des paiements
CREATE TABLE paiements_honoraires (
    id INT PRIMARY KEY AUTO_INCREMENT,
    dossier_id INT NOT NULL UNIQUE,
    montant DECIMAL(10,2) NOT NULL,
    mode_paiement ENUM('especes', 'cheque', 'virement', 'mobile_money') NOT NULL,
    reference_paiement VARCHAR(100),
    date_paiement DATE NOT NULL,
    comptable_id INT NOT NULL,
    quittance_fichier VARCHAR(500),
    statut ENUM('effectue', 'attente', 'echoue') DEFAULT 'effectue',
    notes TEXT,
    date_operation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (dossier_id) REFERENCES dossiers_honoraires(id) ON DELETE CASCADE,
    FOREIGN KEY (comptable_id) REFERENCES utilisateurs(id),
    INDEX idx_dossier (dossier_id),
    INDEX idx_date (date_paiement)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 6. TABLES DE NOTIFICATIONS ET LOGS
-- =====================================================

-- Table des notifications
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    titre VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info', 'success', 'warning', 'danger') DEFAULT 'info',
    est_lu BOOLEAN DEFAULT FALSE,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    INDEX idx_user (user_id, est_lu),
    INDEX idx_date (date_creation)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des logs
CREATE TABLE logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    details JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    date_log TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_date (date_log)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des logs d'email
CREATE TABLE email_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    subject VARCHAR(255) NOT NULL,
    recipient_email VARCHAR(100) NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('sent', 'failed') DEFAULT 'sent',
    error_message TEXT,
    FOREIGN KEY (user_id) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    INDEX idx_email (recipient_email),
    INDEX idx_date (sent_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 7. TABLES D'ADMINISTRATION
-- =====================================================

-- Table des paramètres système
CREATE TABLE parametres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cle VARCHAR(100) UNIQUE NOT NULL,
    valeur TEXT,
    type ENUM('text', 'number', 'boolean', 'json', 'file') DEFAULT 'text',
    description TEXT,
    modifiable BOOLEAN DEFAULT TRUE,
    date_modif TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_cle (cle)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des sauvegardes
CREATE TABLE sauvegardes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom_fichier VARCHAR(255) NOT NULL,
    chemin VARCHAR(500) NOT NULL,
    taille BIGINT,
    type ENUM('manuelle', 'automatique') DEFAULT 'automatique',
    statut ENUM('en_cours', 'termine', 'echoue') DEFAULT 'termine',
    commentaire TEXT,
    created_by INT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    INDEX idx_date (date_creation)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des templates de documents
CREATE TABLE templates_documents (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    type ENUM('releve', 'attestation', 'diplome', 'contrat') NOT NULL,
    contenu TEXT,
    chemin_fichier VARCHAR(500),
    variables TEXT,
    est_defaut BOOLEAN DEFAULT FALSE,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modif TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 8. INSERTION DES DONNÉES INITIALES
-- =====================================================

-- Insertion des rôles
INSERT INTO roles (nom, description) VALUES
('admin', 'Administrateur système - accès complet'),
('etudiant', 'Étudiant - peut soumettre des demandes'),
('saf', 'Service Administratif et Financier'),
('comptable', 'Service Comptable - gère les paiements'),
('bibliotheque', 'Service Bibliothèque'),
('direction_scolarite', 'Direction de la Scolarité'),
('doyen', 'Doyen de faculté - signe les documents'),
('sga', 'Secrétaire Général Académique - validation intermédiaire'),
('admin_budget', 'Administrateur du Budget - validation budgétaire'),
('recteur', 'Recteur - validation finale');

-- Insertion des permissions
INSERT INTO permissions (nom, description, module) VALUES
-- Permissions utilisateurs
('users.view', 'Voir la liste des utilisateurs', 'users'),
('users.create', 'Créer des utilisateurs', 'users'),
('users.edit', 'Modifier les utilisateurs', 'users'),
('users.delete', 'Supprimer des utilisateurs', 'users'),
('users.block', 'Bloquer/Débloquer des utilisateurs', 'users'),
('users.roles', 'Gérer les rôles des utilisateurs', 'users'),

-- Permissions rôles
('roles.view', 'Voir les rôles', 'roles'),
('roles.create', 'Créer des rôles', 'roles'),
('roles.edit', 'Modifier les rôles', 'roles'),
('roles.delete', 'Supprimer des rôles', 'roles'),
('roles.permissions', 'Gérer les permissions des rôles', 'roles'),

-- Permissions demandes
('demandes.view', 'Voir toutes les demandes', 'demandes'),
('demandes.create', 'Créer des demandes', 'demandes'),
('demandes.process', 'Traiter les demandes', 'demandes'),
('demandes.assign', 'Assigner des demandes', 'demandes'),
('demandes.delete', 'Supprimer des demandes', 'demandes'),
('demandes.sign', 'Signer les documents', 'demandes'),

-- Permissions honoraires
('honoraires.view', 'Voir les dossiers honoraires', 'honoraires'),
('honoraires.create', 'Créer des dossiers honoraires', 'honoraires'),
('honoraires.process', 'Traiter les dossiers honoraires', 'honoraires'),
('honoraires.payment', 'Gérer les paiements', 'honoraires'),
('honoraires.validate', 'Valider les dossiers', 'honoraires'),

-- Permissions logs
('logs.view', 'Voir les logs', 'logs'),
('logs.export', 'Exporter les logs', 'logs'),

-- Permissions sauvegardes
('backup.create', 'Créer des sauvegardes', 'backup'),
('backup.restore', 'Restaurer des sauvegardes', 'backup'),
('backup.delete', 'Supprimer des sauvegardes', 'backup'),

-- Permissions paramètres
('settings.view', 'Voir les paramètres', 'settings'),
('settings.edit', 'Modifier les paramètres', 'settings'),

-- Permissions rapports
('reports.view', 'Voir les rapports', 'reports'),
('reports.export', 'Exporter les rapports', 'reports');

-- Attribution de toutes les permissions à l'admin (role_id=1)
INSERT INTO role_permissions (role_id, permission_id)
SELECT 1, id FROM permissions;

-- Attribution des permissions au SAF (role_id=3)
INSERT INTO role_permissions (role_id, permission_id)
SELECT 3, id FROM permissions WHERE nom IN (
    'honoraires.view', 'honoraires.create', 'honoraires.process',
    'demandes.view', 'demandes.process'
);

-- Attribution des permissions au Doyen (role_id=7)
INSERT INTO role_permissions (role_id, permission_id)
SELECT 7, id FROM permissions WHERE nom IN (
    'demandes.view', 'demandes.process', 'demandes.sign',
    'honoraires.view', 'honoraires.validate'
);

-- Attribution des permissions au SGA (role_id=8)
INSERT INTO role_permissions (role_id, permission_id)
SELECT 8, id FROM permissions WHERE nom IN (
    'demandes.view', 'demandes.process', 'demandes.sign',
    'honoraires.view', 'honoraires.validate'
);

-- Attribution des permissions à l'Administrateur Budget (role_id=9)
INSERT INTO role_permissions (role_id, permission_id)
SELECT 9, id FROM permissions WHERE nom IN (
    'demandes.view', 'demandes.process',
    'honoraires.view', 'honoraires.validate', 'honoraires.budget'
);

-- Attribution des permissions au Recteur (role_id=10)
INSERT INTO role_permissions (role_id, permission_id)
SELECT 10, id FROM permissions WHERE nom IN (
    'demandes.view', 'demandes.process', 'demandes.sign',
    'honoraires.view', 'honoraires.validate'
);

-- Attribution des permissions au Comptable (role_id=4)
-- (Déplacé plus bas pour respecter l'ordre des rôles)
INSERT INTO role_permissions (role_id, permission_id)
SELECT 4, id FROM permissions WHERE nom IN (
    'demandes.view', 'demandes.process',
    'honoraires.view', 'honoraires.payment'
);

-- Insertion des années académiques
INSERT INTO annees_academiques (code, libelle, date_debut, date_fin, est_active) VALUES
('2023-2024', 'Année académique 2023-2024', '2023-10-01', '2024-07-31', FALSE),
('2024-2025', 'Année académique 2024-2025', '2024-10-01', '2025-07-31', TRUE),
('2025-2026', 'Année académique 2025-2026', '2025-10-01', '2026-07-31', FALSE);

-- Insertion des paramètres système
INSERT INTO parametres (cle, valeur, type, description) VALUES
('site.nom', 'ADUL - Suivi de Documents', 'text', 'Nom du site'),
('site.email', 'contact@ulpgl.cd', 'text', 'Email de contact'),
('site.telephone', '+243 123 456 789', 'text', 'Téléphone de contact'),
('site.logo', '/assets/img/logo.png', 'text', 'Chemin du logo'),

('securite.tentatives_max', '5', 'number', 'Nombre maximum de tentatives de connexion'),
('securite.blocage_duree', '30', 'number', 'Durée de blocage en minutes'),
('securite.session_duree', '7200', 'number', 'Durée de session en secondes'),
('securite.hash_cost', '12', 'number', 'Coût du hash bcrypt'),

('notifications.email_actif', 'true', 'boolean', 'Activer les notifications par email'),
('notifications.sms_actif', 'false', 'boolean', 'Activer les notifications SMS'),
('notifications.rappel_demandes', '48', 'number', 'Délai de rappel en heures'),

('backup.auto_frequence', 'daily', 'text', 'Fréquence des sauvegardes automatiques'),
('backup.auto_conserver', '30', 'number', 'Nombre de sauvegardes à conserver'),
('backup.chemin', '/backups/', 'text', 'Chemin des sauvegardes'),

('documents.taille_max', '5242880', 'number', 'Taille maximale des documents en octets'),
('documents.types_autorises', '["pdf","doc","docx","jpg","png"]', 'json', 'Types de fichiers autorisés'),
('documents.upload_dir', '/uploads/', 'text', 'Dossier d\'upload'),

('email.smtp_host', 'smtp.gmail.com', 'text', 'Serveur SMTP'),
('email.smtp_port', '587', 'number', 'Port SMTP'),
('email.smtp_secure', 'tls', 'text', 'Type de sécurité SMTP'),
('email.smtp_user', '', 'text', 'Utilisateur SMTP'),
('email.smtp_pass', '', 'text', 'Mot de passe SMTP'),
('email.from_name', 'ADUL', 'text', 'Nom de l\'expéditeur'),

('annee_academique.courante', '2024-2025', 'text', 'Année académique courante'),
('delai_traitement_default', '7', 'number', 'Délai de traitement par défaut en jours');

-- =====================================================
-- 9. CRÉATION DES UTILISATEURS PAR DÉFAUT
-- =====================================================

-- Mot de passe par défaut pour tous : "Password@123" (hashé)
-- Le hash correspond à: password_hash('Password@123', PASSWORD_BCRYPT, ['cost' => 12])

-- Admin
INSERT INTO utilisateurs (matricule, nom, prenom, email, password, role_id, est_actif, date_activation) VALUES
('ADMIN001', 'Admin', 'System', 'admin@ulpgl.cd', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2NifjsdKve', 1, TRUE, NOW());

-- Étudiant test
INSERT INTO utilisateurs (matricule, nom, prenom, email, password, role_id, est_actif, date_activation) VALUES
('ETU2024001', 'Dupont', 'Jean', 'jean.dupont@etudiant.ulpgl.cd', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2NifjsdKve', 2, TRUE, NOW()),
('ETU2024002', 'Mbala', 'Marie', 'marie.mbala@etudiant.ulpgl.cd', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2NifjsdKve', 2, TRUE, NOW()),
('ETU2024003', 'Kabasele', 'Paul', 'paul.kabasele@etudiant.ulpgl.cd', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2NifjsdKve', 2, TRUE, NOW());

-- SAF
INSERT INTO utilisateurs (matricule, nom, prenom, email, password, role_id, est_actif, date_activation) VALUES
('SAF001', 'Mbaki', 'Pierre', 'pierre.mbaki@ulpgl.cd', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2NifjsdKve', 3, TRUE, NOW()),
('SAF002', 'Lubala', 'Jeanne', 'jeanne.lubala@ulpgl.cd', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2NifjsdKve', 3, TRUE, NOW());

-- Comptable
INSERT INTO utilisateurs (matricule, nom, prenom, email, password, role_id, est_actif, date_activation) VALUES
('COMP001', 'Kabwe', 'Marie', 'marie.kabwe@ulpgl.cd', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2NifjsdKve', 4, TRUE, NOW()),
('COMP002', 'Tshimanga', 'Joseph', 'joseph.tshimanga@ulpgl.cd', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2NifjsdKve', 4, TRUE, NOW());

-- Bibliothèque
INSERT INTO utilisateurs (matricule, nom, prenom, email, password, role_id, est_actif, date_activation) VALUES
('BIB001', 'Lubaki', 'Paul', 'paul.lubaki@ulpgl.cd', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2NifjsdKve', 5, TRUE, NOW());

-- Direction Scolarité
INSERT INTO utilisateurs (matricule, nom, prenom, email, password, role_id, est_actif, date_activation) VALUES
('DS001', 'Tshibangu', 'Anne', 'anne.tshibangu@ulpgl.cd', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2NifjsdKve', 6, TRUE, NOW());

-- Doyen
INSERT INTO utilisateurs (matricule, nom, prenom, email, password, role_id, est_actif, date_activation) VALUES
('DOY001', 'Kalonji', 'Jean-Pierre', 'jp.kalonji@ulpgl.cd', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2NifjsdKve', 7, TRUE, NOW());

-- SGA
INSERT INTO utilisateurs (matricule, nom, prenom, email, password, role_id, est_actif, date_activation) VALUES
('SGA001', 'Mukendi', 'Joseph', 'joseph.mukendi@ulpgl.cd', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2NifjsdKve', 8, TRUE, NOW());

-- =====================================================
-- 10. DONNÉES DE TEST (ENSEIGNANTS ET DEMANDES)
-- =====================================================

-- Insertion d'enseignants pour les tests
INSERT INTO enseignants (nom, prenom, email, telephone, grade, specialite) VALUES
('Kazadi', 'Albert', 'albert.kazadi@ulpgl.cd', '+243812345678', 'Professeur', 'Mathématiques'),
('Mwamba', 'Béatrice', 'beatrice.mwamba@ulpgl.cd', '+243823456789', 'Chef de travaux', 'Physique'),
('Ilunga', 'Charles', 'charles.ilunga@ulpgl.cd', '+243834567890', 'Assistant', 'Informatique'),
('Ngoie', 'Denise', 'denise.ngoie@ulpgl.cd', '+243845678901', 'Professeur', 'Chimie'),
('Tshilombo', 'Eric', 'eric.tshilombo@ulpgl.cd', '+243856789012', 'Professeur ordinaire', 'Biologie');

-- Insertion de demandes de test
INSERT INTO demandes (reference, etudiant_id, description, statut, priorite, annee_academique_id, date_soumission) VALUES
('DEM-2024-001', 2, 'Demande de relevé de notes pour le premier semestre 2023-2024', 'en_attente_saf', 'normale', 1, DATE_SUB(NOW(), INTERVAL 5 DAY)),
('DEM-2024-002', 3, 'Besoin du relevé de notes pour inscription master', 'en_attente_comptable', 'haute', 1, DATE_SUB(NOW(), INTERVAL 3 DAY)),
('DEM-2024-003', 4, 'Relevé de notes pour dossier de bourse', 'en_attente_doyen', 'urgente', 2, DATE_SUB(NOW(), INTERVAL 2 DAY)),
('DEM-2024-004', 2, 'Demande de relevé pour année complète', 'finalise', 'normale', 2, DATE_SUB(NOW(), INTERVAL 10 DAY)),
('DEM-2024-005', 3, 'Relevé de notes pour attestation de réussite', 'rejete', 'basse', 2, DATE_SUB(NOW(), INTERVAL 7 DAY));

-- Insertion de validations pour les demandes
INSERT INTO validations (demande_id, validateur_id, role_validateur, action, commentaire, date_action) VALUES
(4, 5, 'saf', 'valide', 'Dossier complet', DATE_SUB(NOW(), INTERVAL 9 DAY)),
(4, 7, 'comptable', 'valide', 'Paiement vérifié', DATE_SUB(NOW(), INTERVAL 8 DAY)),
(4, 8, 'bibliotheque', 'valide', 'Pas de livres en retard', DATE_SUB(NOW(), INTERVAL 7 DAY)),
(4, 9, 'direction_scolarite', 'traite', 'Document généré', DATE_SUB(NOW(), INTERVAL 6 DAY)),
(4, 10, 'doyen', 'signature', 'Signé', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(4, 11, 'sga', 'signature', 'Signature finale apposée', DATE_SUB(NOW(), INTERVAL 4 DAY)),
(5, 5, 'saf', 'rejete', 'Document manquant', DATE_SUB(NOW(), INTERVAL 6 DAY));

-- Insertion de dossiers honoraires de test
INSERT INTO dossiers_honoraires (reference, enseignant_id, unite_enseignement, prix_horaire, nombre_heures, prix_total, statut, cree_par, date_creation) VALUES
('HON-2024-001', 1, 'Mathématiques L1', 5000.00, 30, 150000.00, 'paye', 5, DATE_SUB(NOW(), INTERVAL 15 DAY)),
('HON-2024-002', 2, 'Physique L2', 5500.00, 25, 137500.00, 'en_attente_comptable', 5, DATE_SUB(NOW(), INTERVAL 10 DAY)),
('HON-2024-003', 3, 'Programmation L3', 6000.00, 40, 240000.00, 'en_attente_sga', 6, DATE_SUB(NOW(), INTERVAL 5 DAY)),
('HON-2024-004', 4, 'Chimie L1', 5200.00, 35, 182000.00, 'en_attente_doyen', 5, DATE_SUB(NOW(), INTERVAL 3 DAY)),
('HON-2024-005', 5, 'Biologie L2', 5800.00, 30, 174000.00, 'brouillon', 6, DATE_SUB(NOW(), INTERVAL 1 DAY));

-- Insertion de paiements
INSERT INTO paiements_honoraires (dossier_id, montant, mode_paiement, reference_paiement, date_paiement, comptable_id, statut) VALUES
(1, 150000.00, 'virement', 'VIR-2024-001', DATE_SUB(NOW(), INTERVAL 5 DAY), 7, 'effectue');

-- Insertion de validations pour honoraires
INSERT INTO validations_honoraires (dossier_id, validateur_id, role_validateur, action, commentaire, date_action) VALUES
(1, 10, 'doyen', 'valide', 'Conforme', DATE_SUB(NOW(), INTERVAL 12 DAY)),
(1, 11, 'sga', 'valide', 'Approuvé', DATE_SUB(NOW(), INTERVAL 10 DAY)),
(2, 10, 'doyen', 'valide', 'OK', DATE_SUB(NOW(), INTERVAL 8 DAY)),
(2, 11, 'sga', 'valide', 'Transmis à comptabilité', DATE_SUB(NOW(), INTERVAL 7 DAY)),
(3, 10, 'doyen', 'valide', 'Validé', DATE_SUB(NOW(), INTERVAL 4 DAY));

-- =====================================================
-- 11. CRÉATION DES VUES UTILES
-- =====================================================

-- Vue des demandes avec informations complètes
CREATE VIEW v_demandes_completes AS
SELECT 
    d.*,
    e.nom as etudiant_nom,
    e.prenom as etudiant_prenom,
    e.matricule as etudiant_matricule,
    e.email as etudiant_email,
    a.libelle as annee_academique,
    (SELECT COUNT(*) FROM validations v WHERE v.demande_id = d.id) as nb_validations,
    (SELECT COUNT(*) FROM documents doc WHERE doc.demande_id = d.id) as nb_documents,
    CASE 
        WHEN d.statut = 'finalise' THEN 'Terminé'
        WHEN d.statut LIKE 'en_attente_%' THEN 'En cours'
        WHEN d.statut = 'rejete' THEN 'Rejeté'
        ELSE d.statut
    END as statut_libelle
FROM demandes d
JOIN utilisateurs e ON d.etudiant_id = e.id
LEFT JOIN annees_academiques a ON d.annee_academique_id = a.id;

-- Vue des dossiers honoraires complets
CREATE VIEW v_honoraires_complets AS
SELECT 
    h.*,
    e.nom as enseignant_nom,
    e.prenom as enseignant_prenom,
    e.email as enseignant_email,
    e.grade,
    u.nom as createur_nom,
    u.prenom as createur_prenom,
    p.montant as montant_paye,
    p.date_paiement,
    p.mode_paiement,
    p.reference_paiement,
    (SELECT COUNT(*) FROM validations_honoraires v WHERE v.dossier_id = h.id) as nb_validations
FROM dossiers_honoraires h
JOIN enseignants e ON h.enseignant_id = e.id
JOIN utilisateurs u ON h.cree_par = u.id
LEFT JOIN paiements_honoraires p ON h.id = p.dossier_id;

-- Vue des statistiques utilisateurs
CREATE VIEW v_stats_utilisateurs AS
SELECT 
    r.nom as role_nom,
    COUNT(u.id) as total,
    SUM(CASE WHEN u.est_actif = 1 THEN 1 ELSE 0 END) as actifs,
    SUM(CASE WHEN u.est_actif = 0 THEN 1 ELSE 0 END) as inactifs,
    MAX(u.date_creation) as dernier_ajout
FROM roles r
LEFT JOIN utilisateurs u ON r.id = u.role_id
GROUP BY r.id, r.nom;

-- =====================================================
-- 14. CRÉATION DES INDEX POUR OPTIMISATION
-- =====================================================

-- Index supplémentaires pour améliorer les performances
CREATE INDEX idx_demandes_statut_date ON demandes(statut, date_soumission);
CREATE INDEX idx_demandes_etudiant_statut ON demandes(etudiant_id, statut);
CREATE INDEX idx_validations_demande_date ON validations(demande_id, date_action);
CREATE INDEX idx_honoraires_statut_date ON dossiers_honoraires(statut, date_creation);
CREATE INDEX idx_honoraires_enseignant ON dossiers_honoraires(enseignant_id);
CREATE INDEX idx_notifications_user_lu ON notifications(user_id, est_lu, date_creation);
CREATE INDEX idx_logs_user_date ON logs(user_id, date_log);
CREATE INDEX idx_logs_action_date ON logs(action, date_log);

-- =====================================================
-- 16. UTILISATEURS ET PRIVILÈGES
-- =====================================================

-- Création d'un utilisateur MySQL dédié à l'application
-- (À exécuter séparément avec les privilèges root)
/*
CREATE USER IF NOT EXISTS 'ulpgl_app'@'localhost' IDENTIFIED BY 'MotDePasseFort123!';
GRANT SELECT, INSERT, UPDATE, DELETE ON ulpgl_document_tracking.* TO 'ulpgl_app'@'localhost';
GRANT EXECUTE ON ulpgl_document_tracking.* TO 'ulpgl_app'@'localhost';
FLUSH PRIVILEGES;
*/

-- =====================================================
-- FIN DU SCRIPT
-- =====================================================

-- Message de confirmation
SELECT 'Base de données ULPGL-Goma créée avec succès !' as Message;