-- Baraka Bank Sudan - Online Account Opening System Database
-- Database: baraka_bank_db

CREATE DATABASE IF NOT EXISTS baraka_bank_db;
USE baraka_bank_db;

-- Table for account types
CREATE TABLE account_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type_name VARCHAR(50) NOT NULL,
    description TEXT,
    minimum_balance DECIMAL(15,2) DEFAULT 0.00,
    monthly_fee DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for customers
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    national_id VARCHAR(50) UNIQUE NOT NULL,
    date_of_birth DATE NOT NULL,
    gender ENUM('Male', 'Female') NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    postal_code VARCHAR(20),
    occupation VARCHAR(100),
    monthly_income DECIMAL(15,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table for accounts
CREATE TABLE accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_number VARCHAR(20) UNIQUE NOT NULL,
    customer_id INT NOT NULL,
    account_type_id INT NOT NULL,
    balance DECIMAL(15,2) DEFAULT 0.00,
    status ENUM('Active', 'Inactive', 'Suspended', 'Closed') DEFAULT 'Active',
    opening_date DATE NOT NULL,
    last_transaction_date TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (account_type_id) REFERENCES account_types(id) ON DELETE RESTRICT
);

-- Table for transactions (for future use)
CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    transaction_type ENUM('Deposit', 'Withdrawal', 'Transfer_In', 'Transfer_Out') NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    balance_after DECIMAL(15,2) NOT NULL,
    description TEXT,
    reference_number VARCHAR(50) UNIQUE NOT NULL,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE CASCADE
);

-- Insert account types
INSERT INTO account_types (type_name, description, minimum_balance, monthly_fee) VALUES
('Savings Account', 'Basic savings account with competitive interest rates', 100.00, 0.00),
('Current Account', 'Business and personal current account with check facility', 500.00, 5.00),
('Fixed Deposit', 'Fixed term deposit account with higher interest rates', 1000.00, 0.00),
('Student Account', 'Special account for students with no monthly fees', 50.00, 0.00),
('Premium Account', 'Premium banking services with additional benefits', 5000.00, 15.00);

-- Insert sample customers
INSERT INTO customers (first_name, last_name, email, phone, national_id, date_of_birth, gender, address, city, state, occupation, monthly_income) VALUES
('Ahmed', 'Hassan', 'ahmed.hassan@email.com', '+249123456789', 'SD123456789', '1985-03-15', 'Male', '123 Nile Street, Block 5', 'Khartoum', 'Khartoum State', 'Engineer', 15000.00),
('Fatima', 'Ali', 'fatima.ali@email.com', '+249987654321', 'SD987654321', '1990-07-22', 'Female', '456 Blue Nile Avenue', 'Khartoum North', 'Khartoum State', 'Doctor', 25000.00),
('Omar', 'Mohamed', 'omar.mohamed@email.com', '+249555123456', 'SD555123456', '1988-11-10', 'Male', '789 White Nile Road', 'Omdurman', 'Khartoum State', 'Teacher', 8000.00),
('Aisha', 'Ibrahim', 'aisha.ibrahim@email.com', '+249444987654', 'SD444987654', '1992-05-18', 'Female', '321 University Street', 'Kassala', 'Kassala State', 'Lawyer', 18000.00),
('Yusuf', 'Adam', 'yusuf.adam@email.com', '+249333456789', 'SD333456789', '1987-09-25', 'Male', '654 Market Square', 'Port Sudan', 'Red Sea State', 'Businessman', 30000.00);

-- Insert sample accounts
INSERT INTO accounts (account_number, customer_id, account_type_id, balance, opening_date) VALUES
('BBS001234567890', 1, 1, 5500.00, '2024-01-15'),
('BBS002345678901', 2, 2, 12000.00, '2024-02-20'),
('BBS003456789012', 3, 4, 850.00, '2024-03-10'),
('BBS004567890123', 4, 2, 8750.00, '2024-04-05'),
('BBS005678901234', 5, 5, 25000.00, '2024-05-12');

-- Insert some sample transactions
INSERT INTO transactions (account_id, transaction_type, amount, balance_after, description, reference_number) VALUES
(1, 'Deposit', 5500.00, 5500.00, 'Initial deposit - Account opening', 'TXN001234567890'),
(2, 'Deposit', 12000.00, 12000.00, 'Initial deposit - Account opening', 'TXN002345678901'),
(3, 'Deposit', 850.00, 850.00, 'Initial deposit - Account opening', 'TXN003456789012'),
(4, 'Deposit', 8750.00, 8750.00, 'Initial deposit - Account opening', 'TXN004567890123'),
(5, 'Deposit', 25000.00, 25000.00, 'Initial deposit - Account opening', 'TXN005678901234');

-- Create indexes for better performance
CREATE INDEX idx_customers_email ON customers(email);
CREATE INDEX idx_customers_national_id ON customers(national_id);
CREATE INDEX idx_accounts_account_number ON accounts(account_number);
CREATE INDEX idx_accounts_customer_id ON accounts(customer_id);
CREATE INDEX idx_transactions_account_id ON transactions(account_id);
CREATE INDEX idx_transactions_date ON transactions(transaction_date);

