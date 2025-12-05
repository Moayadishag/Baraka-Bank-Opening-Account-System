<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Baraka Bank Sudan</title>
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
                    <li class="nav-item"><a href="about.php" class="active">About Us</a></li>
                    <li class="nav-item"><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container">
        <!-- Hero Section -->
        <div class="card">
            <div style="text-align: center; padding: 2rem 0;">
                <h1 style="color: var(--primary-blue); font-size: 2.5rem; margin-bottom: 1rem;">About Baraka Bank Sudan</h1>
                <p style="font-size: 1.2rem; color: var(--medium-gray); max-width: 800px; margin: 0 auto;">
                    Building bridges to financial prosperity through innovative banking solutions, 
                    exceptional customer service, and unwavering commitment to our community.
                </p>
            </div>
        </div>

        <!-- Our Story -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Our Story</h2>
                <p class="card-subtitle">A legacy of trust and excellence in Sudanese banking</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; align-items: center;">
                <div>
                    <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 1.5rem;">
                        Founded with a vision to transform banking in Sudan, Baraka Bank has been serving 
                        the financial needs of individuals, businesses, and communities for over five decades. 
                        Our journey began with a simple mission: to provide accessible, reliable, and 
                        innovative banking services that empower our customers to achieve their financial goals.
                    </p>
                    <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 1.5rem;">
                        Today, we stand as one of Sudan's leading financial institutions, with a network 
                        of branches across the country and a comprehensive suite of digital banking solutions. 
                        Our commitment to excellence has earned us the trust of over 100,000 customers 
                        who rely on us for their banking needs.
                    </p>
                </div>
                <div style="text-align: center;">
                    <div style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%); color: white; padding: 2rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
                        <h3 style="margin: 0 0 1rem 0;">Since 1970</h3>
                        <p style="margin: 0; font-size: 1.1rem;">Serving Sudan with Pride</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Our Values -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Our Core Values</h2>
                <p class="card-subtitle">The principles that guide everything we do</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 1.5rem;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%); border-radius: 50%; margin: 0 auto 1rem auto; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white;">
                        🛡️
                    </div>
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">Trust & Integrity</h4>
                    <p style="color: var(--medium-gray);">
                        We build lasting relationships through transparency, honesty, and ethical practices in all our dealings.
                    </p>
                </div>
                
                <div style="text-align: center; padding: 1.5rem;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--success-green) 0%, #10b981 100%); border-radius: 50%; margin: 0 auto 1rem auto; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white;">
                        🚀
                    </div>
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">Innovation</h4>
                    <p style="color: var(--medium-gray);">
                        We embrace technology and innovation to deliver cutting-edge banking solutions that meet evolving customer needs.
                    </p>
                </div>
                
                <div style="text-align: center; padding: 1.5rem;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--gold) 0%, var(--light-gold) 100%); border-radius: 50%; margin: 0 auto 1rem auto; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white;">
                        ⭐
                    </div>
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">Excellence</h4>
                    <p style="color: var(--medium-gray);">
                        We strive for excellence in every interaction, continuously improving our services and exceeding expectations.
                    </p>
                </div>
                
                <div style="text-align: center; padding: 1.5rem;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--warning-orange) 0%, #f59e0b 100%); border-radius: 50%; margin: 0 auto 1rem auto; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white;">
                        🤝
                    </div>
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">Community</h4>
                    <p style="color: var(--medium-gray);">
                        We are committed to supporting the growth and development of the communities we serve across Sudan.
                    </p>
                </div>
            </div>
        </div>

        <!-- Our Services -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Our Banking Services</h2>
                <p class="card-subtitle">Comprehensive financial solutions for all your needs</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                <div style="background: var(--light-gray); padding: 1.5rem; border-radius: var(--radius-md); border-left: 4px solid var(--primary-blue);">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">💳 Personal Banking</h4>
                    <ul style="color: var(--medium-gray); line-height: 1.6;">
                        <li>Savings and Current Accounts</li>
                        <li>Fixed Deposit Accounts</li>
                        <li>Student Accounts</li>
                        <li>Premium Banking Services</li>
                        <li>Debit and Credit Cards</li>
                    </ul>
                </div>
                
                <div style="background: var(--light-gray); padding: 1.5rem; border-radius: var(--radius-md); border-left: 4px solid var(--success-green);">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">🏢 Business Banking</h4>
                    <ul style="color: var(--medium-gray); line-height: 1.6;">
                        <li>Business Current Accounts</li>
                        <li>Trade Finance Solutions</li>
                        <li>Business Loans and Overdrafts</li>
                        <li>Cash Management Services</li>
                        <li>Payroll Services</li>
                    </ul>
                </div>
                
                <div style="background: var(--light-gray); padding: 1.5rem; border-radius: var(--radius-md); border-left: 4px solid var(--gold);">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">💰 Investment Services</h4>
                    <ul style="color: var(--medium-gray); line-height: 1.6;">
                        <li>Investment Advisory</li>
                        <li>Portfolio Management</li>
                        <li>Mutual Funds</li>
                        <li>Treasury Services</li>
                        <li>Foreign Exchange</li>
                    </ul>
                </div>
                
                <div style="background: var(--light-gray); padding: 1.5rem; border-radius: var(--radius-md); border-left: 4px solid var(--warning-orange);">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">📱 Digital Banking</h4>
                    <ul style="color: var(--medium-gray); line-height: 1.6;">
                        <li>Online Banking Platform</li>
                        <li>Mobile Banking App</li>
                        <li>SMS Banking Services</li>
                        <li>ATM Network</li>
                        <li>Electronic Fund Transfers</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Leadership Team -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Leadership Team</h2>
                <p class="card-subtitle">Experienced professionals leading our organization</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 1rem;">
                    <div style="width: 120px; height: 120px; background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%); border-radius: 50%; margin: 0 auto 1rem auto; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: white;">
                        👨‍💼
                    </div>
                    <h4 style="color: var(--primary-blue); margin-bottom: 0.5rem;">Ahmed Hassan Al-Bashir</h4>
                    <p style="color: var(--gold); font-weight: 600; margin-bottom: 0.5rem;">Chief Executive Officer</p>
                    <p style="color: var(--medium-gray); font-size: 0.9rem;">
                        25+ years of banking experience, leading digital transformation initiatives.
                    </p>
                </div>
                
                <div style="text-align: center; padding: 1rem;">
                    <div style="width: 120px; height: 120px; background: linear-gradient(135deg, var(--success-green) 0%, #10b981 100%); border-radius: 50%; margin: 0 auto 1rem auto; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: white;">
                        👩‍💼
                    </div>
                    <h4 style="color: var(--primary-blue); margin-bottom: 0.5rem;">Fatima Mohamed Ali</h4>
                    <p style="color: var(--gold); font-weight: 600; margin-bottom: 0.5rem;">Chief Financial Officer</p>
                    <p style="color: var(--medium-gray); font-size: 0.9rem;">
                        Expert in financial management and regulatory compliance with 20+ years experience.
                    </p>
                </div>
                
                <div style="text-align: center; padding: 1rem;">
                    <div style="width: 120px; height: 120px; background: linear-gradient(135deg, var(--gold) 0%, var(--light-gold) 100%); border-radius: 50%; margin: 0 auto 1rem auto; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: white;">
                        👨‍💻
                    </div>
                    <h4 style="color: var(--primary-blue); margin-bottom: 0.5rem;">Omar Ibrahim Yusuf</h4>
                    <p style="color: var(--gold); font-weight: 600; margin-bottom: 0.5rem;">Chief Technology Officer</p>
                    <p style="color: var(--medium-gray); font-size: 0.9rem;">
                        Technology visionary driving innovation in digital banking solutions.
                    </p>
                </div>
            </div>
        </div>

        <!-- Awards and Recognition -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Awards & Recognition</h2>
                <p class="card-subtitle">Celebrating our achievements and milestones</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                <div style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%); color: white; padding: 1.5rem; border-radius: var(--radius-md); text-align: center;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">🏆</div>
                    <h4 style="margin: 0 0 0.5rem 0;">2023</h4>
                    <p style="margin: 0; font-size: 0.9rem;">Best Digital Banking Platform - Sudan Banking Awards</p>
                </div>
                
                <div style="background: linear-gradient(135deg, var(--success-green) 0%, #10b981 100%); color: white; padding: 1.5rem; border-radius: var(--radius-md); text-align: center;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">⭐</div>
                    <h4 style="margin: 0 0 0.5rem 0;">2022</h4>
                    <p style="margin: 0; font-size: 0.9rem;">Excellence in Customer Service - African Banking Excellence</p>
                </div>
                
                <div style="background: linear-gradient(135deg, var(--gold) 0%, var(--light-gold) 100%); color: white; padding: 1.5rem; border-radius: var(--radius-md); text-align: center;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">🎖️</div>
                    <h4 style="margin: 0 0 0.5rem 0;">2021</h4>
                    <p style="margin: 0; font-size: 0.9rem;">Most Trusted Bank - Sudan Financial Services Awards</p>
                </div>
                
                <div style="background: linear-gradient(135deg, var(--warning-orange) 0%, #f59e0b 100%); color: white; padding: 1.5rem; border-radius: var(--radius-md); text-align: center;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">🌟</div>
                    <h4 style="margin: 0 0 0.5rem 0;">2020</h4>
                    <p style="margin: 0; font-size: 0.9rem;">Innovation in Banking Technology - Central Bank Recognition</p>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div style="text-align: center; margin: 2rem 0;">
            <h3 style="color: var(--primary-blue); margin-bottom: 1rem;">Ready to Join Our Banking Family?</h3>
            <p style="color: var(--medium-gray); margin-bottom: 2rem; font-size: 1.1rem;">
                Experience the difference of banking with Baraka Bank Sudan
            </p>
            <a href="index.php" class="btn btn-primary btn-large" style="margin: 0.5rem;">
                Open Your Account Today
            </a>
            <a href="contact.php" class="btn btn-secondary btn-large" style="margin: 0.5rem;">
                Contact Us
            </a>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2024 Baraka Bank Sudan. All rights reserved. | Licensed by Central Bank of Sudan</p>
    </footer>
</body>
</html>

