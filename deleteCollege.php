<?php
include_once 'conn.php';
$college_code = $_GET['college_code'];
$conn->query("DELETE FROM college WHERE college_code = '$college_code'");
header('Location: colleges.php');
exit;
?>