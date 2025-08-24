<?php
session_start();

// Prevent page caching
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

// Check for session timeout (30 minutes)
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 1800)) {
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=1");
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time(); // Update last activity time

require_once 'db_config.php';
$user_email = $_SESSION['user_email'];
$total_water_tax = 0;
$error_message = "";
$fine_message = "";
$fine_amount = 0;
$can_pay_water_tax = true;

// Set fixed and usage charges
$fixed_charge = 100;
$usage_charge = 5;

// Query to get the last receipt creation date from the new table
$last_receipt_date_query = "SELECT MAX(created_at) as last_receipt_date FROM water_tax_receipts WHERE email = ?";
$stmt = $conn->prepare($last_receipt_date_query);
if ($stmt === false) {
    die('Error preparing the statement: ' . htmlspecialchars($conn->error));
}
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
$last_receipt_date_row = $result->fetch_assoc();
$last_receipt_date = $last_receipt_date_row ? $last_receipt_date_row['last_receipt_date'] : null;
$stmt->close();

if ($last_receipt_date) {
    $last_receipt_datetime = new DateTime($last_receipt_date);
    $current_datetime = new DateTime();
    $interval = $last_receipt_datetime->diff($current_datetime);
    $months_since_last_payment = $interval->m + ($interval->y * 12);

    // Apply fine if payment is late (more than 1 month)
    if ($months_since_last_payment > 1) {
        $fine_amount = ($months_since_last_payment - 1) * 100;
        $fine_message = "You have a fine of ₹" . number_format($fine_amount, 2) . " due to late payment.";
    }

    // Prevent payment if already paid within the current month
    if ($interval->m < 1 && $interval->y == 0) {
        $can_pay_water_tax = false;
        $error_message = "You have already paid Water tax within the last month. Please wait until one month has passed since your last payment.";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['calculate']) && $can_pay_water_tax) {
    // Validate and sanitize inputs
    $received_from = filter_input(INPUT_POST, 'received_from', FILTER_SANITIZE_STRING);
    $owner = filter_input(INPUT_POST, 'owner', FILTER_SANITIZE_STRING);
    $guardian_name = filter_input(INPUT_POST, 'guardian_name', FILTER_SANITIZE_STRING);
    $mobile_number = filter_input(INPUT_POST, 'mobile_number', FILTER_SANITIZE_STRING);
    $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_STRING);
    $water_consumption = filter_input(INPUT_POST, 'water_consumption', FILTER_VALIDATE_INT);

    if ($water_consumption === false || $water_consumption <= 0) {
        $error_message = "Please enter a valid water consumption amount (must be a positive number).";
    } else {
        $total_water_tax = $fixed_charge + ($usage_charge * $water_consumption) + $fine_amount;
        $formatted_total_water_tax = number_format($total_water_tax, 2);

        // Store in session for payment processing
        $_SESSION['water_tax_details'] = [
            'received_from' => $received_from,
            'owner' => $owner,
            'guardian_name' => $guardian_name,
            'mobile_number' => $mobile_number,
            'address' => $address,
            'fixed_charge' => $fixed_charge,
            'usage_charge' => $usage_charge,
            'water_consumption' => $water_consumption,
            'total_water_tax' => $total_water_tax,
            'formatted_total_water_tax' => $formatted_total_water_tax,
            'fine_amount' => $fine_amount 
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Water Tax - TaxHub</title>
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
            --water-blue: #00b4d8;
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
            background: var(--water-blue);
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

        header {
            padding: 20px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(15px);
            position: relative;
            z-index: 100;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeInDown 0.8s ease-out;
        }

        .logo {
            display: flex;
            align-items: center;
            font-size: 2rem;
            font-weight: 800;
            color: var(--dark);
            text-decoration: none;
        }

        .logo i {
            margin-right: 15px;
            font-size: 2.2rem;
            color: var(--water-blue);
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-8px);
            }
        }

        .logout-btn {
            background: linear-gradient(135deg, var(--danger) 0%, var(--accent) 100%);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
            position: relative;
            overflow: hidden;
        }

        .logout-btn::after {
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

        .logout-btn:hover::after {
            transform: translateX(100%);
        }

        .logout-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(239, 35, 60, 0.4);
        }

        .main-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .tax-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeInUp 0.8s ease-out;
            position: relative;
            overflow: hidden;
        }

        .tax-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 30%, rgba(0, 180, 216, 0.05) 0%, transparent 20%),
                radial-gradient(circle at 80% 70%, rgba(67, 97, 238, 0.05) 0%, transparent 20%);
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

        .tax-container h2 {
            text-align: center;
            font-size: 2rem;
            margin-bottom: 30px;
            color: var(--water-blue);
            position: relative;
        }

        .tax-container h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--water-blue), var(--primary));
            border-radius: 2px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s;
            background-color: #f8f9fa;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            position: relative;
            z-index: 2;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--water-blue);
            box-shadow: 0 0 0 4px rgba(0, 180, 216, 0.2);
            outline: none;
            background-color: white;
        }

        .btn-calculate {
            grid-column: span 2;
            padding: 15px;
            background: linear-gradient(135deg, var(--water-blue) 0%, var(--primary) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(0, 180, 216, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-calculate::after {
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

        .btn-calculate:hover::after {
            transform: translateX(100%);
        }

        .btn-calculate:hover {
            background: linear-gradient(135deg, #00c8f0 0%, var(--primary-light) 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 180, 216, 0.4);
        }

        .error-message {
            color: var(--danger);
            background: rgba(239, 35, 60, 0.1);
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 4px solid var(--danger);
            animation: shakeX 0.5s;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .fine-message {
            color: var(--danger);
            background: rgba(239, 35, 60, 0.1);
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 4px solid var(--danger);
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .success-message {
            color: var(--success);
            background: rgba(76, 201, 240, 0.1);
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 4px solid var(--success);
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .result-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            padding: 30px;
            margin-top: 30px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeIn 0.8s ease-out;
            position: relative;
            overflow: hidden;
        }

        .result-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 30%, rgba(76, 201, 240, 0.05) 0%, transparent 20%),
                radial-gradient(circle at 80% 70%, rgba(0, 180, 216, 0.05) 0%, transparent 20%);
            opacity: 0.5;
        }

        .result-container h3 {
            font-size: 1.5rem;
            color: var(--water-blue);
            margin-bottom: 20px;
            text-align: center;
            position: relative;
        }

        .tax-amount {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark);
            text-align: center;
            margin: 20px 0;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .fine-amount {
            color: var(--danger);
            font-weight: 600;
            text-align: center;
            margin: 15px 0;
            font-size: 1.2rem;
            position: relative;
        }

        .btn-pay {
            display: block;
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--success) 0%, var(--success-light) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-pay::after {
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

        .btn-pay:hover::after {
            transform: translateX(100%);
        }

        .btn-pay:hover {
            background: linear-gradient(135deg, var(--success-light) 0%, #3aa8d8 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(76, 201, 240, 0.4);
        }

        /* Particles */
        .particles {
            position: fixed;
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
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .btn-calculate {
                grid-column: span 1;
            }
            
            header {
                padding: 15px 20px;
                flex-direction: column;
                gap: 15px;
            }
            
            .tax-container {
                padding: 25px;
            }
            
            .tax-container h2 {
                font-size: 1.8rem;
            }
            
            .tax-amount {
                font-size: 2rem;
            }
        }

        @media (max-width: 480px) {
            .tax-container {
                padding: 20px;
            }
            
            .result-container {
                padding: 20px;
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
    
    <header>
        <a href="dashboard.php" class="logo">
            <i class="fas fa-tint"></i> TaxHub
        </a>
        <form action="logout.php" method="post">
            <button type="submit" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </header>

    <div class="main-container">
        <div class="tax-container">
            <h2>Water Tax Calculation</h2>
            
            <?php if ($error_message): ?>
                <div class="error-message animate__animated animate__shakeX"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <?php if ($fine_message): ?>
                <div class="fine-message animate__animated animate__fadeIn"><?php echo $fine_message; ?></div>
            <?php endif; ?>
            
            <?php if ($fine_amount === 0 && $can_pay_water_tax): ?>
                <div class="success-message animate__animated animate__fadeIn">You are eligible to pay Water tax.</div>
            <?php endif; ?>
            
            <form method="post" action="">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="received-from">Received From</label>
                        <input type="text" id="received-from" name="received_from" required
                               value="<?php echo isset($_POST['received_from']) ? htmlspecialchars($_POST['received_from']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="owner">Owner</label>
                        <input type="text" id="owner" name="owner" required
                               value="<?php echo isset($_POST['owner']) ? htmlspecialchars($_POST['owner']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="guardian-name">Guardian Name</label>
                        <input type="text" id="guardian-name" name="guardian_name" required
                               value="<?php echo isset($_POST['guardian_name']) ? htmlspecialchars($_POST['guardian_name']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="mobile-number">Mobile Number</label>
                        <input type="text" id="mobile-number" name="mobile_number" required
                               value="<?php echo isset($_POST['mobile_number']) ? htmlspecialchars($_POST['mobile_number']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" id="address" name="address" required
                               value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="fixed_charge">Fixed Charge</label>
                        <input type="text" id="fixed_charge" name="fixed_charge" value="₹<?php echo $fixed_charge; ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="usage_charge">Usage Charge Per Litre</label>
                        <input type="text" id="usage_charge" name="usage_charge" value="₹<?php echo $usage_charge; ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="water_consumption">Water Consumption (in litres)</label>
                        <input type="number" id="water_consumption" name="water_consumption" required
                               value="<?php echo isset($_POST['water_consumption']) ? htmlspecialchars($_POST['water_consumption']) : ''; ?>">
                    </div>
                    
                    <button type="submit" name="calculate" class="btn-calculate" <?php echo $can_pay_water_tax ? '' : 'disabled'; ?>>
                        <i class="fas fa-calculator"></i> Calculate Tax
                    </button>
                </div>
            </form>
        </div>

        <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['calculate']) && $can_pay_water_tax && empty($error_message)): ?>
            <div class="result-container animate__animated animate__fadeInUp">
                <h3>Calculated Water Tax</h3>
                <div class="tax-amount">₹<?php echo $formatted_total_water_tax; ?></div>
                
                <?php if ($fine_amount > 0): ?>
                    <div class="fine-amount">
                        <i class="fas fa-exclamation-circle"></i> Fine: ₹<?php echo number_format($fine_amount, 2); ?>
                    </div>
                <?php endif; ?>

                <form action="payment1.php" method="post">
                    <button type="submit" class="btn-pay">
                        <i class="fas fa-credit-card"></i> Proceed to Payment
                    </button>
                </form>
            </div>
        <?php endif; ?>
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
                const colors = ['#4361ee', '#00b4d8', '#4cc9f0', '#7209b7', '#f8961e'];
                particle.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                
                particlesContainer.appendChild(particle);
            }
        }
        
        // Add ripple effect to buttons
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('click', function(e) {
                if (this.disabled) return;
                
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const ripple = document.createElement('span');
                ripple.style.position = 'absolute';
                ripple.style.borderRadius = '50%';
                ripple.style.backgroundColor = 'rgba(255,255,255,0.4)';
                ripple.style.transform = 'scale(0)';
                ripple.style.animation = 'ripple 0.6s linear';
                ripple.style.pointerEvents = 'none';
                ripple.style.left = `${x}px`;
                ripple.style.top = `${y}px`;
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Add CSS for ripple animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
        
        // Initialize particles on load
        window.addEventListener('load', createParticles);
    </script>
</body>
</html>