<?php
$host = '127.0.0.1';
$user = 'root';
$password = '';
$database = 'energy_monitoring';

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}
$conn->set_charset('utf8');

function fetchAll($sql) {
    global $conn;
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function fetchOne($sql) {
    global $conn;
    $result = $conn->query($sql);
    return $result ? $result->fetch_assoc() : null;
}

function execute($sql) {
    global $conn;
    return $conn->query($sql);
}
