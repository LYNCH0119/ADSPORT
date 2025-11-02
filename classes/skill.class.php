<?php
class Skill {
    private $conn;
    private $table = "skill";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll($info_id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE info_id = :info_id");
        $stmt->bindParam(':info_id', $info_id);
        $stmt->execute();
        return $stmt;
    }

    public function create($data) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (info_id, skills)
                                      VALUES (:info_id, :skills)");
        return $stmt->execute($data);
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET skills = :skills WHERE skill_id = :id");
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE skill_id = :id");
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
