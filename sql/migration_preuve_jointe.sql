-- =====================================================
-- MIGRATION: Ajout du support des preuves jointes aux demandes
-- Date: 2026-03-27
-- =====================================================

-- Ajout des colonnes pour la preuve jointe dans la table demandes
ALTER TABLE demandes 
ADD COLUMN preuve_fichier VARCHAR(500) NULL COMMENT 'Chemin du fichier de preuve joint par l\'étudiant',
ADD COLUMN preuve_nom_fichier VARCHAR(255) NULL COMMENT 'Nom original du fichier de preuve',
ADD COLUMN preuve_type_fichier VARCHAR(50) NULL COMMENT 'Type MIME du fichier de preuve',
ADD COLUMN preuve_taille INT NULL COMMENT 'Taille du fichier de preuve en octets',
ADD COLUMN preuve_date_upload TIMESTAMP NULL COMMENT 'Date d\'upload du fichier de preuve';

-- Index pour optimiser les requêtes sur les preuves
CREATE INDEX idx_demandes_preuve ON demandes(preuve_fichier);

-- Message de confirmation
SELECT 'Migration preuve_jointe réussie: colonnes ajoutées à la table demandes' as Message;
