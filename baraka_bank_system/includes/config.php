<?php
// Database configuration for Baraka Bank Sudan System
// Make sure to update these settings according to your XAMPP configuration

define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', ''); // Default XAMPP password is empty
define('DB_NAME', 'baraka_bank_db');

// Create connection
function getDBConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
        
        // Check connection
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        
        // Set charset to utf8
        $conn->set_charset("utf8");
        
        return $conn;
    } catch (Exception $e) {
        error_log("Database connection error: " . $e->getMessage());
        return false;
    }
}

// Function to close database connection
function closeDBConnection($conn) {
    if ($conn) {
        $conn->close();
    }
}

// Function to sanitize input data
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to validate phone number (basic validation)
function validatePhone($phone) {
    // Remove all non-numeric characters
    $phone = preg_replace('/[^0-9+]/', '', $phone);
    // Check if it's a valid length (8-15 digits)
    return preg_match('/^\+?[0-9]{8,15}$/', $phone);
}

// Function to generate account number
function generateAccountNumber() {
    // Format: BBS + 12 digits (timestamp + random)
    $timestamp = substr(time(), -6);
    $random = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
    return 'BBS' . $timestamp . $random;
}

// Function to generate transaction reference
function generateTransactionReference() {
    return 'TXN' . time() . rand(100, 999);
}

// Error handling
function handleError($message, $redirect = null) {
    error_log($message);
    if ($redirect) {
        header("Location: $redirect?error=" . urlencode($message));
        exit();
    }
    return false;
}

// Success handling
function handleSuccess($message, $redirect = null) {
    if ($redirect) {
        header("Location: $redirect?success=" . urlencode($message));
        exit();
    }
    return true;
}
?>

