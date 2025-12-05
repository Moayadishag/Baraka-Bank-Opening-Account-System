<?php
session_start();

// Check if there's a success message and new account info
$successMessage = $_SESSION['success_message'] ?? '';
$newAccount = $_SESSION['new_account'] ?? null;

// Clear session data after displaying
unset($_SESSION['success_message'], $_SESSION['new_account']);

// Redirect to home if no success data
if (!$successMessage && !$newAccount) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Created Successfully - Baraka Bank Sudan</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="images/baraka_logo.png">
    <style>
        .success-animation {
            animation: successPulse 2s ease-in-out;
        }
        
        @keyframes successPulse {
            0% { transform: scale(0.8); opacity: 0; }
            50% { transform: scale(1.05); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }
        
        .checkmark {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--success-green);
            position: relative;
            margin: 0 auto 2rem auto;
            animation: checkmarkPop 0.6s ease-in-out 0.5s both;
        }
        
        .checkmark::after {
            content: '';
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 35px;
            border: solid white;
            border-width: 0 4px 4px 0;
            transform: translate(-50%, -60%) rotate(45deg);
        }
        
        @keyframes checkmarkPop {
            0% { transform: scale(0); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        
        .account-card {
            background: linear-gradient(135deg, var(--success-green) 0%, #10b981 100%);
            color: white;
            border-radius: var(--radius-lg);
            padding: 2rem;
            margin: 2rem 0;
            text-align: center;
            box-shadow: var(--shadow-xl);
        }
        
        .account-number {
            font-family: monospace;
            font-size: 1.5rem;
            font-weight: bold;
            background: rgba(255, 255, 255, 0.2);
            padding: 1rem;
            border-radius: var(--radius-md);
            margin: 1rem 0;
            letter-spacing: 2px;
        }
        
        .next-steps {
            background: var(--light-blue);
            border-radius: var(--radius-lg);
            padding: 2rem;
            margin: 2rem 0;
        }
        
        .step {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: white;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
        }
        
        .step-number {
            background: var(--primary-blue);
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 1rem;
            flex-shrink: 0;
        }
        
        .step-content h4 {
            color: var(--primary-blue);
            margin: 0 0 0.5rem 0;
        }
        
        .step-content p {
            margin: 0;
            color: var(--medium-gray);
        }
    </style>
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
                    <li class="nav-item"><a href="accounts.php">View Accounts</a></li>
                    <li class="nav-item"><a href="about.php">About Us</a></li>
                    <li class="nav-item"><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container">
        <div class="card success-animation">
            <div style="text-align: center;">
                <div class="checkmark"></div>
                <h1 style="color: var(--success-green); margin-bottom: 1rem;">Congratulations!</h1>
                <h2 style="color: var(--primary-blue); margin-bottom: 2rem;">Your Account Has Been Created Successfully</h2>
                
                <?php if ($successMessage): ?>
                    <p style="font-size: 1.1rem; color: var(--medium-gray); margin-bottom: 2rem;">
                        <?php echo htmlspecialchars($successMessage); ?>
                    </p>
                <?php endif; ?>
            </div>
            
            <?php if ($newAccount): ?>
                <div class="account-card">
                    <h3 style="margin: 0 0 1rem 0;">Welcome to Baraka Bank Sudan</h3>
                    <p style="margin: 0 0 1rem 0;">Dear <?php echo htmlspecialchars($newAccount['customer_name']); ?>,</p>
                    <p style="margin: 0 0 1rem 0;">Your new account is now active and ready to use!</p>
                    
                    <div class="account-number">
                        <?php echo htmlspecialchars($newAccount['account_number']); ?>
                    </div>
                    
                    <p style="margin: 1rem 0 0 0; font-size: 1.1rem;">
                        Initial Deposit: <strong><?php echo number_format($newAccount['initial_deposit'], 2); ?> SDG</strong>
                    </p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Next Steps -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">What's Next?</h2>
                <p class="card-subtitle">Follow these steps to get the most out of your new account</p>
            </div>
            
            <div class="next-steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h4>Save Your Account Information</h4>
                        <p>Write down your account number and keep it in a safe place. You'll need it for all banking transactions.</p>
                    </div>
                </div>
                
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h4>Visit Our Branch</h4>
                        <p>Visit any Baraka Bank branch with your ID to collect your debit card and complete the account activation process.</p>
                    </div>
                </div>
                
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h4>Set Up Online Banking</h4>
                        <p>Register for our online banking platform to manage your account, transfer money, and pay bills from anywhere.</p>
                    </div>
                </div>
                
                <div class="step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h4>Download Our Mobile App</h4>
                        <p>Get the Baraka Bank mobile app for convenient banking on the go. Available on iOS and Android.</p>
                    </div>
                </div>
                
                <div class="step">
                    <div class="step-number">5</div>
                    <div class="step-content">
                        <h4>Explore Our Services</h4>
                        <p>Discover our full range of banking services including loans, investments, and insurance products.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Important Information -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Important Information</h2>
                <p class="card-subtitle">Please read and keep this information for your records</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                <div style="background: var(--light-gray); padding: 1.5rem; border-radius: var(--radius-md);">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">📞 Customer Support</h4>
                    <p><strong>Phone:</strong> +249-183-123456</p>
                    <p><strong>Email:</strong> support@barakabank.sd</p>
                    <p><strong>Hours:</strong> 24/7 Support Available</p>
                </div>
                
                <div style="background: var(--light-gray); padding: 1.5rem; border-radius: var(--radius-md);">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">🏦 Branch Locations</h4>
                    <p><strong>Main Branch:</strong> Khartoum City Center</p>
                    <p><strong>Omdurman:</strong> Al-Souq Al-Kabir</p>
                    <p><strong>Khartoum North:</strong> Industrial Area</p>
                </div>
                
                <div style="background: var(--light-gray); padding: 1.5rem; border-radius: var(--radius-md);">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">🔒 Security Tips</h4>
                    <p>• Never share your account details</p>
                    <p>• Use strong passwords for online banking</p>
                    <p>• Report suspicious activities immediately</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div style="text-align: center; margin: 2rem 0;">
            <a href="accounts.php" class="btn btn-primary btn-large" style="margin: 0.5rem;">
                View All Accounts
            </a>
            <a href="index.php" class="btn btn-secondary btn-large" style="margin: 0.5rem;">
                Open Another Account
            </a>
            <a href="about.php" class="btn btn-outline btn-large" style="margin: 0.5rem;">
                Learn More About Us
            </a>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2024 Baraka Bank Sudan. All rights reserved. | Licensed by Central Bank of Sudan</p>
    </footer>

    <!-- JavaScript for Print Function -->
    <script>
        // Auto-scroll to top on page load
        window.addEventListener('load', function() {
            window.scrollTo(0, 0);
        });
        
        // Print account details function
        function printAccountDetails() {
            window.print();
        }
        
        // Add print button if account details are available
        <?php if ($newAccount): ?>
        document.addEventListener('DOMContentLoaded', function() {
            const actionButtons = document.querySelector('[style*="text-align: center"]');
            const printButton = document.createElement('button');
            printButton.className = 'btn btn-outline btn-large';
            printButton.style.margin = '0.5rem';
            printButton.innerHTML = '🖨️ Print Details';
            printButton.onclick = printAccountDetails;
            actionButtons.appendChild(printButton);
        });
        <?php endif; ?>
        
        // Confetti animation (simple version)
        function createConfetti() {
            const colors = ['#1e3a8a', '#d97706', '#059669', '#dc2626'];
            for (let i = 0; i < 50; i++) {
                setTimeout(() => {
                    const confetti = document.createElement('div');
                    confetti.style.position = 'fixed';
                    confetti.style.top = '-10px';
                    confetti.style.left = Math.random() * 100 + 'vw';
                    confetti.style.width = '10px';
                    confetti.style.height = '10px';
                    confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                    confetti.style.pointerEvents = 'none';
                    confetti.style.zIndex = '9999';
                    confetti.style.borderRadius = '50%';
                    confetti.style.animation = 'fall 3s linear forwards';
                    
                    document.body.appendChild(confetti);
                    
                    setTimeout(() => {
                        confetti.remove();
                    }, 3000);
                }, i * 100);
            }
        }
        
        // Add confetti animation CSS
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fall {
                to {
                    transform: translateY(100vh) rotate(360deg);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
        
        // Trigger confetti on page load
        window.addEventListener('load', function() {
            setTimeout(createConfetti, 500);
        });
    </script>
</body>
</html>

