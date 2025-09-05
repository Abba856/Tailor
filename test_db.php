<?php
require_once('function.php');

try {
    dbconnect();
    echo "Database connection successful!";
} catch (Exception $e) {
    echo "Database connection failed: " . $e->getMessage();
}
?>