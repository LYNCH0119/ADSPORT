<?php
class Project {
    private $conn;
    private $table = "project";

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
        $query = "INSERT INTO {$this->table} (info_id, project, title, desciption)
                  VALUES (:info_id, :project, :title, :desciption)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }

    public function update($proj_id, $data) {
        $query = "UPDATE {$this->table}
                  SET project = :project, title = :title, desciption = :desciption
                  WHERE proj_id = :proj_id";
        $stmt = $this->conn->prepare($query);
        $data['proj_id'] = $proj_id;
        return $stmt->execute($data);
    }

    public function delete($proj_id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE proj_id = :proj_id");
        $stmt->bindParam(':proj_id', $proj_id);
        return $stmt->execute();
    }
}
?>
