<?php
session_start();

if (!isset($_SESSION['ARRAY_ORDERS'])) {
    echo json_encode([]);
    exit();
}

echo json_encode(array_values($_SESSION['ARRAY_ORDERS']));
?>
