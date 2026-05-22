<?php

class Job {
    private $conn;
    private $table = "jobs";

    public function __construct($db) {
        $this->conn = $db;
    }

    // 🔹 Get all jobs
public function getAll($search = null, $status = null) {

    $query = "SELECT * FROM " . $this->table . " WHERE 1=1";
    $params = [];

    if (!empty($search)) {
        $query .= " AND (company LIKE :search OR title LIKE :search)";
        $params[':search'] = '%' . $search . '%';
    }

    if (!empty($status)) {
        $query .= " AND status = :status";
        $params[':status'] = $status;
    }

    $query .= " ORDER BY created_at DESC";

    $stmt = $this->conn->prepare($query);
    $stmt->execute($params);

    return $stmt;
}
    // 🔹 Create new job
    public function create($data) {
        $query = "INSERT INTO " . $this->table . "
            (company, title, status, applied_date, notes)
            VALUES (:company, :title, :status, :applied_date, :notes)";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':company' => $data['company'],
            ':title' => $data['title'],
            ':status' => $data['status'],
            ':applied_date' => $data['applied_date'],
            ':notes' => $data['notes']
        ]);
    }

    // 🔹 Get single job
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 🔹 Update job
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . "
            SET company = :company,
                title = :title,
                status = :status,
                applied_date = :applied_date,
                notes = :notes
            WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':company' => $data['company'],
            ':title' => $data['title'],
            ':status' => $data['status'],
            ':applied_date' => $data['applied_date'],
            ':notes' => $data['notes'],
            ':id' => $id
        ]);
    }

    // 🔹 Delete job
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([':id' => $id]);
    }

    // 🔹 Get dashboard stats
public function getStats() {
    $query = "
        SELECT 
            COUNT(*) as total,
            SUM(status = 'Applied') as applied,
            SUM(status = 'Interview') as interview,
            SUM(status = 'Rejected') as rejected,
            SUM(status = 'Offer') as offer_count
        FROM " . $this->table;

    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
}