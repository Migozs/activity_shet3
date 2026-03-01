<?php
include_once 'conn.php';
$course_code = $_GET['course_code'];
$conn->query("DELETE FROM course WHERE course_code = '$course_code'");
header('Location: courses.php');
exit;
?>