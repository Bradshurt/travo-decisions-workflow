<?php

class DecisionLog
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function add(int $decisionId, int $userId, ?string $oldStatus, string $newStatus, string $comment = ''): void
    {
        $stmt = $this->db->prepare('INSERT INTO decision_logs (decision_id, user_id, old_status, new_status, comment) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$decisionId, $userId, $oldStatus, $newStatus, $comment]);
    }

    public function findByDecision(int $decisionId): array
    {
        $stmt = $this->db->prepare('SELECT dl.*, u.name as author_name FROM decision_logs dl JOIN users u ON dl.user_id = u.id WHERE dl.decision_id = ? ORDER BY dl.created_at ASC');
        $stmt->execute([$decisionId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}