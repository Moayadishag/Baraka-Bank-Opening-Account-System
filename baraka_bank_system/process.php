<?php
session_start();
require_once 'includes/functions.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Account Opening Form
    if (isset($_POST['action']) && $_POST['action'] == 'open_account') {
        
        // Collect customer data
        $customerData = [
            'first_name' => $_POST['first_name'] ?? '',
            'last_name' => $_POST['last_name'] ?? '',
            'email' => $_POST['email'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'national_id' => $_POST['national_id'] ?? '',
            'date_of_birth' => $_POST['date_of_birth'] ?? '',
            'gender' => $_POST['gender'] ?? '',
            'address' => $_POST['address'] ?? '',
            'city' => $_POST['city'] ?? '',
            'state' => $_POST['state'] ?? '',
            'postal_code' => $_POST['postal_code'] ?? '',
            'occupation' => $_POST['occupation'] ?? '',
            'monthly_income' => $_POST['monthly_income'] ?? 0
        ];
        
        $accountTypeId = intval($_POST['account_type'] ?? 0);
        $initialDeposit = floatval($_POST['initial_deposit'] ?? 0);
        
        // Create customer first
        $customerResult = createCustomer($customerData);

        
        if ($customerResult['success']) {
            // Create account for the customer
            $accountResult = createAccount($customerResult['customer_id'], $accountTypeId, $initialDeposit);
            
            if ($accountResult['success']) {
                $_SESSION['success_message'] = "Account created successfully! Your account number is: " . $accountResult['account_number'];
                $_SESSION['new_account'] = [
                    'account_number' => $accountResult['account_number'],
                    'customer_name' => $customerData['first_name'] . ' ' . $customerData['last_name'],
                    'initial_deposit' => $initialDeposit
                ];
                header('Location: success.php');
                exit();
            } else {
                $_SESSION['error_message'] = $accountResult['message'];
                header('Location: index.php');
                exit();
            }
        } else {
            $_SESSION['error_message'] = $customerResult['message'];
            header('Location: index.php');
            exit();
        }
    }
    
    // Account Status Update
    if (isset($_POST['action']) && $_POST['action'] == 'update_status') {
        $accountId = intval($_POST['account_id'] ?? 0);
        $newStatus = $_POST['status'] ?? '';
        
        $result = updateAccountStatus($accountId, $newStatus);
        
        if ($result['success']) {
            $_SESSION['success_message'] = $result['message'];
        } else {
            $_SESSION['error_message'] = $result['message'];
        }
        
        header('Location: accounts.php');
        exit();
    }
}

// Handle GET requests for account search
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['action'])) {
    
    if ($_GET['action'] == 'search_account') {
        $accountNumber = sanitizeInput($_GET['account_number'] ?? '');
        
        if (!empty($accountNumber)) {
            $account = getAccountByNumber($accountNumber);
            
            if ($account) {
                $_SESSION['search_result'] = $account;
            } else {
                $_SESSION['error_message'] = "Account not found with number: " . $accountNumber;
            }
        } else {
            $_SESSION['error_message'] = "Please enter an account number to search";
        }
        
        header('Location: accounts.php');
        exit();
    }
}

// If no valid action, redirect to home
header('Location: index.php');
exit();
?>

