<?php
include_once 'conn.php';
$program_code = $_GET['program_code'];
$conn->query("DELETE FROM program WHERE program_code = '$program_code'");
header('Location: programs.php');
exit;
?>