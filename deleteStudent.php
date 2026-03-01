<?php
include_once 'conn.php';
$student_number = $_GET['student_number'];
$conn->query("DELETE FROM student WHERE student_number = $student_number");
header('Location: students.php');
exit;
?>