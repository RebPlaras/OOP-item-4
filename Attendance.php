<?php
require_once "Database.php";

class Attendance extends Database {
    private $table = "attendance";

    public function markAttendance($student_id, $status) {
        $query = "INSERT INTO $this->table (student_id, status, date) VALUES (?, ?, NOW())";
        return $this->create($query, [$student_id, $status]);
    }

    public function getAttendance() {
        $query = "SELECT a.id, s.name, a.status, a.date 
                  FROM $this->table a 
                  JOIN students s ON a.student_id = s.id 
                  ORDER BY a.date DESC";
        return $this->read($query);
    }
}
