<?php
require_once "Student.php";
$student = new Student();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student->addStudent($_POST['name'], $_POST['email']);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Student</title></head>
<body>
    <h2>Add Student</h2>
    <form method="post">
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        <button type="submit">Save</button>
    </form>
    <br><a href="index.php">Back</a>
</body>
</html>
