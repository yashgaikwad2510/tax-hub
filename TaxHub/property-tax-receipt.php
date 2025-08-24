<?php
// Set session timeout to 5 minutes
ini_set('session.gc_maxlifetime', 300);
session_set_cookie_params(300);

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include the database configuration file
require_once 'db_config.php';

// Ensure the tax details and user email are available in session
if (!isset($_SESSION['tax_details']) || !isset($_SESSION['user_email'])) {
    header("Location: property-tax.php");
    exit();
}

// Check if this is a reload attempt
if (isset($_SESSION['receipt_page_loaded'])) {
    header("Location: logout.php");
    exit();
}

// Mark that the receipt page has been loaded
$_SESSION['receipt_page_loaded'] = true;

$user_email = $_SESSION['user_email'];

// Retrieve stored tax details
$tax_details = $_SESSION['tax_details'];

// Prepare receipt variables
$receipt_number = "PTX" . date('Ymd') . rand(1000, 9999);
$date = date('Y-m-d'); // For database storage
$display_date = date('F j, Y'); // For display

// Calculate total amount including fine
$base_tax_amount = (float)str_replace(',', '', $tax_details['total_property_tax']);
$fine_amount = isset($tax_details['fine_amount']) ? (float)$tax_details['fine_amount'] : 0;
$total_amount = $base_tax_amount + $fine_amount;

