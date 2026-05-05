<?php
include 'connectdb.php';

$stmt = $conn->prepare('INSERT INTO audit_logs (actor_user_id, actor_role, target_user_id, action, entity, entity_id, details, ip, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$a=1; $b='admin'; $c=1; $d='test'; $e='test'; $f=1; $g='test'; $h='ip'; $i='ua';
$stmt->bind_param('isississs', $a, $b, $c, $d, $e, $f, $g, $h, $i);
if(!$stmt->execute()) {
    echo 'Error: ' . $stmt->error . "\n";
} else {
    echo "Success\n";
}
?>
