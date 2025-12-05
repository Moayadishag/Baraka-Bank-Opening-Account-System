<?php
session_start();
require_once 'includes/functions.php';

// Get all accounts
$accounts = getAllAccounts();

// Get account statistics
$stats = getAccountStatistics();

// Handle session messages
$successMessage = $_SESSION['success_message'] ?? '';
$errorMessage = $_SESSION['error_message'] ?? '';
$searchResult = $_SESSION['search_result'] ?? null;
unset($_SESSION['success_message'], $_SESSION['error_message'], $_SESSION['search_result']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Management - Baraka Bank Sudan</title>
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
                    <li class="nav-item"><a href="index.php">Open Account</a></li>
                    <li class="nav-item"><a href="accounts.php" class="active">View Accounts</a></li>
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

        <!-- Statistics Dashboard -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Account Statistics</h2>
                <p class="card-subtitle">Overview of all accounts in the system</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($stats['total_accounts']); ?></div>
                    <div class="stat-label">Total Accounts</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($stats['active_accounts']); ?></div>
                    <div class="stat-label">Active Accounts</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($stats['total_customers']); ?></div>
                    <div class="stat-label">Total Customers</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($stats['total_balance'], 2); ?> SDG</div>
                    <div class="stat-label">Total Balance</div>
                </div>
            </div>
        </div>

        <!-- Account Search -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Search Account</h2>
                <p class="card-subtitle">Find a specific account by account number</p>
            </div>
            
            <form action="process.php" method="GET" style="display: flex; gap: 1rem; align-items: end;">
                <input type="hidden" name="action" value="search_account">
                <div class="form-group" style="flex: 1; margin-bottom: 0;">
                    <label for="account_number" class="form-label">Account Number</label>
                    <input type="text" id="account_number" name="account_number" class="form-input" 
                           placeholder="Enter account number (e.g., BBS001234567890)" required>
                </div>
                <button type="submit" class="btn btn-secondary">Search</button>
            </form>
            
            <?php if ($searchResult): ?>
                <div style="margin-top: 1.5rem; padding: 1rem; background: var(--light-blue); border-radius: var(--radius-md);">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">Search Result</h4>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <div><strong>Account Number:</strong> <?php echo htmlspecialchars($searchResult['account_number']); ?></div>
                        <div><strong>Customer:</strong> <?php echo htmlspecialchars($searchResult['first_name'] . ' ' . $searchResult['last_name']); ?></div>
                        <div><strong>Account Type:</strong> <?php echo htmlspecialchars($searchResult['type_name']); ?></div>
                        <div><strong>Balance:</strong> <?php echo number_format($searchResult['balance'], 2); ?> SDG</div>
                        <div><strong>Status:</strong> 
                            <span class="status status-<?php echo strtolower($searchResult['status']); ?>">
                                <?php echo htmlspecialchars($searchResult['status']); ?>
                            </span>
                        </div>
                        <div><strong>Opening Date:</strong> <?php echo date('M d, Y', strtotime($searchResult['opening_date'])); ?></div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Accounts by Type -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Accounts by Type</h2>
                <p class="card-subtitle">Distribution of accounts across different types</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <?php foreach ($stats['accounts_by_type'] as $typeStats): ?>
                    <div style="background: var(--light-gray); padding: 1rem; border-radius: var(--radius-md); text-align: center;">
                        <div style="font-size: 1.5rem; font-weight: bold; color: var(--primary-blue);">
                            <?php echo $typeStats['count']; ?>
                        </div>
                        <div style="color: var(--medium-gray); font-size: 0.9rem;">
                            <?php echo htmlspecialchars($typeStats['type_name']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- All Accounts Table -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">All Accounts</h2>
                <p class="card-subtitle">Complete list of all accounts in the system</p>
            </div>
            
            <?php if (empty($accounts)): ?>
                <div style="text-align: center; padding: 2rem; color: var(--medium-gray);">
                    <p>No accounts found. <a href="index.php" style="color: var(--primary-blue);">Open your first account</a></p>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Account Number</th>
                                <th>Customer Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Account Type</th>
                                <th>Balance (SDG)</th>
                                <th>Status</th>
                                <th>Opening Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($accounts as $account): ?>
                                <tr>
                                    <td style="font-family: monospace; font-weight: bold;">
                                        <?php echo htmlspecialchars($account['account_number']); ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($account['first_name'] . ' ' . $account['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($account['email']); ?></td>
                                    <td><?php echo htmlspecialchars($account['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($account['type_name']); ?></td>
                                    <td style="text-align: right; font-weight: bold;">
                                        <?php echo number_format($account['balance'], 2); ?>
                                    </td>
                                    <td>
                                        <span class="status status-<?php echo strtolower($account['status']); ?>">
                                            <?php echo htmlspecialchars($account['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($account['opening_date'])); ?></td>
                                    <td>
                                        <button class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;" 
                                                onclick="showAccountDetails(<?php echo htmlspecialchars(json_encode($account)); ?>)">
                                            View Details
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Account Details Modal -->
    <div id="accountModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000;">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 2rem; border-radius: var(--radius-lg); max-width: 600px; width: 90%; max-height: 80vh; overflow-y: auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h3 style="color: var(--primary-blue); margin: 0;">Account Details</h3>
                <button onclick="closeModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
            </div>
            <div id="accountDetailsContent"></div>
            <div style="margin-top: 1.5rem;">
                <form action="process.php" method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="account_id" id="modalAccountId">
                    <select name="status" id="modalStatus" class="form-select" style="width: auto; display: inline-block; margin-right: 0.5rem;">
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                        <option value="Suspended">Suspended</option>
                        <option value="Closed">Closed</option>
                    </select>
                    <button type="submit" class="btn btn-secondary" style="padding: 0.5rem 1rem;">Update Status</button>
                </form>
                <button onclick="closeModal()" class="btn btn-outline" style="padding: 0.5rem 1rem; margin-left: 0.5rem;">Close</button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2024 Baraka Bank Sudan. All rights reserved. | Licensed by Central Bank of Sudan</p>
    </footer>

    <!-- JavaScript -->
    <script>
        function showAccountDetails(account) {
            const modal = document.getElementById('accountModal');
            const content = document.getElementById('accountDetailsContent');
            const accountId = document.getElementById('modalAccountId');
            const status = document.getElementById('modalStatus');
            
            accountId.value = account.id;
            status.value = account.status;
            
            content.innerHTML = `
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                    <div><strong>Account Number:</strong><br>${account.account_number}</div>
                    <div><strong>Customer Name:</strong><br>${account.first_name} ${account.last_name}</div>
                    <div><strong>Email:</strong><br>${account.email}</div>
                    <div><strong>Phone:</strong><br>${account.phone}</div>
                    <div><strong>Account Type:</strong><br>${account.type_name}</div>
                    <div><strong>Balance:</strong><br>${parseFloat(account.balance).toLocaleString()} SDG</div>
                    <div><strong>Status:</strong><br><span class="status status-${account.status.toLowerCase()}">${account.status}</span></div>
                    <div><strong>Opening Date:</strong><br>${new Date(account.opening_date).toLocaleDateString()}</div>
                    <div><strong>Created:</strong><br>${new Date(account.created_at).toLocaleDateString()}</div>
                    <div><strong>Last Updated:</strong><br>${new Date(account.updated_at).toLocaleDateString()}</div>
                </div>
                <div style="margin-top: 1rem; padding: 1rem; background: var(--light-gray); border-radius: var(--radius-md);">
                    <strong>Account Description:</strong><br>
                    ${account.account_description}
                </div>
            `;
            
            modal.style.display = 'block';
        }
        
        function closeModal() {
            document.getElementById('accountModal').style.display = 'none';
        }
        
        // Close modal when clicking outside
        document.getElementById('accountModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
        
        // Auto-format account number input
        document.getElementById('account_number').addEventListener('input', function(e) {
            let value = e.target.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
            if (value && !value.startsWith('BBS')) {
                value = 'BBS' + value;
            }
            e.target.value = value;
        });
        
        // Refresh page every 30 seconds to show updated data
        setTimeout(function() {
            if (!document.getElementById('accountModal').style.display || document.getElementById('accountModal').style.display === 'none') {
                location.reload();
            }
        }, 30000);
    </script>
</body>
</html>

