<?php
require_once "Database.php";

class Student extends Database {
    private $table = "students";

    public function addStudent($name, $email) {
        $query = "INSERT INTO $this->table (name, email) VALUES (?, ?)";
        return $this->create($query, [$name, $email]);
    }

    public function getStudents() {
        $query = "SELECT * FROM $this->table";
        return $this->read($query);
    }

    public function getStudentById($id) {
        $query = "SELECT * FROM $this->table WHERE id = ?";
        $result = $this->read($query, [$id]);
        return $result ? $result[0] : null;
    }

    public function updateStudent($id, $name, $email) {
        $query = "UPDATE $this->table SET name = ?, email = ? WHERE id = ?";
        return $this->update($query, [$name, $email, $id]);
    }

    public function deleteStudent($id) {
        $query = "DELETE FROM $this->table WHERE id = ?";
        return $this->delete($query, [$id]);
    }
}
