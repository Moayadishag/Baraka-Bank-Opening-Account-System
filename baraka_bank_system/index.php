<?php
session_start();
require_once 'includes/functions.php';

// Get account types for the form
$accountTypes = getAccountTypes();

// Handle session messages
$successMessage = $_SESSION['success_message'] ?? '';
$errorMessage = $_SESSION['error_message'] ?? '';
unset($_SESSION['success_message'], $_SESSION['error_message']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baraka Bank Sudan - Online Account Opening</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="images/baraka_logo.png">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-container">
            <div class="logo-section">
                <img src="images/baraka_logo.png" alt="Baraka Bank Sudan" class="logo">
                <div>
                    <h1 class="bank-title">Baraka Bank Sudan</h1>
                    <p class="bank-subtitle">Your Trusted Banking Partner</p>
                </div>
            </div>
            <nav>
                <ul class="nav-menu">
                    <li class="nav-item"><a href="index.php" class="active">Open Account</a></li>
                    <li class="nav-item"><a href="accounts.php">View Accounts</a></li>
                    <li class="nav-item"><a href="about.php">About Us</a></li>
                    <li class="nav-item"><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container">
        <!-- Success/Error Messages -->
        <?php if ($successMessage): ?>
            <div class="alert alert-success">
                <strong>Success!</strong> <?php echo htmlspecialchars($successMessage); ?>
            </div>
        <?php endif; ?>

        <?php if ($errorMessage): ?>
            <div class="alert alert-error">
                <strong>Error!</strong> <?php echo htmlspecialchars($errorMessage); ?>
            </div>
        <?php endif; ?>

        <!-- Welcome Section -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Welcome to Baraka Bank Sudan</h2>
                <p class="card-subtitle">Open your new account online in just a few minutes. Experience modern banking with traditional values.</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Years of Trust</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">100K+</div>
                    <div class="stat-label">Happy Customers</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Customer Support</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">99.9%</div>
                    <div class="stat-label">Uptime Guarantee</div>
                </div>
            </div>
        </div>

        <!-- Account Opening Form -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Open Your New Account</h2>
                <p class="card-subtitle">Fill in your details below to get started with your new Baraka Bank account.</p>
            </div>

            <form action="process.php" method="POST" id="accountForm">
                <input type="hidden" name="action" value="open_account">
                
                <!-- Personal Information -->
                <h3 style="color: var(--primary-blue); margin-bottom: 1rem; border-bottom: 2px solid var(--light-gray); padding-bottom: 0.5rem;">Personal Information</h3>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="first_name" class="form-label required">First Name</label>
                        <input type="text" id="first_name" name="first_name" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name" class="form-label required">Last Name</label>
                        <input type="text" id="last_name" name="last_name" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label required">Email Address</label>
                        <input type="email" id="email" name="email" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone" class="form-label required">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="form-input" placeholder="+249123456789" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="national_id" class="form-label required">National ID</label>
                        <input type="text" id="national_id" name="national_id" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="date_of_birth" class="form-label required">Date of Birth</label>
                        <input type="date" id="date_of_birth" name="date_of_birth" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="gender" class="form-label required">Gender</label>
                        <select id="gender" name="gender" class="form-select" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="occupation" class="form-label">Occupation</label>
                        <input type="text" id="occupation" name="occupation" class="form-input">
                    </div>
                </div>

                <!-- Address Information -->
                <h3 style="color: var(--primary-blue); margin: 2rem 0 1rem 0; border-bottom: 2px solid var(--light-gray); padding-bottom: 0.5rem;">Address Information</h3>
                
                <div class="form-grid">
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label for="address" class="form-label required">Street Address</label>
                        <textarea id="address" name="address" class="form-textarea" rows="3" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="city" class="form-label required">City</label>
                        <input type="text" id="city" name="city" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="state" class="form-label required">State</label>
                        <select id="state" name="state" class="form-select" required>
                            <option value="">Select State</option>
                            <option value="Khartoum State">Khartoum State</option>
                            <option value="Gezira State">Gezira State</option>
                            <option value="White Nile State">White Nile State</option>
                            <option value="Blue Nile State">Blue Nile State</option>
                            <option value="North Kordofan State">North Kordofan State</option>
                            <option value="South Kordofan State">South Kordofan State</option>
                            <option value="North Darfur State">North Darfur State</option>
                            <option value="South Darfur State">South Darfur State</option>
                            <option value="West Darfur State">West Darfur State</option>
                            <option value="East Darfur State">East Darfur State</option>
                            <option value="Central Darfur State">Central Darfur State</option>
                            <option value="Red Sea State">Red Sea State</option>
                            <option value="Kassala State">Kassala State</option>
                            <option value="Gadarif State">Gadarif State</option>
                            <option value="Sennar State">Sennar State</option>
                            <option value="River Nile State">River Nile State</option>
                            <option value="Northern State">Northern State</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="postal_code" class="form-label">Postal Code</label>
                        <input type="text" id="postal_code" name="postal_code" class="form-input">
                    </div>
                    
                    <div class="form-group">
                        <label for="monthly_income" class="form-label">Monthly Income (SDG)</label>
                        <input type="number" id="monthly_income" name="monthly_income" class="form-input" min="0" step="0.01">
                    </div>
                </div>

                <!-- Account Information -->
                <h3 style="color: var(--primary-blue); margin: 2rem 0 1rem 0; border-bottom: 2px solid var(--light-gray); padding-bottom: 0.5rem;">Account Information</h3>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="account_type" class="form-label required">Account Type</label>
                        <select id="account_type" name="account_type" class="form-select" required onchange="updateMinimumBalance()">
                            <option value="">Select Account Type</option>
                            <?php foreach ($accountTypes as $type): ?>
                                <option value="<?php echo $type['id']; ?>" data-min-balance="<?php echo $type['minimum_balance']; ?>" data-fee="<?php echo $type['monthly_fee']; ?>">
                                    <?php echo htmlspecialchars($type['type_name']); ?> 
                                    (Min: <?php echo number_format($type['minimum_balance'], 2); ?> SDG)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="initial_deposit" class="form-label required">Initial Deposit (SDG)</label>
                        <input type="number" id="initial_deposit" name="initial_deposit" class="form-input" min="0" step="0.01" required>
                        <small id="min-balance-info" style="color: var(--medium-gray); font-size: 0.8rem; margin-top: 0.25rem; display: block;"></small>
                    </div>
                </div>

                <!-- Account Type Information -->
                <div id="account-type-info" style="background: var(--light-blue); padding: 1rem; border-radius: var(--radius-md); margin: 1rem 0; display: none;">
                    <h4 style="color: var(--primary-blue); margin-bottom: 0.5rem;">Account Type Details</h4>
                    <div id="account-description"></div>
                    <div id="account-fees" style="margin-top: 0.5rem; font-weight: 600;"></div>
                </div>

                <!-- Submit Button -->
                <div style="text-align: center; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary btn-large" id="submitBtn">
                        <span id="submitText">Open My Account</span>
                        <span id="submitLoading" class="loading" style="display: none;"></span>
                    </button>
                    <button type="reset" class="btn btn-outline" style="margin-left: 1rem;">Clear Form</button>
                </div>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2024 Baraka Bank Sudan. All rights reserved. | Licensed by Central Bank of Sudan</p>
    </footer>

    <!-- JavaScript -->
    <script>
        // Account type data
        const accountTypes = <?php echo json_encode($accountTypes); ?>;
        
        // Update minimum balance info when account type changes
        function updateMinimumBalance() {
            const select = document.getElementById('account_type');
            const selectedOption = select.options[select.selectedIndex];
            const minBalanceInfo = document.getElementById('min-balance-info');
            const accountInfo = document.getElementById('account-type-info');
            const accountDescription = document.getElementById('account-description');
            const accountFees = document.getElementById('account-fees');
            const initialDepositInput = document.getElementById('initial_deposit');
            
            if (selectedOption.value) {
                const minBalance = parseFloat(selectedOption.dataset.minBalance);
                const fee = parseFloat(selectedOption.dataset.fee);
                const accountType = accountTypes.find(type => type.id == selectedOption.value);
                
                minBalanceInfo.textContent = `Minimum deposit required: ${minBalance.toLocaleString()} SDG`;
                initialDepositInput.min = minBalance;
                
                if (accountType) {
                    accountDescription.textContent = accountType.description;
                    accountFees.textContent = fee > 0 ? `Monthly fee: ${fee.toLocaleString()} SDG` : 'No monthly fees';
                    accountInfo.style.display = 'block';
                }
            } else {
                minBalanceInfo.textContent = '';
                accountInfo.style.display = 'none';
                initialDepositInput.min = 0;
            }
        }
        
        // Form submission handling
        document.getElementById('accountForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            const submitText = document.getElementById('submitText');
            const submitLoading = document.getElementById('submitLoading');
            
            // Show loading state
            submitBtn.disabled = true;
            submitText.style.display = 'none';
            submitLoading.style.display = 'inline-block';
            
            // Validate initial deposit
            const accountTypeSelect = document.getElementById('account_type');
            const initialDepositInput = document.getElementById('initial_deposit');
            
            if (accountTypeSelect.value && initialDepositInput.value) {
                const selectedOption = accountTypeSelect.options[accountTypeSelect.selectedIndex];
                const minBalance = parseFloat(selectedOption.dataset.minBalance);
                const deposit = parseFloat(initialDepositInput.value);
                
                if (deposit < minBalance) {
                    e.preventDefault();
                    alert(`Initial deposit must be at least ${minBalance.toLocaleString()} SDG for this account type.`);
                    
                    // Reset button state
                    submitBtn.disabled = false;
                    submitText.style.display = 'inline';
                    submitLoading.style.display = 'none';
                    return;
                }
            }
        });
        
        // Auto-format phone number
        document.getElementById('phone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.startsWith('249')) {
                value = '+' + value;
            } else if (value.startsWith('0')) {
                value = '+249' + value.substring(1);
            } else if (!value.startsWith('+249') && value.length > 0) {
                value = '+249' + value;
            }
            e.target.value = value;
        });
        
        // Auto-calculate age from date of birth
        document.getElementById('date_of_birth').addEventListener('change', function(e) {
            const birthDate = new Date(e.target.value);
            const today = new Date();
            const age = today.getFullYear() - birthDate.getFullYear();
            
            if (age < 18) {
                alert('You must be at least 18 years old to open an account.');
                e.target.value = '';
            }
        });
        
        // Form validation enhancements
        document.querySelectorAll('.form-input, .form-select, .form-textarea').forEach(function(element) {
            element.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.style.borderColor = 'var(--error-red)';
                } else {
                    this.style.borderColor = '';
                }
            });
            
            element.addEventListener('input', function() {
                if (this.style.borderColor === 'rgb(220, 38, 38)') { // error-red
                    this.style.borderColor = '';
                }
            });
        });
    </script>
</body>
</html>

