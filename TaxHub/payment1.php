<?php
// Set session timeout to 5 minutes
ini_set('session.gc_maxlifetime', 300);
session_set_cookie_params(300);

session_start();

// Check if this is a reload attempt
if (isset($_SESSION['payment_page_loaded'])) {
    header("Location: logout.php");
    exit();
}

// Mark that the payment page has been loaded
$_SESSION['payment_page_loaded'] = true;

// Ensure tax details are available in session
if (!isset($_SESSION['water_tax_details'])) {
    header("Location: index.php");
    exit();
}

$user_email = $_SESSION['user_email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - TaxHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap");

        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3f37c9;
            --accent: #f72585;
            --accent-light: #ff70a6;
            --dark: #1a1a2e;
            --light: #f8f9fa;
            --success: #4cc9f0;
            --success-light: #80ddf6;
            --warning: #f8961e;
            --warning-light: #ffb347;
            --danger: #ef233c;
            --danger-light: #ff6b7f;
            --gray: #6c757d;
            --purple: #7209b7;
            --purple-light: #9d4edd;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            overflow-x: hidden;
            color: var(--dark);
        }

        .background-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.15;
            filter: blur(60px);
            animation: float 15s infinite ease-in-out;
            transform-origin: center center;
        }

        .shape-1 {
            width: 600px;
            height: 600px;
            background: var(--primary);
            top: -150px;
            left: -150px;
            animation-duration: 20s;
        }

        .shape-2 {
            width: 500px;
            height: 500px;
            background: var(--accent);
            bottom: -150px;
            right: -150px;
            animation-duration: 25s;
            animation-direction: reverse;
        }

        .shape-3 {
            width: 400px;
            height: 400px;
            background: var(--success);
            top: 20%;
            right: 10%;
            animation-duration: 18s;
        }

        .shape-4 {
            width: 350px;
            height: 350px;
            background: var(--purple);
            bottom: 15%;
            left: 10%;
            animation-duration: 22s;
            animation-direction: reverse;
        }

        .shape-5 {
            width: 300px;
            height: 300px;
            background: var(--warning);
            top: 70%;
            left: 30%;
            animation-duration: 16s;
        }

        @keyframes float {
            0%, 100% {
                transform: translate(0, 0) rotate(0deg);
            }
            25% {
                transform: translate(50px, 80px) rotate(5deg);
            }
            50% {
                transform: translate(30px, 50px) rotate(-5deg);
            }
            75% {
                transform: translate(-30px, -20px) rotate(3deg);
            }
        }

        .content {
            position: relative;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        .container {
            display: flex;
            flex-direction: column;
            max-width: 900px;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeInUp 0.8s ease-out, glow 8s infinite alternate;
        }

        @keyframes glow {
            0% {
                box-shadow: 0 0 20px rgba(67, 97, 238, 0.3);
            }
            33% {
                box-shadow: 0 0 30px rgba(247, 37, 133, 0.3);
            }
            66% {
                box-shadow: 0 0 25px rgba(76, 201, 240, 0.3);
            }
            100% {
                box-shadow: 0 0 35px rgba(114, 9, 183, 0.3);
            }
        }

        .payment-header {
            padding: 2rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--purple) 100%);
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .payment-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 30%, rgba(255,255,255,0.1) 0%, transparent 20%),
                radial-gradient(circle at 80% 70%, rgba(255,255,255,0.1) 0%, transparent 20%);
            opacity: 0.5;
            animation: shine 8s infinite alternate;
        }

        @keyframes shine {
            0% {
                background-position: 20% 30%, 80% 70%;
            }
            100% {
                background-position: 30% 40%, 70% 80%;
            }
        }

        .logo {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .logo i {
            margin-right: 15px;
            font-size: 2.5rem;
            color: var(--accent-light);
            filter: drop-shadow(0 2px 5px rgba(0, 0, 0, 0.2));
        }

        .payment-header h2 {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .payment-body {
            padding: 3rem;
        }

        .timeout-warning {
            background: rgba(239, 35, 60, 0.1);
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            text-align: center;
            border-left: 4px solid var(--danger);
            animation: shake 0.5s ease-in-out, pulse 2s infinite;
        }

        .timeout-warning i {
            margin-right: 10px;
            color: var(--danger);
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .payment-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .payment-section {
            margin-bottom: 1.5rem;
        }

        .payment-section h3 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--primary);
            position: relative;
            display: inline-block;
        }

        .payment-section h3::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .input-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }

        .input-group input,
        .input-group select {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            font-size: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .input-group input:focus,
        .input-group select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.2);
            outline: none;
            background-color: white;
            transform: translateY(-2px);
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            transition: all 0.3s ease;
            font-size: 1.2rem;
            width: 20px;
            text-align: center;
        }

        input:focus + .input-icon {
            color: var(--primary);
            transform: translateY(-50%) scale(1.2);
        }

        .input-group select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236c757d' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 12px;
            padding-right: 2.5rem;
        }

        .payment-methods {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .payment-method {
            display: flex;
            align-items: center;
            padding: 1.2rem;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }

        .payment-method:hover {
            border-color: var(--primary-light);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.1);
            transform: translateY(-3px);
        }

        .payment-method.active {
            border-color: var(--primary);
            background: rgba(67, 97, 238, 0.05);
        }

        .payment-method img {
            width: 50px;
            height: auto;
            margin-right: 1rem;
            border-radius: 8px;
        }

        .method-info {
            flex: 1;
        }

        .method-info h4 {
            font-size: 1.1rem;
            margin-bottom: 0.3rem;
            color: var(--dark);
        }

        .method-info p {
            font-size: 0.9rem;
            color: var(--gray);
        }

        .payment-method .check-icon {
            color: #e9ecef;
            font-size: 1.3rem;
            transition: all 0.3s ease;
        }

        .payment-method.active .check-icon {
            color: var(--primary);
        }

        .amount-display {
            background: rgba(76, 201, 240, 0.1);
            padding: 1.5rem;
            border-radius: 12px;
            text-align: center;
            border-left: 4px solid var(--success);
            margin-top: 1.5rem;
        }

        .amount-display h4 {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        .amount-display .amount {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
        }

        .fine-amount {
            color: var(--danger);
            font-weight: 600;
            margin-top: 0.5rem;
        }

        .btn-submit {
            grid-column: span 2;
            padding: 1.2rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--purple) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
        }

        .btn-submit::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.3), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .btn-submit:hover::after {
            transform: translateX(100%);
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--purple-light) 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4);
        }

        .success-message {
            display: none;
            background: rgba(76, 201, 240, 0.1);
            padding: 2rem;
            border-radius: 12px;
            margin-top: 2rem;
            text-align: center;
            border-left: 4px solid var(--success);
            animation: fadeIn 0.5s ease-out;
        }

        .success-message h3 {
            font-size: 1.5rem;
            color: var(--success);
            margin-bottom: 1rem;
        }

        .success-message p {
            color: var(--dark);
            margin-bottom: 1rem;
        }

        .navigation-blocker {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.7);
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 1.5rem;
            text-align: center;
            display: none;
        }
        
        .navigation-blocker-content {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            color: var(--dark);
            max-width: 500px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            animation: fadeInUp 0.5s ease-out;
        }
        
        .navigation-blocker-content i {
            color: var(--danger);
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .navigation-blocker-btn {
            padding: 1rem 2rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--purple) 100%);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s;
            margin-top: 1.5rem;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }
        
        .navigation-blocker-btn:hover {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--purple-light) 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4);
        }

        /* Floating particles */
        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            animation: float-particle 15s infinite linear;
            opacity: 0;
        }

        @keyframes float-particle {
            0% {
                transform: translateY(0) translateX(0) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) translateX(100px) rotate(360deg);
                opacity: 0;
            }
        }

        /* Responsive styles */
        @media (max-width: 768px) {
            .payment-grid {
                grid-template-columns: 1fr;
            }
            
            .btn-submit {
                grid-column: span 1;
            }
            
            .payment-body {
                padding: 2rem;
            }
            
            .logo {
                font-size: 2rem;
            }
            
            .payment-header h2 {
                font-size: 1.5rem;
            }
            
            .navigation-blocker-content {
                max-width: 90%;
                padding: 1.5rem;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="background-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
        <div class="shape shape-5"></div>
    </div>
    
    <div class="particles" id="particles"></div>
    
    <div class="content">
        <div class="container animate__animated animate__fadeIn">
            <div class="payment-header">
                <h1 class="logo">
                    <i class="fas fa-landmark"></i> TaxHub
                </h1>
                <h2>Water Tax Payment</h2>
            </div>
            
            <div class="payment-body">
                <div class="timeout-warning">
                    <i class="fas fa-clock"></i> 
                    <span id="timeoutCountdown">05:00</span> remaining to complete payment
                </div>
                
                <form id="paymentForm" action="water-tax-receipt.php" method="post">
                    <div class="payment-grid">
                        <div class="payment-section">
                            <h3>Payment Details</h3>
                            
                            <div id="cardDetails">
                                <div class="input-group">
                                    <label>Card Accepted</label>
                                    <img src="cc1.png" alt="Credit/Debit Cards" style="width: 100%; max-width: 300px; border-radius: 8px; margin-bottom: 1rem;">
                                </div>
                                
                                <div class="input-group">
                                    <label for="cardName">Name on Card</label>
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" id="cardName" name="cardName" placeholder="Enter card name" required>
                                </div>
                                
                                <div class="input-group">
                                    <label for="cardNum">Card Number</label>
                                    <i class="fas fa-credit-card input-icon"></i>
                                    <input type="text" id="cardNum" name="cardNum" placeholder="1111 2222 3333 4444" maxlength="16" required>
                                </div>
                                
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                    <div class="input-group">
                                        <label for="expMonth">Expiry Month</label>
                                        <i class="fas fa-calendar input-icon"></i>
                                        <select id="expMonth" name="expMonth" required>
                                            <option value="">Month</option>
                                            <option value="01">01 - January</option>
                                            <option value="02">02 - February</option>
                                            <option value="03">03 - March</option>
                                            <option value="04">04 - April</option>
                                            <option value="05">05 - May</option>
                                            <option value="06">06 - June</option>
                                            <option value="07">07 - July</option>
                                            <option value="08">08 - August</option>
                                            <option value="09">09 - September</option>
                                            <option value="10">10 - October</option>
                                            <option value="11">11 - November</option>
                                            <option value="12">12 - December</option>
                                        </select>
                                    </div>
                                    
                                    <div class="input-group">
                                        <label for="expYear">Expiry Year</label>
                                        <i class="fas fa-calendar input-icon"></i>
                                        <select id="expYear" name="expYear" required>
                                            <option value="">Year</option>
                                            <option value="2023">2023</option>
                                            <option value="2024">2024</option>
                                            <option value="2025">2025</option>
                                            <option value="2026">2026</option>
                                            <option value="2027">2027</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="input-group">
                                    <label for="cvv">CVV</label>
                                    <i class="fas fa-lock input-icon"></i>
                                    <input type="text" id="cvv" name="cvv" placeholder="123" maxlength="4" required>
                                </div>
                            </div>
                            
                            <div id="upiDetails" style="display: none;">
                                <div class="input-group">
                                    <label>UPI Payment</label>
                                    <img src="uppp.jpg" alt="UPI Payment" style="width: 100%; max-width: 200px; border-radius: 8px; margin-bottom: 1rem;">
                                </div>
                                
                                <div class="input-group">
                                    <label for="upiId">UPI ID</label>
                                    <i class="fas fa-mobile-alt input-icon"></i>
                                    <input type="text" id="upiId" name="upiId" placeholder="yourname@upi" required>
                                </div>
                                
                                <div class="input-group">
                                    <label for="upiBank">Bank Name</label>
                                    <i class="fas fa-university input-icon"></i>
                                    <select id="upiBank" name="upiBank" required>
                                        <option value="">Select your bank</option>
                                        <option value="SBI">State Bank of India</option>
                                        <option value="HDFC">HDFC Bank</option>
                                        <option value="ICICI">ICICI Bank</option>
                                        <option value="Axis">Axis Bank</option>
                                        <option value="BOB">Bank of Baroda</option>
                                        <option value="PNB">Punjab National Bank</option>
                                        <option value="Other">Other Bank</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="payment-section">
                            <h3>Payment Method</h3>
                            
                            <div class="payment-methods">
                                <div class="payment-method active" onclick="selectPaymentMethod('card')">
                                    <img src="cc1.png" alt="Credit Card">
                                    <div class="method-info">
                                        <h4>Credit/Debit Card</h4>
                                        <p>Pay using Visa, Mastercard, Rupay, etc.</p>
                                    </div>
                                    <i class="fas fa-check-circle check-icon"></i>
                                </div>
                                
                                <div class="payment-method" onclick="selectPaymentMethod('upi')">
                                    <img src="uppp.jpg" alt="UPI">
                                    <div class="method-info">
                                        <h4>UPI Payment</h4>
                                        <p>Pay using any UPI app like Google Pay, PhonePe</p>
                                    </div>
                                    <i class="fas fa-check-circle check-icon"></i>
                                </div>
                            </div>
                            
                            <div class="amount-display">
                                <h4>Amount to Pay</h4>
                                <div class="amount">₹<?php 
                                    if (isset($_SESSION['water_tax_details']['formatted_total_water_tax'])) {
                                        echo $_SESSION['water_tax_details']['formatted_total_water_tax'];
                                    } else {
                                        echo "0.00";
                                    }
                                ?></div>
                                
                                <?php if (isset($_SESSION['water_tax_details']['fine_amount']) && $_SESSION['water_tax_details']['fine_amount'] > 0): ?>
                                    <div class="fine-amount">
                                        (Including fine: ₹<?php echo number_format($_SESSION['water_tax_details']['fine_amount'], 2); ?>)
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <button type="button" class="btn-submit" onclick="processPayment()">
                            <i class="fas fa-lock"></i> Complete Payment
                        </button>
                    </div>
                </form>
                
                <div class="success-message" id="successMessage">
                    <h3>Payment Successful!</h3>
                    <p>Redirecting to your receipt...</p>
                    <div style="margin-top: 1rem;">
                        <i class="fas fa-spinner fa-spin" style="font-size: 1.5rem; color: var(--success);"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="navigationBlocker" class="navigation-blocker">
        <div class="navigation-blocker-content">
            <i class="fas fa-exclamation-triangle"></i>
            <h3>Payment In Progress</h3>
            <p>Please complete your payment on this page.</p>
            <p>Navigating away will cancel your transaction.</p>
            <button onclick="hideBlocker()" class="navigation-blocker-btn">
                Continue Payment
            </button>
        </div>
    </div>

    <script>
        // Create floating particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 30;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                // Random size between 2px and 6px
                const size = Math.random() * 4 + 2;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                
                // Random position
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.bottom = `-${size}px`;
                
                // Random animation duration between 10s and 20s
                const duration = Math.random() * 10 + 10;
                particle.style.animationDuration = `${duration}s`;
                
                // Random delay
                particle.style.animationDelay = `${Math.random() * 10}s`;
                
                // Random color
                const colors = ['#4361ee', '#f72585', '#4cc9f0', '#7209b7', '#f8961e'];
                particle.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                
                particlesContainer.appendChild(particle);
            }
        }
        
        // Strict navigation prevention
        (function() {
            const navigationBlocker = document.getElementById('navigationBlocker');
            let isPaymentComplete = false;
            
            // Store the original page title
            const originalTitle = document.title;
            
            // Show blocker when attempting to navigate away
            function showBlocker() {
                if (!isPaymentComplete) {
                    navigationBlocker.style.display = 'flex';
                    return true;
                }
            }
            
            // Hide blocker when continuing payment
            function hideBlocker() {
                navigationBlocker.style.display = 'none';
            }
            
            // Make blocker function available globally
            window.hideBlocker = hideBlocker;
            
            // Block all navigation attempts
            window.addEventListener('beforeunload', function(e) {
                if (!isPaymentComplete) {
                    e.preventDefault();
                    e.returnValue = '';
                    const confirmationMessage = 'Your payment is in progress. Are you sure you want to leave?';
                    (e || window.event).returnValue = confirmationMessage;
                    showBlocker();
                    return confirmationMessage;
                }
            });
            
            // Block back button using History API
            history.pushState(null, null, document.URL);
            window.addEventListener('popstate', function() {
                if (!isPaymentComplete) {
                    history.pushState(null, null, document.URL);
                    showBlocker();
                }
            });
            
            // Block all refresh methods
            document.addEventListener('keydown', function(e) {
                if (!isPaymentComplete && (
                    e.key === 'F5' || e.key === 'F11' || 
                    (e.ctrlKey && (e.key === 'r' || e.key === 'R')) ||
                    (e.metaKey && (e.key === 'r' || e.key === 'R')) ||
                    (e.altKey && e.key === 'F4')
                )) {
                    e.preventDefault();
                    window.location.href = 'logout.php';
                }
            });
            
            // Disable right-click menu
            document.addEventListener('contextmenu', function(e) {
                if (!isPaymentComplete) {
                    e.preventDefault();
                    window.location.href = 'logout.php';
                }
            });
            
            // Change title when user tries to leave
            window.addEventListener('blur', function() {
                if (!isPaymentComplete) {
                    document.title = "⚠️ Payment In Progress - Come Back!";
                }
            });
            
            window.addEventListener('focus', function() {
                if (!isPaymentComplete) {
                    document.title = originalTitle;
                }
            });
            
            // Disable developer tools
            document.addEventListener('keydown', function(e) {
                if (!isPaymentComplete && (
                    (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'i')) ||
                    e.key === 'F12'
                )) {
                    e.preventDefault();
                    window.location.href = 'logout.php';
                }
            });
            
            // 5-minute timeout functionality
            let timeoutTimer;
            let timeoutDuration = 5 * 60 * 1000;
            
            function startTimeoutTimer() {
                if (timeoutTimer) clearTimeout(timeoutTimer);
                
                timeoutTimer = setTimeout(function() {
                    if (!isPaymentComplete) {
                        window.location.href = 'logout.php';
                    }
                }, timeoutDuration);
                
                // Reset timer on activity
                const activityEvents = ['mousemove', 'keypress', 'click', 'scroll', 'touchstart'];
                activityEvents.forEach(event => {
                    document.addEventListener(event, resetTimeoutTimer, {passive: true});
                });
            }
            
            function resetTimeoutTimer() {
                startTimeoutTimer();
            }
            
            // Start timers
            window.addEventListener('load', startTimeoutTimer);
            
            // Countdown timer
            let remainingTime = 5 * 60;
            let countdownInterval = setInterval(function() {
                const minutes = Math.floor(remainingTime / 60);
                const seconds = remainingTime % 60;
                document.getElementById('timeoutCountdown').textContent = 
                    `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                remainingTime--;
                
                if (remainingTime < 0) {
                    clearInterval(countdownInterval);
                    window.location.href = 'logout.php';
                }
            }, 1000);
            
            // Payment method selection
            function selectPaymentMethod(method) {
                // Remove active class from all payment methods
                const paymentMethods = document.querySelectorAll('.payment-method');
                paymentMethods.forEach(pm => {
                    pm.classList.remove('active');
                    const icon = pm.querySelector('.check-icon');
                    icon.style.color = '#e9ecef';
                });
                
                // Add active class to selected method
                const selectedMethod = document.querySelector(`.payment-method[onclick*="${method}"]`);
                selectedMethod.classList.add('active');
                const selectedIcon = selectedMethod.querySelector('.check-icon');
                selectedIcon.style.color = 'var(--primary)';
                
                // Show/hide payment details sections
                if (method === 'card') {
                    document.getElementById('cardDetails').style.display = 'block';
                    document.getElementById('upiDetails').style.display = 'none';
                } else if (method === 'upi') {
                    document.getElementById('cardDetails').style.display = 'none';
                    document.getElementById('upiDetails').style.display = 'block';
                }
            }
            
            // Validate card payment
            function validateCardPayment() {
                const cardName = document.getElementById('cardName').value;
                const cardNum = document.getElementById('cardNum').value;
                const expMonth = document.getElementById('expMonth').value;
                const expYear = document.getElementById('expYear').value;
                const cvv = document.getElementById('cvv').value;
                
                if (!cardName) {
                    alert('Please enter the name on card');
                    return false;
                }
                
                if (!cardNum || cardNum.length < 16) {
                    alert('Please enter a valid 16-digit card number');
                    return false;
                }
                
                if (!expMonth) {
                    alert('Please select expiry month');
                    return false;
                }
                
                if (!expYear) {
                    alert('Please select expiry year');
                    return false;
                }
                
                if (!cvv || cvv.length < 3) {
                    alert('Please enter a valid CVV (3-4 digits)');
                    return false;
                }
                
                return true;
            }
            
            // Validate UPI payment
            function validateUpiPayment() {
                const upiId = document.getElementById('upiId').value;
                const upiBank = document.getElementById('upiBank').value;
                
                if (!upiId) {
                    alert('Please enter your UPI ID');
                    return false;
                }
                
                // Basic UPI ID validation (should contain @)
                if (!upiId.includes('@')) {
                    alert('Please enter a valid UPI ID (e.g., yourname@upi)');
                    return false;
                }
                
                if (!upiBank) {
                    alert('Please select your bank');
                    return false;
                }
                
                return true;
            }
            
            // Process payment
            function processPayment() {
                const paymentMethod = document.querySelector('.payment-method.active h4').textContent;
                let isValid = false;
                
                if (paymentMethod.includes('Credit/Debit Card')) {
                    isValid = validateCardPayment();
                } else if (paymentMethod.includes('UPI Payment')) {
                    isValid = validateUpiPayment();
                }
                
                if (isValid) {
                    const submitButton = document.querySelector('.btn-submit');
                    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right: 10px;"></i> Processing...';
                    submitButton.disabled = true;
                    
                    // Simulate API call
                    setTimeout(() => {
                        clearTimeout(timeoutTimer);
                        clearInterval(countdownInterval);
                        isPaymentComplete = true;
                        
                        // Show success animation
                        submitButton.innerHTML = '<i class="fas fa-check" style="margin-right: 10px;"></i> Payment Successful!';
                        submitButton.style.background = 'linear-gradient(135deg, var(--success) 0%, var(--success-light) 100%)';
                        
                        // Show success message
                        document.getElementById('successMessage').style.display = 'block';
                        
                        // Redirect after delay
                        setTimeout(() => {
                            document.getElementById('paymentForm').submit();
                        }, 2000);
                    }, 1500);
                }
            }
            
            // Make payment functions available globally
            window.selectPaymentMethod = selectPaymentMethod;
            window.processPayment = processPayment;
            
            // Initialize particles on load
            window.addEventListener('load', createParticles);
        })();
    </script>
</body>
</html>