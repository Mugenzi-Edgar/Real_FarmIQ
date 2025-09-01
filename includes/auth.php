<?php
session_start();

// Check if farmer is logged in
function isLoggedIn() {
    return isset($_SESSION['farmer_id']);
}

// Redirect if not logged in
function checkAuth() {
    if (!isLoggedIn()) {
        header("Location: ../index.php");
        exit();
    }
}

// Get current farmer ID
function getFarmerId() {
    return $_SESSION['farmer_id'] ?? null;
}

// Get current farmer name
function getFarmName() {
    return $_SESSION['farm_name'] ?? null;
}
?>