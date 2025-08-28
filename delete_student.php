<?php
require_once "Student.php";
$student = new Student();
$student->deleteStudent($_GET['id']);
header("Location: index.php");
