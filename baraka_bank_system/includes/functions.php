<?php
require_once 'config.php';

// Function to get all account types
function getAccountTypes() {
    $conn = getDBConnection();
    if (!$conn) return false;
    
    $sql = "SELECT * FROM account_types ORDER BY type_name";
    $result = $conn->query($sql);
    
    $accountTypes = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $accountTypes[] = $row;
        }
    }
    
    closeDBConnection($conn);
    return $accountTypes;
}

// Function to create a new customer
function createCustomer($customerData) {
    $conn = getDBConnection();
    if (!$conn) return false;
    
    // Sanitize input data
    $firstName = sanitizeInput($customerData['first_name']);
    $lastName = sanitizeInput($customerData['last_name']);
    $email = sanitizeInput($customerData['email']);
    $phone = sanitizeInput($customerData['phone']);
    $nationalId = sanitizeInput($customerData['national_id']);
    $dateOfBirth = sanitizeInput($customerData['date_of_birth']);
    $gender = sanitizeInput($customerData['gender']);
    $address = sanitizeInput($customerData['address']);
    $city = sanitizeInput($customerData['city']);
    $state = sanitizeInput($customerData['state']);
    $postalCode = sanitizeInput($customerData['postal_code'] ?? '');
    $occupation = sanitizeInput($customerData['occupation'] ?? '');
    $monthlyIncome = floatval($customerData['monthly_income'] ?? 0);
    
    // Validate required fields
    if (empty($firstName) || empty($lastName) || empty($email) || empty($phone) || 
        empty($nationalId) || empty($dateOfBirth) || empty($gender) || 
        empty($address) || empty($city) || empty($state)) {
        return ['success' => false, 'message' => 'All required fields must be filled'];
    }
    
    // Validate email
    if (!validateEmail($email)) {
        return ['success' => false, 'message' => 'Invalid email format'];
    }
    
    // Validate phone
    if (!validatePhone($phone)) {
        return ['success' => false, 'message' => 'Invalid phone number format'];
    }
    
    // Check if email or national ID already exists
    $checkSql = "SELECT id FROM customers WHERE email = ? OR national_id = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("ss", $email, $nationalId);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows > 0) {
        closeDBConnection($conn);
        return ['success' => false, 'message' => 'Customer with this email or national ID already exists'];
    }
    
    // Insert new customer
    $sql = "INSERT INTO customers (first_name, last_name, email, phone, national_id, date_of_birth, 
            gender, address, city, state, postal_code, occupation, monthly_income) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssssssd", $firstName, $lastName, $email, $phone, $nationalId, 
                      $dateOfBirth, $gender, $address, $city, $state, $postalCode, 
                      $occupation, $monthlyIncome);
    
    if ($stmt->execute()) {
        $customerId = $conn->insert_id;
        closeDBConnection($conn);
        return ['success' => true, 'customer_id' => $customerId, 'message' => 'Customer created successfully'];
    } else {
        closeDBConnection($conn);
        return ['success' => false, 'message' => 'Error creating customer: ' . $conn->error];
    }
}

// Function to create a new account
function createAccount($customerId, $accountTypeId, $initialDeposit = 0) {
    $conn = getDBConnection();
    if (!$conn) return false;
    
    // Generate unique account number
    do {
        $accountNumber = generateAccountNumber();
        $checkSql = "SELECT id FROM accounts WHERE account_number = ?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("s", $accountNumber);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
    } while ($checkResult->num_rows > 0);
    
    // Get account type info to check minimum balance
    $typeSql = "SELECT minimum_balance FROM account_types WHERE id = ?";
    $typeStmt = $conn->prepare($typeSql);
    $typeStmt->bind_param("i", $accountTypeId);
    $typeStmt->execute();
    $typeResult = $typeStmt->get_result();
    
    if ($typeResult->num_rows == 0) {
        closeDBConnection($conn);
        return ['success' => false, 'message' => 'Invalid account type'];
    }
    
    $accountType = $typeResult->fetch_assoc();
    $minimumBalance = $accountType['minimum_balance'];
    
    if ($initialDeposit < $minimumBalance) {
        closeDBConnection($conn);
        return ['success' => false, 'message' => "Initial deposit must be at least $minimumBalance SDG"];
    }
    
    // Create account
    $openingDate = date('Y-m-d');
    $sql = "INSERT INTO accounts (account_number, customer_id, account_type_id, balance, opening_date) 
            VALUES (?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siids", $accountNumber, $customerId, $accountTypeId, $initialDeposit, $openingDate);
    
    if ($stmt->execute()) {
        $accountId = $conn->insert_id;
        
        // Create initial transaction record
        if ($initialDeposit > 0) {
            $transactionRef = generateTransactionReference();
            $transSql = "INSERT INTO transactions (account_id, transaction_type, amount, balance_after, 
                         description, reference_number) VALUES (?, 'Deposit', ?, ?, ?, ?)";
            $transStmt = $conn->prepare($transSql);
            $description = "Initial deposit - Account opening";
            $transStmt->bind_param("iddss", $accountId, $initialDeposit, $initialDeposit, $description, $transactionRef);
            $transStmt->execute();
        }
        
        closeDBConnection($conn);
        return ['success' => true, 'account_id' => $accountId, 'account_number' => $accountNumber, 
                'message' => 'Account created successfully'];
    } else {
        closeDBConnection($conn);
        return ['success' => false, 'message' => 'Error creating account: ' . $conn->error];
    }
}

