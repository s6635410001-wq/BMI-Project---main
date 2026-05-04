<?php
/**
 * Lightweight audit logger.
 * - Keeps code changes small (no framework)
 * - Uses JSON text for details for flexibility
 */
declare(strict_types=1);
 
function auditEnsureTable(mysqli $conn): void
{
    static $ensured = false;
    if ($ensured) return;
 
    // Using TEXT for details for broad MySQL compatibility.
    $sql = "
        CREATE TABLE IF NOT EXISTS audit_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            actor_user_id INT NULL,
            actor_role VARCHAR(20) NULL,
            target_user_id INT NULL,
            action VARCHAR(64) NOT NULL,
            entity VARCHAR(64) NULL,
            entity_id INT NULL,
            details TEXT NULL,
            ip VARCHAR(64) NULL,
            user_agent VARCHAR(255) NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_target_user (target_user_id, created_at),
            INDEX idx_actor_user (actor_user_id, created_at),
            INDEX idx_action (action, created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ";
 
    // Ignore failure here; pages should keep working even if DB perms block CREATE.
    @$conn->query($sql);
    $ensured = true;
}
 
/**
 * @param array{
 *  actor_user_id?: int|null,
 *  actor_role?: string|null,
 *  target_user_id?: int|null,
 *  action: string,
 *  entity?: string|null,
 *  entity_id?: int|null,
 *  details?: array|string|null
 * } $e
 */
function auditLog(mysqli $conn, array $e): void
{
    auditEnsureTable($conn);
 
    $actorUserId = isset($e['actor_user_id']) ? (is_null($e['actor_user_id']) ? null : (int)$e['actor_user_id']) : null;
    $actorRole = isset($e['actor_role']) ? (string)$e['actor_role'] : null;
    $targetUserId = isset($e['target_user_id']) ? (is_null($e['target_user_id']) ? null : (int)$e['target_user_id']) : null;
    $action = (string)($e['action'] ?? '');
    if ($action === '') return;
 
    $entity = array_key_exists('entity', $e) ? (is_null($e['entity']) ? null : (string)$e['entity']) : null;
    $entityId = array_key_exists('entity_id', $e) ? (is_null($e['entity_id']) ? null : (int)$e['entity_id']) : null;
 
    $detailsVal = $e['details'] ?? null;
    if (is_array($detailsVal)) {
        $detailsVal = json_encode($detailsVal, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    } elseif ($detailsVal !== null) {
        $detailsVal = (string)$detailsVal;
    }
 
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? null;
 
    $stmt = $conn->prepare("
        INSERT INTO audit_logs
            (actor_user_id, actor_role, target_user_id, action, entity, entity_id, details, ip, user_agent)
        VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    if (!$stmt) return;
 
    // bind_param needs variables by reference
    $actorUserId2 = $actorUserId;
    $actorRole2 = $actorRole;
    $targetUserId2 = $targetUserId;
    $action2 = $action;
    $entity2 = $entity;
    $entityId2 = $entityId;
    $details2 = $detailsVal;
    $ip2 = $ip;
    $ua2 = $ua;
 
    $stmt->bind_param(
        "isississs",
        $actorUserId2,
        $actorRole2,
        $targetUserId2,
        $action2,
        $entity2,
        $entityId2,
        $details2,
        $ip2,
        $ua2
    );
    @$stmt->execute();
    $stmt->close();
}
?>
