<?php
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

$conn = getDBConnection();

$appName = $_POST['app_name'] ?? '';
if ($appName) {
    $stmt = $conn->prepare("INSERT IGNORE INTO app (app_name) VALUES (?)");
    $stmt->bind_param('s', $appName);
    $stmt->execute();
    echo json_encode(['id' => $stmt->insert_id ?: $conn->insert_id]);
} else {
    echo json_encode(['error' => 'app_name required']);
}
$conn->close();
?>