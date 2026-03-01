<?php
include_once 'conn.php';
$grade_id = $_GET['grade_id'];
$conn->query("DELETE FROM grade WHERE grade_id = $grade_id");
header('Location: grades.php');
exit;
?>