// Function to get all accounts with customer and account type information
function getAllAccounts() {
    $conn = getDBConnection();
    if (!$conn) return false;
    
    $sql = "SELECT a.*, c.first_name, c.last_name, c.email, c.phone, 
            at.type_name, at.description as account_description
            FROM accounts a 
            JOIN customers c ON a.customer_id = c.id 
            JOIN account_types at ON a.account_type_id = at.id 
            ORDER BY a.created_at DESC";
    
    $result = $conn->query($sql);
    
    $accounts = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $accounts[] = $row;
        }
    }
    
    closeDBConnection($conn);
    return $accounts;
}

// Function to get account by account number
function getAccountByNumber($accountNumber) {
    $conn = getDBConnection();
    if (!$conn) return false;
    
    $sql = "SELECT a.*, c.first_name, c.last_name, c.email, c.phone, c.national_id,
            at.type_name, at.description as account_description, at.minimum_balance, at.monthly_fee
            FROM accounts a 
            JOIN customers c ON a.customer_id = c.id 
            JOIN account_types at ON a.account_type_id = at.id 
            WHERE a.account_number = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $accountNumber);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $account = null;
    if ($result && $result->num_rows > 0) {
        $account = $result->fetch_assoc();
    }
    
    closeDBConnection($conn);
    return $account;
}

// Function to get customer by ID
function getCustomerById($customerId) {
    $conn = getDBConnection();
    if (!$conn) return false;
    
    $sql = "SELECT * FROM customers WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $customerId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $customer = null;
    if ($result && $result->num_rows > 0) {
        $customer = $result->fetch_assoc();
    }
    
    closeDBConnection($conn);
    return $customer;
}

// Function to update account status
function updateAccountStatus($accountId, $status) {
    $conn = getDBConnection();
    if (!$conn) return false;
    
    $validStatuses = ['Active', 'Inactive', 'Suspended', 'Closed'];
    if (!in_array($status, $validStatuses)) {
        return ['success' => false, 'message' => 'Invalid account status'];
    }
    
    $sql = "UPDATE accounts SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $accountId);
    
    if ($stmt->execute()) {
        closeDBConnection($conn);
        return ['success' => true, 'message' => 'Account status updated successfully'];
    } else {
        closeDBConnection($conn);
        return ['success' => false, 'message' => 'Error updating account status'];
    }
}

// Function to get account statistics
function getAccountStatistics() {
    $conn = getDBConnection();
    if (!$conn) return false;
    
    $stats = [];
    
    // Total accounts
    $result = $conn->query("SELECT COUNT(*) as total FROM accounts");
    $stats['total_accounts'] = $result->fetch_assoc()['total'];
    
    // Active accounts
    $result = $conn->query("SELECT COUNT(*) as active FROM accounts WHERE status = 'Active'");
    $stats['active_accounts'] = $result->fetch_assoc()['active'];
    
    // Total customers
    $result = $conn->query("SELECT COUNT(*) as total FROM customers");
    $stats['total_customers'] = $result->fetch_assoc()['total'];
    
    // Total balance
    $result = $conn->query("SELECT SUM(balance) as total_balance FROM accounts WHERE status = 'Active'");
    $stats['total_balance'] = $result->fetch_assoc()['total_balance'] ?? 0;
    
    // Accounts by type
    $result = $conn->query("SELECT at.type_name, COUNT(a.id) as count 
                           FROM account_types at 
                           LEFT JOIN accounts a ON at.id = a.account_type_id 
                           GROUP BY at.id, at.type_name");
    $stats['accounts_by_type'] = [];
    while ($row = $result->fetch_assoc()) {
        $stats['accounts_by_type'][] = $row;
    }
    
    closeDBConnection($conn);
    return $stats;
}
?>

