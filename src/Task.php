<?php

require_once __DIR__ . '/Database.php';

class Task {
    private PDO $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getAll(): array {
        return $this->db->query("SELECT * FROM tasks ORDER BY created_at DESC")->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): array {
        $stmt = $this->db->prepare(
            "INSERT INTO tasks (title, description, status, priority) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['title'],
            $data['description'] ?? '',
            $data['status']      ?? 'pending',
            $data['priority']    ?? 'medium',
        ]);
        return $this->getById((int) $this->db->lastInsertId());
    }

    public function update(int $id, array $data): array|false {
        $task = $this->getById($id);
        if (!$task) return false;

        $stmt = $this->db->prepare(
            "UPDATE tasks SET title=?, description=?, status=?, priority=? WHERE id=?"
        );
        $stmt->execute([
            $data['title']       ?? $task['title'],
            $data['description'] ?? $task['description'],
            $data['status']      ?? $task['status'],
            $data['priority']    ?? $task['priority'],
            $id,
        ]);
        return $this->getById($id);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }
}
