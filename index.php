<?php
require_once "Student.php";
$student = new Student();
$students = $student->getStudents();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>
    <h2>Student List</h2>
    <a href="create_student.php">+ Add Student</a>
    <table border="1" cellpadding="8">
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>
        <?php foreach ($students as $s): ?>
            <tr>
                <td><?= $s['id'] ?></td>
                <td><?= $s['name'] ?></td>
                <td><?= $s['email'] ?></td>
                <td>
                    <a href="update_student.php?id=<?= $s['id'] ?>">Edit</a> | 
                    <a href="delete_student.php?id=<?= $s['id'] ?>" onclick="return confirm('Delete?')">🗑 Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="view_attendance.php">View Attendance</a>
</body>
</html>
