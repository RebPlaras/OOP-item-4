<?php
require_once "Student.php";
$student = new Student();
$data = $student->getStudentById($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student->updateStudent($_GET['id'], $_POST['name'], $_POST['email']);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Student</title></head>
<body>
    <h2>Edit Student</h2>
    <form method="post">
        Name: <input type="text" name="name" value="<?= $data['name'] ?>" required><br><br>
        Email: <input type="email" name="email" value="<?= $data['email'] ?>" required><br><br>
        <button type="submit">Update</button>
    </form>
    <br><a href="index.php">Back</a>
</body>
</html>
