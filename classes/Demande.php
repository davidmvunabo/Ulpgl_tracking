<?php
require_once 'Database.php';
require_once 'NotificationManager.php';

class Demande {
    private $db;
    
    private $notificationManager;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->notificationManager = new NotificationManager();
    }
    
    
    public function getDemandesByUser($user_id, $role) {
        if ($role === 'etudiant') {
            $sql = "SELECT d.*, 
                    TIMESTAMPDIFF(HOUR, d.date_soumission, NOW()) as heures_ecoulees
                    FROM demandes d 
                    WHERE d.etudiant_id = :user_id 
                    ORDER BY d.date_soumission DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':user_id' => $user_id]);
        } else {
            // Logique pour les validateurs (retourner uniquement les demandes en attente de leur validation)
            // Gestion du cas spécifique de la direction scolarité
            if ($role === 'direction_scolarite') {
                $statut_attendu = 'en_attente_scolarite';
            } else {
                $statut_attendu = 'en_attente_' . $role;
            }
            
            $sql = "SELECT d.*, u.nom, u.prenom, u.matricule 
                    FROM demandes d 
                    JOIN utilisateurs u ON d.etudiant_id = u.id 
                    WHERE d.statut = :statut_attendu 
                    ORDER BY d.date_soumission DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':statut_attendu' => $statut_attendu]);
        }
        
        return $stmt->fetchAll();
    }
    
    public function getDemandeById($id) {
        $sql = "SELECT d.*, u.nom, u.prenom, u.matricule, u.email, u.telephone,
                d.preuve_fichier as proof_file, d.preuve_nom_fichier as proof_nom_fichier,
                d.preuve_type_fichier as proof_type, d.preuve_taille as proof_taille,
                d.preuve_date_upload as proof_date_upload
                FROM demandes d 
                JOIN utilisateurs u ON d.etudiant_id = u.id 
                WHERE d.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    
    
    public function creer($etudiant_id, $description, $faculte, $filiere, $promotion, $proof_file = null, $proof_filename = null, $proof_filetype = null, $proof_filesize = null) {
        try {
            $this->db->beginTransaction();
            
            $reference = 'DEM-' . date('Ymd') . '-' . uniqid();
            
            $sql = "INSERT INTO demandes (reference, etudiant_id, description, faculte, filiere, promotion, preuve_fichier, preuve_nom_fichier, preuve_type_fichier, preuve_taille, preuve_date_upload, statut) 
                    VALUES (:reference, :etudiant_id, :description, :faculte, :filiere, :promotion, :proof_file, :proof_filename, :proof_filetype, :proof_filesize, NOW(), 'en_attente_saf')";
            
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                ':reference' => $reference,
                ':etudiant_id' => $etudiant_id,
                ':description' => $description,
                ':faculte' => $faculte,
                ':filiere' => $filiere,
                ':promotion' => $promotion,
                ':proof_file' => $proof_file,
                ':proof_filename' => $proof_filename,
                ':proof_filetype' => $proof_filetype,
                ':proof_filesize' => $proof_filesize
            ]);
            
            if ($result) {
                $demande_id = $this->db->lastInsertId();
                
                // Envoyer les notifications
                $this->notificationManager->notifyNewDemande($demande_id, $etudiant_id, $reference);
                
                $this->db->commit();
                return true;
            }
            
            $this->db->rollBack();
            return false;
            
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Erreur création demande: " . $e->getMessage());
            return false;
        }
    }
    
    public function traiter($demande_id, $validateur_id, $role, $action, $commentaire = null) {
        try {
            $this->db->beginTransaction();
            
            // Récupérer les infos nécessaires
            $sql = "SELECT d.*, u.nom, u.prenom, u.email 
                    FROM demandes d
                    JOIN utilisateurs u ON d.etudiant_id = u.id
                    WHERE d.id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $demande_id]);
            $demande = $stmt->fetch();
            
            if (!$demande) {
                throw new Exception("Demande non trouvée");
            }
            
            // Récupérer le nom du validateur
            $sql = "SELECT nom, prenom FROM utilisateurs WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $validateur_id]);
            $validateur = $stmt->fetch();
            $validateur_nom = $validateur['prenom'] . ' ' . $validateur['nom'];
            
            // Déterminer le prochain statut
            $prochain_statut = $this->getProchainStatut($role, $action, $demande_id);
            
            // Mettre à jour la demande
            $sql = "UPDATE demandes SET statut = :statut, commentaire = :commentaire 
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':statut' => $prochain_statut,
                ':commentaire' => $commentaire,
                ':id' => $demande_id
            ]);
            
            // Enregistrer la validation
            $sql = "INSERT INTO validations (demande_id, validateur_id, role_validateur, action, commentaire) 
                    VALUES (:demande_id, :validateur_id, :role, :action, :commentaire)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':demande_id' => $demande_id,
                ':validateur_id' => $validateur_id,
                ':role' => $role,
                ':action' => $action,
                ':commentaire' => $commentaire
            ]);
            
            // Envoyer les notifications
            $this->notificationManager->notifyValidation(
                $demande_id,
                $validateur_nom,
                $role,
                $action,
                $demande['etudiant_id'],
                $demande['reference']
            );
            
            $this->db->commit();
            return true;
            
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Erreur traitement demande: " . $e->getMessage());
            return false;
        }
    }
    private function getProchainStatut($role, $action, $demande_id) {
        if ($action === 'rejete') {
            return 'rejete';
        }
        
        // Obtenir le statut actuel
        $sql = "SELECT statut FROM demandes WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $demande_id]);
        $statut_actuel = $stmt->fetchColumn();
        
        // Logique de progression
        $progression = [
            'saf' => 'en_attente_comptable',
            'comptable' => 'en_attente_bibliotheque',
            'bibliotheque' => 'en_attente_scolarite',
            'direction_scolarite' => 'en_attente_doyen',
            'doyen' => 'en_attente_sga',
            'sga' => 'finalise'
        ];
        
        return isset($progression[$role]) ? $progression[$role] : $statut_actuel;
    }
}
?>