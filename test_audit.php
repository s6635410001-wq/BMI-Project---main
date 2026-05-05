<?php
include 'connectdb.php';
$res = $conn->query('SELECT * FROM audit_logs');
if($res) {
    echo "Found " . $res->num_rows . " rows.\n";
    while($row = $res->fetch_assoc()) {
        print_r($row);
    }
} else {
    echo 'Error: ' . $conn->error;
}
?>
