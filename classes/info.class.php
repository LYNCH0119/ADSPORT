<?php
class Info {
    private $conn;
    private $table = "info";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT * FROM {$this->table} ORDER BY info_id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create($data) {
        $query = "INSERT INTO {$this->table}
                  (birthday, section, bio, contact, address, email, linkedIn, github, insta, elem, elemGrad, jhigh, jhighGrad, shigh, shighGrad, college, collgeGrad, fName, Lname)
                  VALUES
                  (:birthday, :section, :bio, :contact, :address, :email, :linkedIn, :github, :insta, :elem, :elemGrad, :jhigh, :jhighGrad, :shigh, :shighGrad, :college, :collgeGrad, :fName, :Lname)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }

    public function update($id, $data) {
        $query = "UPDATE {$this->table} SET
                  bio = :bio, contact = :contact, address = :address, email = :email
                  WHERE info_id = :id";
        $stmt = $this->conn->prepare($query);
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE info_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
