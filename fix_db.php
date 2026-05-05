<?php
include 'connectdb.php';
$conn->query('UPDATE audit_logs SET id = 100 WHERE id = 0');
$conn->query('ALTER TABLE audit_logs MODIFY id INT AUTO_INCREMENT');
if($conn->error) echo 'Error: '.$conn->error; else echo 'Fixed auto_increment successfully';
?>
