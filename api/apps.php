<?php
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

$conn = getDBConnection();
$result = $conn->query("SELECT id, app_name FROM app ORDER BY app_name");
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);
$conn->close();
?>