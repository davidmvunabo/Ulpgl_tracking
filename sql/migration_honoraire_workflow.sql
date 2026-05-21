-- =====================================================
-- MIGRATION: Nouveau flux de travail dossier honoraire
-- Ajout des rôles Administrateur Budget et Recteur
-- =====================================================

-- 1. Ajouter les nouveaux rôles
INSERT INTO roles (nom, description) VALUES 
('admin_budget', 'Administrateur du Budget - validation budgétaire'),
('recteur', 'Recteur - validation finale')
ON DUPLICATE KEY UPDATE description = VALUES(description);

-- 2. Récupérer les IDs des nouveaux rôles
SET @role_ab = (SELECT id FROM roles WHERE nom = 'admin_budget');
SET @role_recteur = (SELECT id FROM roles WHERE nom = 'recteur');

-- 3. Ajouter les permissions pour admin_budget
INSERT INTO role_permissions (role_id, permission_id)
SELECT @role_ab, id FROM permissions WHERE nom IN (
    'honoraires.view', 'honoraires.validate'
) ON DUPLICATE KEY UPDATE role_id = role_id;

-- 4. Ajouter les permissions pour recteur
INSERT INTO role_permissions (role_id, permission_id)
SELECT @role_recteur, id FROM permissions WHERE nom IN (
    'honoraires.view', 'honoraires.validate'
) ON DUPLICATE KEY UPDATE role_id = role_id;

-- 5. Mettre à jour la colonne statut pour accepter les nouveaux statuts
ALTER TABLE dossiers_honoraires MODIFY COLUMN statut ENUM(
    'brouillon', 
    'en_attente_doyen', 
    'en_attente_sga', 
    'en_attente_ab',
    'en_attente_recteur',
    'en_attente_comptable', 
    'valide', 
    'rejete', 
    'paye'
) DEFAULT 'brouillon';

-- 6. Créer des utilisateurs de test pour les nouveaux rôles (optionnel)
-- Administrateur Budget
-- INSERT INTO utilisateurs (matricule, nom, prenom, email, password, role_id, est_actif, date_activation) VALUES
-- ('AB001', 'Budget', 'Admin', 'admin.budget@ulpgl.cd', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2NifjsdKve', @role_ab, TRUE, NOW());

-- Recteur
-- INSERT INTO utilisateurs (matricule, nom, prenom, email, password, role_id, est_actif, date_activation) VALUES
-- ('RECT001', 'Recteur', 'Université', 'recteur@ulpgl.cd', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2NifjsdKve', @role_recteur, TRUE, NOW());

-- Message de confirmation
SELECT 'Migration terminée avec succès !' as Message;
