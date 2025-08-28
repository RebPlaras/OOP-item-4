<?php
require_once "Attendance.php";
require_once "Student.php";

$attendance = new Attendance();
$student = new Student();
$students = $student->getStudents();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $attendance->markAttendance($_POST['student_id'], $_POST['status']);
    header("Location: view_attendance.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Mark Attendance</title></head>
<body>
    <h2>Mark Attendance</h2>
    <form method="post">
        Student: 
        <select name="student_id">
            <?php foreach ($students as $s): ?>
                <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
            <?php endforeach; ?>
        </select><br><br>

        Status: 
        <select name="status">
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
        </select><br><br>

        <button type="submit">Save</button>
    </form>
    <br><a href="view_attendance.php">⬅ Back</a>
</body>
</html>