// Prepare the statement
$stmt = $conn->prepare("INSERT INTO property_tax_receipts 
    (receipt_number, date, received_from, owner, guardian_name, mobile_number, 
     address, peth_name, built_up_area, age_of_property, building_type, 
     category_of_use, floor_level, base_tax_amount, fine_amount, total_amount, email) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

// Bind parameters directly (not by reference)
$stmt->bind_param(
    "ssssssssdssssddds",
    $receipt_number,
    $date,
    $tax_details['received_from'],
    $tax_details['owner'],
    $tax_details['guardian_name'],
    $tax_details['mobile_number'],
    $tax_details['address'],
    $tax_details['peth_name'],
    $tax_details['built_up_area'],
    $tax_details['age_of_property'],
    $tax_details['building_type'],
    $tax_details['category_of_use'],
    $tax_details['floor_level'],
    $base_tax_amount,
    $fine_amount,
    $total_amount,
    $user_email
);

// Set database connection to UTF-8
$conn->set_charset("utf8mb4");

if ($stmt->execute()) {
    $success_message = '<div class="success-message animate__animated animate__fadeIn">
        <i class="fas fa-check-circle"></i>
        <p>Receipt data has been stored successfully!</p>
    </div>';
} else {
    $error_message = '<div class="error-message animate__animated animate__fadeIn">
        <i class="fas fa-exclamation-circle"></i>
        <p>Error storing receipt data: ' . $stmt->error . '</p>
    </div>';
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Tax Receipt - TaxHub</title>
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

        .centered-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .message-container {
            width: 100%;
            max-width: 900px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: center;
        }

        .receipt-container {
            max-width: 900px;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeInUp 0.8s ease-out, glow 8s infinite alternate;
            transform-style: preserve-3d;
            perspective: 1000px;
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

        .receipt-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--purple) 100%);
            color: white;
            padding: 3rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: all 0.5s ease;
        }

        .receipt-header:hover {
            transform: translateY(-5px);
        }

        .receipt-header::before {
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

        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .logo-text {
            font-size: 2.8rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .logo-text i {
            margin-right: 15px;
            font-size: 3rem;
            color: var(--accent-light);
            filter: drop-shadow(0 2px 5px rgba(0, 0, 0, 0.2));
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .receipt-title {
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            line-height: 1.3;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .receipt-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .receipt-body {
            padding: 3rem;
        }

        .receipt-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px dashed rgba(0,0,0,0.1);
        }

        .meta-item {
            flex: 1;
            padding: 0 1rem;
        }

        .meta-label {
            font-size: 0.9rem;
            color: var(--gray);
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .meta-value {
            font-size: 1.1rem;
            font-weight: 500;
        }

        .section-title {
            font-size: 1.5rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--primary-light);
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 3px;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-radius: 12px;
            overflow: hidden;
        }

        .detail-table th {
            background-color: var(--primary);
            color: white;
            padding: 1rem;
            text-align: left;
            font-weight: 500;
        }

        .detail-table td {
            padding: 1rem;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .detail-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .detail-table tr:last-child td {
            border-bottom: none;
        }

        .amount-section {
            background-color: #f8f9fa;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.05);
        }

        .amount-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding: 0.5rem 0;
            border-bottom: 1px dashed rgba(0,0,0,0.1);
        }

        .amount-label {
            font-weight: 500;
        }

        .amount-value {
            font-weight: 600;
            color: var(--primary);
        }

        .total-amount {
            font-size: 1.5rem;
            color: var(--secondary);
            border-top: 2px solid var(--primary-light);
            padding-top: 1rem;
            margin-top: 1rem;
            font-weight: 700;
        }

        .amount-words {
            font-style: italic;
            color: var(--gray);
            margin-top: 1rem;
            padding: 1rem;
            background: rgba(255,255,255,0.7);
            border-radius: 8px;
            border-left: 4px solid var(--primary);
        }

        .receipt-footer {
            text-align: center;
            padding: 2rem 0 0;
            border-top: 2px dashed rgba(0,0,0,0.1);
            margin-top: 2rem;
        }

        .footer-text {
            color: var(--gray);
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }

        .button-group {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            min-width: 200px;
        }

        .btn::after {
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

        .btn:hover::after {
            transform: translateX(100%);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--purple) 100%);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--purple-light) 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4);
        }

        .btn-secondary {
            background: white;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-secondary:hover {
            background: #f0f4ff;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .btn i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .success-message, .error-message {
            width: 100%;
            max-width: 900px;
            padding: 1.5rem;
            border-radius: 15px;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            animation: fadeInDown 0.5s ease-out;
        }

        .success-message {
            background-color: rgba(76, 201, 240, 0.1);
            border-left: 5px solid var(--success);
            color: var(--success);
        }

        .error-message {
            background-color: rgba(239, 35, 60, 0.1);
            border-left: 5px solid var(--danger);
            color: var(--danger);
        }

        .success-message i, .error-message i {
            font-size: 2rem;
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
            backdrop-filter: blur(5px);
        }
        
        .navigation-blocker-content {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            color: var(--dark);
            max-width: 80%;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            animation: pulse 2s infinite;
        }
        
        .navigation-blocker-btn {
            margin-top: 2rem;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--purple) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }
        
        .navigation-blocker-btn:hover {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--purple-light) 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4);
        }

        .navigation-blocker i {
            font-size: 3rem;
            color: var(--danger);
            margin-bottom: 1.5rem;
            animation: bounce 2s infinite;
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

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Floating particles */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
            pointer-events: none;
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

        /* Watermark */
        .watermark {
            position: fixed;
            bottom: 20px;
            right: 20px;
            opacity: 0.05;
            font-size: 15rem;
            font-weight: bold;
            color: var(--primary);
            z-index: -1;
            pointer-events: none;
            font-family: "Poppins", sans-serif;
        }

        /* Print styles */
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .background-shapes, .button-group, .success-message, .error-message, .navigation-blocker, .watermark {
                display: none;
            }
            
            .receipt-container {
                box-shadow: none;
                border-radius: 0;
                margin: 0;
                max-width: 100%;
                animation: none;
                border: none;
                backdrop-filter: none;
            }
            
            .receipt-header {
                background: linear-gradient(135deg, var(--primary) 0%, var(--purple) 100%) !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .detail-table th {
                background-color: var(--primary) !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            @page {
                size: auto;
                margin: 10mm;
            }
        }

        /* Responsive styles */
        @media (max-width: 768px) {
            .receipt-meta {
                flex-direction: column;
                gap: 1.5rem;
            }
            
            .meta-item {
                padding: 0;
            }
            
            .button-group {
                flex-direction: column;
                gap: 1rem;
            }
            
            .btn {
                width: 100%;
            }
            
            .receipt-body {
                padding: 2rem 1.5rem;
            }
            
            .navigation-blocker-content {
                max-width: 90%;
                padding: 2rem;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 1rem;
            }
            
            .receipt-header {
                padding: 2rem 1.5rem;
            }
            
            .logo-text {
                font-size: 2rem;
            }
            
            .logo-text i {
                font-size: 2.2rem;
            }
            
            .receipt-title {
                font-size: 1.8rem;
            }
            
            .section-title {
                font-size: 1.3rem;
            }
            
            .amount-section {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div id="navigationBlocker" class="navigation-blocker">
        <div class="navigation-blocker-content">
            <i class="fas fa-exclamation-triangle"></i>
            <h3>Receipt Viewing In Progress</h3>
            <p>Please complete viewing your receipt on this page.</p>
            <p>Navigating away will log you out for security reasons.</p>
            <button onclick="hideBlocker()" class="navigation-blocker-btn">
                Continue Viewing Receipt
            </button>
        </div>
    </div>

    <div class="background-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
        <div class="shape shape-5"></div>
    </div>

    <div class="particles" id="particles"></div>

    <div class="content">
        <div class="centered-container">
            <?php if (isset($success_message)): ?>
                <div class="message-container">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($error_message)): ?>
                <div class="message-container">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <div class="receipt-container animate__animated animate__fadeIn">
                <div class="receipt-header">
                    <div class="logo-container">
                        <div class="logo-text">
                            <i class="fas fa-landmark"></i> TaxHub
                        </div>
                    </div>
                    <h1 class="receipt-title">Property Tax Receipt</h1>
                    <p class="receipt-subtitle">Official Payment Confirmation</p>
                </div>

                <div class="receipt-body">
                    <div class="receipt-meta">
                        <div class="meta-item">
                            <div class="meta-label">Receipt Number</div>
                            <div class="meta-value"><?php echo $receipt_number; ?></div>
                        </div>
                        <div class="meta-item">
                            <div class="meta-label">Date of Payment</div>
                            <div class="meta-value"><?php echo $display_date; ?></div>
                        </div>
                        <div class="meta-item">
                            <div class="meta-label">Payment Method</div>
                            <div class="meta-value">Online Payment</div>
                        </div>
                    </div>

                    <h2 class="section-title animate__animated animate__fadeIn">Taxpayer Information</h2>
                    <table class="detail-table animate__animated animate__fadeIn">
                        <tr>
                            <td width="30%">Received From</td>
                            <td><?php echo htmlspecialchars($tax_details['received_from']); ?></td>
                        </tr>
                        <tr>
                            <td>Owner</td>
                            <td><?php echo htmlspecialchars($tax_details['owner']); ?></td>
                        </tr>
                        <tr>
                            <td>Guardian Name</td>
                            <td><?php echo htmlspecialchars($tax_details['guardian_name']); ?></td>
                        </tr>
                        <tr>
                            <td>Mobile Number</td>
                            <td><?php echo htmlspecialchars($tax_details['mobile_number']); ?></td>
                        </tr>
                        <tr>
                            <td>Address</td>
                            <td><?php echo htmlspecialchars($tax_details['address']); ?></td>
                        </tr>
                    </table>

                    <h2 class="section-title animate__animated animate__fadeIn">Property Details</h2>
                    <table class="detail-table animate__animated animate__fadeIn">
                        <tr>
                            <td width="30%">Peth Name</td>
                            <td><?php echo htmlspecialchars($tax_details['peth_name']); ?></td>
                        </tr>
                        <tr>
                            <td>Built-up Area</td>
                            <td><?php echo htmlspecialchars($tax_details['built_up_area']); ?> sq. ft.</td>
                        </tr>
                        <tr>
                            <td>Age of Property</td>
                            <td><?php echo htmlspecialchars($tax_details['age_of_property']); ?> years</td>
                        </tr>
                        <tr>
                            <td>Building Type</td>
                            <td><?php echo htmlspecialchars($tax_details['building_type']); ?></td>
                        </tr>
                        <tr>
                            <td>Category of Use</td>
                            <td><?php echo htmlspecialchars($tax_details['category_of_use']); ?></td>
                        </tr>
                        <tr>
                            <td>Floor Level</td>
                            <td><?php echo htmlspecialchars($tax_details['floor_level']); ?></td>
                        </tr>
                    </table>

                    <div class="amount-section animate__animated animate__fadeIn">
                        <h2 class="section-title">Payment Summary</h2>
                        <div class="amount-row">
                            <span class="amount-label">Base Tax Amount</span>
                            <span class="amount-value">₹<?php echo number_format($tax_details['total_property_tax'], 2); ?></span>
                        </div>
                        <?php if (isset($tax_details['fine_amount']) && $tax_details['fine_amount'] > 0): ?>
                        <div class="amount-row">
                            <span class="amount-label">Late Payment Fine</span>
                            <span class="amount-value" style="color: var(--danger);">+ ₹<?php echo number_format($tax_details['fine_amount'], 2); ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="amount-row total-amount">
                            <span>Total Amount Paid</span>
                            <span>₹<?php echo number_format($total_amount, 2); ?></span>
                        </div>
                        <p class="amount-words">Amount in words: <?php echo ucfirst(convert_number_to_words($total_amount)); ?> Rupees Only</p>
                    </div>

                    <h2 class="section-title animate__animated animate__fadeIn">Transaction Details</h2>
                    <table class="detail-table animate__animated animate__fadeIn">
                        <thead>
                            <tr>
                                <th>Bill No.</th>
                                <th>Bill Date</th>
                                <th>Description</th>
                                <th>Amount (₹)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><?php echo $receipt_number; ?></td>
                                <td><?php echo $display_date; ?></td>
                                <td>Property Tax Payment</td>
                                <td><?php echo number_format($total_amount, 2); ?></td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="receipt-footer">
                        <p class="footer-text">This is an electronically generated receipt. No signature required.</p>
                        <p class="footer-text">Thank you for using TaxHub services.</p>
                        <div class="button-group">
                            <button class="btn btn-primary" id="printButton">
                                <i class="fas fa-print"></i> Print Receipt
                            </button>
                            <a href="index.php" class="btn btn-secondary" id="homeButton">
                                <i class="fas fa-home"></i> Return Home
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="watermark">TAXHUB</div>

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
        let isViewingComplete = false;
        
        // Store the original page title
        const originalTitle = document.title;
        
        // Show blocker when attempting to navigate away
        function showBlocker() {
            if (!isViewingComplete) {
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
            if (!isViewingComplete) {
                e.preventDefault();
                e.returnValue = '';
                const confirmationMessage = 'Your receipt viewing is in progress. Are you sure you want to leave?';
                (e || window.event).returnValue = confirmationMessage;
                showBlocker();
                return confirmationMessage;
            }
        });
        
        // Block back button using History API
        history.pushState(null, null, document.URL);
        window.addEventListener('popstate', function() {
            if (!isViewingComplete) {
                history.pushState(null, null, document.URL);
                showBlocker();
            }
        });
        
        // Block all refresh methods
        document.addEventListener('keydown', function(e) {
            if (!isViewingComplete && (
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
            if (!isViewingComplete) {
                e.preventDefault();
                window.location.href = 'logout.php';
            }
        });
        
        // Change title when user tries to leave
        window.addEventListener('blur', function() {
            if (!isViewingComplete) {
                document.title = "⚠️ Receipt Viewing - Come Back!";
            }
        });
        
        window.addEventListener('focus', function() {
            if (!isViewingComplete) {
                document.title = originalTitle;
            }
        });
        
        // Disable developer tools
        document.addEventListener('keydown', function(e) {
            if (!isViewingComplete && (
                (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'i')) ||
                e.key === 'F12'
            )) {
                e.preventDefault();
                window.location.href = 'logout.php';
            }
        });
        
        // Allow safe navigation after print or home button click
        document.getElementById('printButton').addEventListener('click', function() {
            isViewingComplete = true;
            window.print();
        });
        
        document.getElementById('homeButton').addEventListener('click', function(e) {
            isViewingComplete = true;
            // Let the default link behavior proceed
        });
    })();
    
    // Initialize particles on load
    window.addEventListener('load', createParticles);
    </script>
</body>
</html>

<?php
function convert_number_to_words($number) {
    $hyphen = '-';
    $conjunction = ' and ';
    $separator = ', ';
    $negative = 'negative ';
    $decimal = ' point ';
    $dictionary = array(
        0 => 'zero',
        1 => 'one',
        2 => 'two',
        3 => 'three',
        4 => 'four',
        5 => 'five',
        6 => 'six',
        7 => 'seven',
        8 => 'eight',
        9 => 'nine',
        10 => 'ten',
        11 => 'eleven',
        12 => 'twelve',
        13 => 'thirteen',
        14 => 'fourteen',
        15 => 'fifteen',
        16 => 'sixteen',
        17 => 'seventeen',
        18 => 'eighteen',
        19 => 'nineteen',
        20 => 'twenty',
        30 => 'thirty',
        40 => 'forty',
        50 => 'fifty',
        60 => 'sixty',
        70 => 'seventy',
        80 => 'eighty',
        90 => 'ninety',
        100 => 'hundred',
        1000 => 'thousand',
        1000000 => 'million',
    );

    if (!is_numeric($number)) {
        return false;
    }

    if ($number < 0) {
        return $negative . convert_number_to_words(abs($number));
    }

    $string = '';

    if ($number >= 1000000) {
        $string .= convert_number_to_words(floor($number / 1000000)) . ' ' . $dictionary[1000000];
        $number %= 1000000;
    }

    if ($number >= 1000) {
        $string .= convert_number_to_words(floor($number / 1000)) . ' ' . $dictionary[1000];
        $number %= 1000;
    }

    if ($number >= 100) {
        $string .= convert_number_to_words(floor($number / 100)) . ' ' . $dictionary[100];
        $number %= 100;
    }

    if ($number > 0) {
        if ($string) {
            $string .= $conjunction;
        }

        if ($number < 21) {
            $string .= $dictionary[$number];
        } else {
            $tens = ((int) ($number / 10)) * 10;
            $units = $number % 10;
            $string .= $dictionary[$tens];
            if ($units) {
                $string .= $hyphen . $dictionary[$units];
            }
        }
    }

    return $string;
}
?>