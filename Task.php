<?php
require 'db.php';
 
class Task {
    private $conn;
    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        $result = mysqli_query($this->conn, "SELECT * FROM tasks");

        if($result){
            return mysqli_fetch_all($result, MYSQLI_ASSOC);    
        }else{
            return $result;
        }
        
    }

    public function get($id) {
        $stmt = mysqli_prepare($this->conn, "SELECT * FROM tasks WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    public function create($title, $description, $status) {
        $stmt = mysqli_prepare($this->conn, "INSERT INTO tasks (title, description, status) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $title, $description, $status);
        return mysqli_stmt_execute($stmt);
    }

    public function update($id, $title, $description, $status) {
        $stmt = mysqli_prepare($this->conn, "UPDATE tasks SET title=?, description=?, status=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sssi", $title, $description, $status, $id);
        return mysqli_stmt_execute($stmt);
    }

    public function delete($id) {
        $stmt = mysqli_prepare($this->conn, "DELETE FROM tasks WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }
}
?>
