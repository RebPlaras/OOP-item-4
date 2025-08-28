<?php
require_once "Attendance.php";
$attendance = new Attendance();
$records = $attendance->getAttendance();
?>
<!DOCTYPE html>
<html>
<head><title>Attendance Records</title></head>
<body>
    <h2>Attendance Records</h2>
    <a href="create_attendance.php">Mark Attendance</a>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
        <?php foreach ($records as $r): ?>
            <tr>
                <td><?= $r['id'] ?></td>
                <td><?= $r['name'] ?></td>
                <td><?= $r['status'] ?></td>
                <td><?= $r['date'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <br><a href="index.php">⬅ Back</a>
</body>
</html>
