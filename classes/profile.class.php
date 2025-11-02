<?php
class Profile {
    private $conn;
    private $table = "profile";

    public function __construct($db) {
        $this->conn = $db;
    }

    // READ all or by info_id
    public function readAll($info_id = null) {
        if ($info_id) {
            $query = "SELECT p.profile_id, i.fName, i.Lname, i.bio, i.email, i.github, i.linkedIn
                      FROM {$this->table} p
                      JOIN info i ON p.info_id = i.info_id
                      WHERE p.info_id = :info_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':info_id', $info_id);
        } else {
            $query = "SELECT p.profile_id, i.fName, i.Lname, i.bio, i.email, i.github, i.linkedIn
                      FROM {$this->table} p
                      JOIN info i ON p.info_id = i.info_id";
            $stmt = $this->conn->prepare($query);
        }
        $stmt->execute();
        return $stmt;
    }

    // CREATE new profile
    public function create($data) {
        $query = "INSERT INTO {$this->table} (info_id) VALUES (:info_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':info_id', $data['info_id']);
        return $stmt->execute();
    }

    // UPDATE profile (change linked info_id)
    public function update($id, $data) {
        $query = "UPDATE {$this->table} SET info_id = :info_id WHERE profile_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':info_id', $data['info_id']);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // DELETE profile
    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE profile_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
