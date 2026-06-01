<?php
function getDBConnection() {
    global $config;
    $conn = new mysqli($config['host'], $config['username'], $config['password'], $config['database'], $config['port']);
    if ($conn->connect_error) {
        die(json_encode(['error' => $conn->connect_error]));
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}
?>