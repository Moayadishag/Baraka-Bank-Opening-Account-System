<?php
session_start();

// Handle contact form submission
$successMessage = $_SESSION['success_message'] ?? '';
$errorMessage = $_SESSION['error_message'] ?? '';
unset($_SESSION['success_message'], $_SESSION['error_message']);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'contact') {
    // In a real application, you would process the contact form here
    // For demo purposes, we'll just show a success message
    $_SESSION['success_message'] = "Thank you for your message! We will get back to you within 24 hours.";
    header('Location: contact.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Baraka Bank Sudan</title>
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
                    <li class="nav-item"><a href="accounts.php">View Accounts</a></li>
                    <li class="nav-item"><a href="about.php">About Us</a></li>
                    <li class="nav-item"><a href="contact.php" class="active">Contact</a></li>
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

        <!-- Hero Section -->
        <div class="card">
            <div style="text-align: center; padding: 2rem 0;">
                <h1 style="color: var(--primary-blue); font-size: 2.5rem; margin-bottom: 1rem;">Get in Touch</h1>
                <p style="font-size: 1.2rem; color: var(--medium-gray); max-width: 800px; margin: 0 auto;">
                    We're here to help you with all your banking needs. Reach out to us through any of the channels below 
                    or visit one of our convenient branch locations.
                </p>
            </div>
        </div>

        <!-- Contact Information -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
            <!-- Customer Service -->
            <div class="card">
                <div style="text-align: center; padding: 1rem;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%); border-radius: 50%; margin: 0 auto 1rem auto; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white;">
                        📞
                    </div>
                    <h3 style="color: var(--primary-blue); margin-bottom: 1rem;">Customer Service</h3>
                    <div style="text-align: left;">
                        <p><strong>Phone:</strong> +249-183-123456</p>
                        <p><strong>Toll Free:</strong> 800-BARAKA (800-227252)</p>
                        <p><strong>International:</strong> +249-183-123456</p>
                        <p><strong>Hours:</strong> 24/7 Support Available</p>
                        <p><strong>Languages:</strong> Arabic, English</p>
                    </div>
                </div>
            </div>

            <!-- Email Support -->
            <div class="card">
                <div style="text-align: center; padding: 1rem;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--success-green) 0%, #10b981 100%); border-radius: 50%; margin: 0 auto 1rem auto; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white;">
                        ✉️
                    </div>
                    <h3 style="color: var(--primary-blue); margin-bottom: 1rem;">Email Support</h3>
                    <div style="text-align: left;">
                        <p><strong>General Inquiries:</strong> info@barakabank.sd</p>
                        <p><strong>Customer Support:</strong> support@barakabank.sd</p>
                        <p><strong>Business Banking:</strong> business@barakabank.sd</p>
                        <p><strong>Complaints:</strong> complaints@barakabank.sd</p>
                        <p><strong>Response Time:</strong> Within 24 hours</p>
                    </div>
                </div>
            </div>

            <!-- Emergency Services -->
            <div class="card">
                <div style="text-align: center; padding: 1rem;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--error-red) 0%, #ef4444 100%); border-radius: 50%; margin: 0 auto 1rem auto; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white;">
                        🚨
                    </div>
                    <h3 style="color: var(--primary-blue); margin-bottom: 1rem;">Emergency Services</h3>
                    <div style="text-align: left;">
                        <p><strong>Lost/Stolen Cards:</strong> +249-183-999888</p>
                        <p><strong>Fraud Reporting:</strong> +249-183-999777</p>
                        <p><strong>Emergency Cash:</strong> +249-183-999666</p>
                        <p><strong>Available:</strong> 24/7/365</p>
                        <p><strong>Response:</strong> Immediate</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Branch Locations -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Branch Locations</h2>
                <p class="card-subtitle">Visit us at any of our convenient locations across Sudan</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                <!-- Main Branch -->
                <div style="background: var(--light-gray); padding: 1.5rem; border-radius: var(--radius-md); border-left: 4px solid var(--primary-blue);">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">🏢 Main Branch - Khartoum</h4>
                    <p><strong>Address:</strong> Al-Qasr Street, Block 15, Khartoum</p>
                    <p><strong>Phone:</strong> +249-183-123456</p>
                    <p><strong>Hours:</strong> Sun-Thu: 8:00 AM - 4:00 PM</p>
                    <p><strong>Services:</strong> Full Banking Services, Safe Deposit Boxes</p>
                    <p><strong>ATM:</strong> 24/7 Available</p>
                </div>

                <!-- Omdurman Branch -->
                <div style="background: var(--light-gray); padding: 1.5rem; border-radius: var(--radius-md); border-left: 4px solid var(--success-green);">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">🏪 Omdurman Branch</h4>
                    <p><strong>Address:</strong> Al-Souq Al-Kabir, Omdurman</p>
                    <p><strong>Phone:</strong> +249-187-654321</p>
                    <p><strong>Hours:</strong> Sun-Thu: 8:30 AM - 3:30 PM</p>
                    <p><strong>Services:</strong> Personal & Business Banking</p>
                    <p><strong>ATM:</strong> 24/7 Available</p>
                </div>

                <!-- Khartoum North Branch -->
                <div style="background: var(--light-gray); padding: 1.5rem; border-radius: var(--radius-md); border-left: 4px solid var(--gold);">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">🏭 Khartoum North Branch</h4>
                    <p><strong>Address:</strong> Industrial Area, Khartoum North</p>
                    <p><strong>Phone:</strong> +249-185-987654</p>
                    <p><strong>Hours:</strong> Sun-Thu: 8:00 AM - 4:00 PM</p>
                    <p><strong>Services:</strong> Business Banking, Trade Finance</p>
                    <p><strong>ATM:</strong> 24/7 Available</p>
                </div>

                <!-- Port Sudan Branch -->
                <div style="background: var(--light-gray); padding: 1.5rem; border-radius: var(--radius-md); border-left: 4px solid var(--warning-orange);">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">⚓ Port Sudan Branch</h4>
                    <p><strong>Address:</strong> Port Area, Red Sea State</p>
                    <p><strong>Phone:</strong> +249-311-456789</p>
                    <p><strong>Hours:</strong> Sun-Thu: 8:30 AM - 3:30 PM</p>
                    <p><strong>Services:</strong> Trade Finance, Foreign Exchange</p>
                    <p><strong>ATM:</strong> 24/7 Available</p>
                </div>

                <!-- Kassala Branch -->
                <div style="background: var(--light-gray); padding: 1.5rem; border-radius: var(--radius-md); border-left: 4px solid var(--secondary-blue);">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">🌾 Kassala Branch</h4>
                    <p><strong>Address:</strong> Central Market Area, Kassala</p>
                    <p><strong>Phone:</strong> +249-441-789123</p>
                    <p><strong>Hours:</strong> Sun-Thu: 8:30 AM - 3:30 PM</p>
                    <p><strong>Services:</strong> Agricultural Finance, Personal Banking</p>
                    <p><strong>ATM:</strong> 24/7 Available</p>
                </div>

                <!-- Nyala Branch -->
                <div style="background: var(--light-gray); padding: 1.5rem; border-radius: var(--radius-md); border-left: 4px solid var(--error-red);">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">🏜️ Nyala Branch</h4>
                    <p><strong>Address:</strong> Commercial District, Nyala</p>
                    <p><strong>Phone:</strong> +249-271-321654</p>
                    <p><strong>Hours:</strong> Sun-Thu: 8:30 AM - 3:30 PM</p>
                    <p><strong>Services:</strong> Personal Banking, Microfinance</p>
                    <p><strong>ATM:</strong> 24/7 Available</p>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Send Us a Message</h2>
                <p class="card-subtitle">Have a question or need assistance? We'd love to hear from you!</p>
            </div>
            
            <form action="contact.php" method="POST" id="contactForm">
                <input type="hidden" name="action" value="contact">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name" class="form-label required">Full Name</label>
                        <input type="text" id="name" name="name" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label required">Email Address</label>
                        <input type="email" id="email" name="email" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="form-input" placeholder="+249123456789">
                    </div>
                    
                    <div class="form-group">
                        <label for="subject" class="form-label required">Subject</label>
                        <select id="subject" name="subject" class="form-select" required>
                            <option value="">Select Subject</option>
                            <option value="account_inquiry">Account Inquiry</option>
                            <option value="loan_application">Loan Application</option>
                            <option value="card_services">Card Services</option>
                            <option value="online_banking">Online Banking</option>
                            <option value="complaint">Complaint</option>
                            <option value="suggestion">Suggestion</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="message" class="form-label required">Message</label>
                    <textarea id="message" name="message" class="form-textarea" rows="6" 
                              placeholder="Please describe your inquiry or concern in detail..." required></textarea>
                </div>
                
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" required style="margin: 0;">
                        <span>I agree to the <a href="#" style="color: var(--primary-blue);">Privacy Policy</a> and <a href="#" style="color: var(--primary-blue);">Terms of Service</a></span>
                    </label>
                </div>
                
                <div style="text-align: center; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary btn-large">
                        Send Message
                    </button>
                    <button type="reset" class="btn btn-outline" style="margin-left: 1rem;">
                        Clear Form
                    </button>
                </div>
            </form>
        </div>

        <!-- FAQ Section -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Frequently Asked Questions</h2>
                <p class="card-subtitle">Quick answers to common questions</p>
            </div>
            
            <div style="display: grid; gap: 1rem;">
                <div style="border: 1px solid var(--light-gray); border-radius: var(--radius-md); overflow: hidden;">
                    <div style="background: var(--light-gray); padding: 1rem; cursor: pointer;" onclick="toggleFAQ(1)">
                        <h4 style="margin: 0; color: var(--primary-blue);">What documents do I need to open an account?</h4>
                    </div>
                    <div id="faq1" style="padding: 1rem; display: none;">
                        <p>You need a valid national ID, proof of address, and initial deposit. For business accounts, additional documentation may be required.</p>
                    </div>
                </div>
                
                <div style="border: 1px solid var(--light-gray); border-radius: var(--radius-md); overflow: hidden;">
                    <div style="background: var(--light-gray); padding: 1rem; cursor: pointer;" onclick="toggleFAQ(2)">
                        <h4 style="margin: 0; color: var(--primary-blue);">How can I access my account online?</h4>
                    </div>
                    <div id="faq2" style="padding: 1rem; display: none;">
                        <p>You can access your account through our website or mobile app. Visit any branch to register for online banking services.</p>
                    </div>
                </div>
                
                <div style="border: 1px solid var(--light-gray); border-radius: var(--radius-md); overflow: hidden;">
                    <div style="background: var(--light-gray); padding: 1rem; cursor: pointer;" onclick="toggleFAQ(3)">
                        <h4 style="margin: 0; color: var(--primary-blue);">What are your ATM withdrawal limits?</h4>
                    </div>
                    <div id="faq3" style="padding: 1rem; display: none;">
                        <p>Daily ATM withdrawal limits vary by account type. Standard accounts have a 5,000 SDG daily limit, while premium accounts have higher limits.</p>
                    </div>
                </div>
                
                <div style="border: 1px solid var(--light-gray); border-radius: var(--radius-md); overflow: hidden;">
                    <div style="background: var(--light-gray); padding: 1rem; cursor: pointer;" onclick="toggleFAQ(4)">
                        <h4 style="margin: 0; color: var(--primary-blue);">How do I report a lost or stolen card?</h4>
                    </div>
                    <div id="faq4" style="padding: 1rem; display: none;">
                        <p>Call our emergency hotline at +249-183-999888 immediately. Our 24/7 support team will block your card and arrange for a replacement.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2024 Baraka Bank Sudan. All rights reserved. | Licensed by Central Bank of Sudan</p>
    </footer>

    <!-- JavaScript -->
    <script>
        function toggleFAQ(num) {
            const faq = document.getElementById('faq' + num);
            if (faq.style.display === 'none' || faq.style.display === '') {
                faq.style.display = 'block';
            } else {
                faq.style.display = 'none';
            }
        }
        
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
        
        // Form validation
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value.trim();
            
            if (!name || !email || !subject || !message) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return;
            }
            
            if (message.length < 10) {
                e.preventDefault();
                alert('Please provide a more detailed message (at least 10 characters).');
                return;
            }
        });
    </script>
</body>
</html>

