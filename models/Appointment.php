<?php
class Appointment
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // READ: appointments of one patient
    public function forUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT a.*, d.name AS doctor_name, d.specialty
             FROM appointments a
             JOIN doctors d ON d.id = a.doctor_id
             WHERE a.user_id = ?
             ORDER BY a.`date`, a.`time`'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    // READ: all appointments (admin)
    public function all(): array
    {
        return $this->pdo->query(
            'SELECT a.*, d.name AS doctor_name, d.specialty, u.name AS patient_name
             FROM appointments a
             JOIN doctors d ON d.id = a.doctor_id
             JOIN users u ON u.id = a.user_id
             ORDER BY a.`date`, a.`time`'
        )->fetchAll();
    }

    public function find(int $id)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM appointments WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // CREATE
    public function create(int $userId, int $doctorId, string $date, string $time, string $notes): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO appointments (user_id, doctor_id, `date`, `time`, notes) VALUES (?, ?, ?, ?, ?)'
        );
        return $stmt->execute([$userId, $doctorId, $date, $time, $notes ?: null]);
    }

    // UPDATE (an edited appointment goes back to "pending")
    public function update(int $id, int $doctorId, string $date, string $time, string $notes): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE appointments SET doctor_id = ?, `date` = ?, `time` = ?, notes = ?, status = "pending" WHERE id = ?'
        );
        return $stmt->execute([$doctorId, $date, $time, $notes ?: null, $id]);
    }

    public function setStatus(int $id, string $status): bool
    {
        $stmt = $this->pdo->prepare('UPDATE appointments SET status = ? WHERE id = ?');
        return $stmt->execute([$status, $id]);
    }

    // DELETE
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM appointments WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function slotTaken(int $doctorId, string $date, string $time, int $excludeId = 0): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND `date` = ? AND `time` = ? AND id <> ?'
        );
        $stmt->execute([$doctorId, $date, $time, $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
