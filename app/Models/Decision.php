<?php

class Decision
{
    private PDO $db;

    // Transitions autorisées : état actuel => états possibles
    const TRANSITIONS = [
        'draft'     => ['pending', 'cancelled'],
        'pending'   => ['approved', 'rejected', 'cancelled'],
        'approved'  => [],
        'rejected'  => ['draft'], 
        'cancelled' => ['draft'], 
    ];

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM decisions WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByProject(int $projectId): array
    {
        $stmt = $this->db->prepare('SELECT d.*, u.name as author_name FROM decisions d JOIN users u ON d.user_id = u.id WHERE d.project_id = ? ORDER BY d.created_at DESC');
        $stmt->execute([$projectId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(int $projectId, int $userId, string $title, string $description): int
    {
        $stmt = $this->db->prepare('INSERT INTO decisions (project_id, user_id, title, description, status) VALUES (?, ?, ?, ?, \'draft\')');
        $stmt->execute([$projectId, $userId, $title, $description]);
        $id = (int) $this->db->lastInsertId();

        // Logger la création
        $log = new DecisionLog();
        $log->add($id, $userId, null, 'draft', 'Décision créée');

        return $id;
    }

    public function transition(int $id, int $userId, string $newStatus, string $comment = ''): bool
    {
        $decision = $this->findById($id);
        if (!$decision) return false;

        $currentStatus = $decision['status'];

        // Vérifier que la transition est autorisée
        if (!in_array($newStatus, self::TRANSITIONS[$currentStatus] ?? [])) {
            throw new Exception("Transition '{$currentStatus}' → '{$newStatus}' non autorisée.");
        }

        // Mettre à jour le statut
        $stmt = $this->db->prepare('UPDATE decisions SET status = ? WHERE id = ?');
        $stmt->execute([$newStatus, $id]);

        // Logger OBLIGATOIREMENT le changement
        $log = new DecisionLog();
        $log->add($id, $userId, $currentStatus, $newStatus, $comment);

        return true;
    }

    public function canDelete(int $id): bool
    {
        $decision = $this->findById($id);
        return $decision && !in_array($decision['status'], ['pending', 'approved']);
    }

    public function delete(int $id): bool
    {
        if (!$this->canDelete($id)) {
            throw new Exception("Cette décision ne peut pas être supprimée.");
        }
        $stmt = $this->db->prepare('DELETE FROM decisions WHERE id = ?');
        return $stmt->execute([$id]);
    }
}