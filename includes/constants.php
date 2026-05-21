<?php
// Statuts possibles pour une demande
define('STATUT_EN_ATTENTE_SAF', 'en_attente_saf');
define('STATUT_EN_ATTENTE_COMPTABLE', 'en_attente_comptable');
define('STATUT_EN_ATTENTE_BIBLIOTHEQUE', 'en_attente_bibliotheque');
define('STATUT_EN_ATTENTE_SCOLARITE', 'en_attente_scolarite');
define('STATUT_EN_ATTENTE_DOYEN', 'en_attente_doyen');
define('STATUT_EN_ATTENTE_SGA', 'en_attente_sga');
define('STATUT_EN_ATTENTE_AB', 'en_attente_ab');
define('STATUT_EN_ATTENTE_RECTEUR', 'en_attente_recteur');
define('STATUT_VALIDE', 'valide');
define('STATUT_REJETE', 'rejete');
define('STATUT_FINALISE', 'finalise');
define('STATUT_PAYE', 'paye');

// Mapping des rôles vers IDs
define('ROLE_ETUDIANT', 1);
define('ROLE_SAF', 2);
define('ROLE_COMPTABLE', 3);
define('ROLE_BIBLIOTHEQUE', 4);
define('ROLE_DIRECTION_SCOLARITE', 5);
define('ROLE_DOYEN', 6);
define('ROLE_SGA', 7);
define('ROLE_ADMIN_BUDGET', 8);
define('ROLE_RECTEUR', 9);

// Types de documents
define('DOC_RELEVE_NOTES', 'releve_notes');
define('DOC_ATTESTATION', 'attestation');
define('DOC_DIPLOME', 'diplome');

// Messages d'erreur
define('ERR_CONNEXION', 'Erreur de connexion à la base de données');
define('ERR_PERMISSION', 'Vous n\'avez pas les permissions nécessaires');
define('ERR_DEMANDE_INTROUVABLE', 'Demande introuvable');
define('ERR_UPLOAD', 'Erreur lors du téléchargement du fichier');
?>