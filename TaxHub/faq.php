<?php
// Database Configuration and Functions
require_once 'db_config.php';
// Set default timezone
date_default_timezone_set('UTC');

// Handle API requests
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['get_faqs'])) {
    header('Content-Type: application/json');
    
    $category = isset($_GET['category']) ? $_GET['category'] : 'all';
    $sql = "SELECT * FROM faqs WHERE is_active = TRUE";
    if ($category !== 'all') {
        $category = $conn->real_escape_string($category);
        $sql .= " AND category = '$category'";
    }
    $sql .= " ORDER BY created_at DESC";
    
    $result = $conn->query($sql);
    $faqs = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Sanitize output
            $row['question'] = htmlspecialchars($row['question'], ENT_QUOTES, 'UTF-8');
            $row['answer'] = htmlspecialchars($row['answer'], ENT_QUOTES, 'UTF-8');
            $row['user_name'] = htmlspecialchars($row['user_name'], ENT_QUOTES, 'UTF-8');
            $faqs[] = $row;
        }
    }
    echo json_encode($faqs);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if it's an AJAX request
    if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $required = ['question', 'category', 'user_name', 'user_email'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                echo json_encode(['success' => false, 'message' => "$field is required"]);
                exit;
            }
        }
        
        // Validate email
        if (!filter_var($data['user_email'], FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email format']);
            exit;
        }
        
        // Escape all inputs
        $question = $conn->real_escape_string($data['question']);
        $answer = isset($data['answer']) ? $conn->real_escape_string($data['answer']) : '';
        $category = $conn->real_escape_string($data['category']);
        $user_name = $conn->real_escape_string($data['user_name']);
        $user_email = $conn->real_escape_string($data['user_email']);
        
        $sql = "INSERT INTO faqs (question, answer, category, user_name, user_email, created_at) 
                VALUES ('$question', '$answer', '$category', '$user_name', '$user_email', NOW())";
        
        if ($conn->query($sql)) {
            echo json_encode(['success' => true, 'message' => 'Question submitted successfully! We will review it and respond via email.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        }
        exit;
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaxHub - Property Tax FAQs</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3f37c9;
            --accent: #f72585; /* Pink color */
            --accent-light: #ff70a6;
            --dark: #1a1a2e;
            --light: #f8f9fa;
            --success: #4cc9f0;
            --warning: #f8961e;
            --danger: #ef233c;
            --gray: #6c757d;
            --purple: #7209b7;
            --pink: #f72585; /* Added for consistency */
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: var(--dark);
            overflow-x: hidden;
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
            background: var(--pink);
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
            flex-direction: column;
            padding: 2rem;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }
        
        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 3rem;
            padding: 1rem 0;
            position: relative;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            gap: 1rem;
            position: relative;
        }

        .logo {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--primary);
            display: flex;
            align-items: center;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
            position: relative;
            z-index: 1;
        }

        /* Pink landmark icon */
        .logo i.fa-landmark {
            color: var(--pink) !important;
            margin-right: 15px;
            font-size: 2.2rem;
            text-shadow: 0 2px 8px rgba(247, 37, 133, 0.3);
            transition: all 0.3s ease;
        }
        
        .logo:hover i.fa-landmark {
            transform: scale(1.1) rotate(-5deg);
            text-shadow: 0 4px 12px rgba(247, 37, 133, 0.4);
        }
        
        /* Floating tax elements around logo */
        .logo-decoration {
            position: absolute;
            font-size: 1rem;
            color: var(--pink);
            opacity: 0.8;
            animation: float 8s infinite ease-in-out;
            z-index: 0;
        }
        
        .logo-decoration:nth-child(1) {
            top: -15px;
            left: -10px;
            animation-delay: 0s;
        }
        
        .logo-decoration:nth-child(2) {
            top: -20px;
            right: -15px;
            animation-delay: 1s;
        }
        
        .logo-decoration:nth-child(3) {
            bottom: -15px;
            left: 0;
            animation-delay: 2s;
        }
        
        h1 {
            font-size: 2.8rem;
            margin-bottom: 1.5rem;
            text-align: center;
            background: linear-gradient(to right, var(--primary), var(--purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            position: relative;
            padding-bottom: 1rem;
            animation: fadeInDown 0.8s ease-out;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        h1::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 5px;
            background: linear-gradient(to right, var(--primary), var(--pink));
            border-radius: 3px;
            box-shadow: 0 2px 8px rgba(67, 97, 238, 0.2);
        }
        
        .intro-text {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 3rem;
            color: var(--gray);
            font-size: 1.2rem;
            animation: fadeIn 0.8s ease-out 0.2s;
            animation-fill-mode: both;
            line-height: 1.6;
            position: relative;
        }
        
        .intro-text::before, .intro-text::after {
            content: '"';
            font-size: 3rem;
            color: var(--pink);
            opacity: 0.3;
            position: absolute;
        }
        
        .intro-text::before {
            top: -20px;
            left: -30px;
        }
        
        .intro-text::after {
            bottom: -40px;
            right: -30px;
        }
        
        .faq-container {
            background: rgba(255, 255, 255, 0.97);
            border-radius: 25px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeInUp 0.8s ease-out, glow 8s infinite alternate;
            padding: 2rem;
            margin-bottom: 2rem;
            position: relative;
            transition: all 0.3s ease;
        }
        
        .faq-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
        }
        
        @keyframes glow {
            0% {
                box-shadow: 0 0 25px rgba(67, 97, 238, 0.3);
            }
            33% {
                box-shadow: 0 0 35px rgba(247, 37, 133, 0.3);
            }
            66% {
                box-shadow: 0 0 30px rgba(76, 201, 240, 0.3);
            }
            100% {
                box-shadow: 0 0 40px rgba(114, 9, 183, 0.3);
            }
        }
        
        .faq-tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .faq-tab {
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            background: white;
            border: 2px solid var(--primary);
            color: var(--primary);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .faq-tab::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.4), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }
        
        .faq-tab:hover::after {
            transform: translateX(100%);
        }
        
        .faq-tab i {
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .faq-tab:hover {
            background: var(--primary-light);
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(67, 97, 238, 0.4);
        }
        
        .faq-tab:hover i {
            transform: scale(1.2);
        }
        
        .faq-tab.active {
            background: linear-gradient(135deg, var(--primary) 0%, var(--pink) 100%);
            color: white;
            border-color: transparent;
            box-shadow: 0 10px 30px rgba(67, 97, 238, 0.4);
        }
        
        .faq-item {
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            transition: all 0.3s ease;
            margin-bottom: 1rem;
            border-left: 5px solid var(--primary);
            position: relative;
        }
        
        .faq-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.05) 0%, rgba(247, 37, 133, 0.05) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .faq-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .faq-item:hover::before {
            opacity: 1;
        }
        
        .faq-question {
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            font-weight: 600;
            font-size: 1.1rem;
            position: relative;
            z-index: 1;
            transition: all 0.3s ease;
        }
        
        .faq-question:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }
        
        .faq-category {
            display: inline-block;
            background: linear-gradient(to right, var(--primary), var(--pink));
            color: white;
            padding: 0.3rem 0.9rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-left: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 0 1.5rem;
            border-top: 1px solid transparent;
            position: relative;
            z-index: 1;
        }
        
        .faq-item.active .faq-answer {
            max-height: 500px;
            padding: 0 1.5rem 1.5rem;
            border-top: 1px solid rgba(0,0,0,0.05);
        }
        
        .faq-toggle {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--pink) 100%);
            border-radius: 50%;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .faq-item.active .faq-toggle {
            transform: rotate(180deg);
            background: linear-gradient(135deg, var(--pink) 0%, var(--primary) 100%);
        }
        
        .new-faq-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--purple) 100%);
            padding: 3rem;
            border-radius: 25px;
            margin-top: 2rem;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeInUp 0.8s ease-out 0.2s, glow 8s infinite alternate;
            animation-fill-mode: both;
            transition: all 0.3s ease;
        }
        
        .new-faq-section:hover {
            transform: translateY(-5px);
            box-shadow: 0 40px 70px rgba(0, 0, 0, 0.25);
        }
        
        .new-faq-section::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 250px;
            height: 250px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            animation: pulse 8s infinite alternate;
        }
        
        .new-faq-section::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            animation: pulse 12s infinite alternate-reverse;
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
                opacity: 0.1;
            }
            50% {
                transform: scale(1.2);
                opacity: 0.2;
            }
            100% {
                transform: scale(1);
                opacity: 0.1;
            }
        }
        
        .form-title {
            font-size: 2rem;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        
        .form-subtitle {
            margin-bottom: 2rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
            font-size: 1.1rem;
        }
        
        .new-faq-form {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2.5rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
            transition: all 0.3s ease;
        }
        
        .new-faq-form:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--dark);
        }
        
        .required::after {
            content: '*';
            color: var(--pink);
            margin-left: 4px;
        }
        
        input, textarea, select {
            width: 100%;
            padding: 0.85rem 1.2rem;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-family: inherit;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
        }
        
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: var(--pink);
            box-shadow: 0 0 0 4px rgba(247, 37, 133, 0.2);
            background-color: white;
            transform: translateY(-3px);
        }
        
        textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        .form-row {
            display: flex;
            gap: 1.5rem;
        }
        
        .form-row .form-group {
            flex: 1;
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
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            position: relative;
            overflow: hidden;
        }
        
        .btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.4), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }
        
        .btn:hover::after {
            transform: translateX(100%);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--pink) 0%, var(--purple) 100%);
            color: white;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--accent-light) 0%, var(--purple) 100%);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(247, 37, 133, 0.4);
        }
        
        .btn i {
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        
        .btn:hover i {
            transform: scale(1.2);
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
        }
        
        .empty-state::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.05) 0%, rgba(247, 37, 133, 0.05) 100%);
        }
        
        .empty-state i {
            font-size: 3.5rem;
            color: var(--pink);
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
        }
        
        .empty-state h3 {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
            color: var(--dark);
            position: relative;
            z-index: 1;
        }
        
        .empty-state p {
            color: var(--gray);
            max-width: 500px;
            margin: 0 auto 1.5rem;
            position: relative;
            z-index: 1;
            font-size: 1.1rem;
        }
        
        footer {
            text-align: center;
            margin-top: 4rem;
            padding: 2rem 0;
            color: var(--gray);
            font-size: 0.9rem;
            position: relative;
        }
        
        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 200px;
            height: 2px;
            background: linear-gradient(to right, var(--primary), var(--pink));
            opacity: 0.3;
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
        }
        
        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.8);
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
        
        /* Alert styles */
        .alert {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1.2rem 1.8rem;
            border-radius: 15px;
            color: white;
            z-index: 1000;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 1rem;
            animation: fadeIn 0.3s ease-in-out;
            max-width: 400px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.3);
            transform: translateY(-30px);
            opacity: 0;
            animation: slideDown 0.5s ease-out forwards;
        }
        
        @keyframes slideDown {
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .alert-success {
            background: rgba(76, 201, 240, 0.95);
        }
        
        .alert-error {
            background: rgba(239, 35, 60, 0.95);
        }
        
        .alert i {
            font-size: 1.5rem;
        }
        
        @keyframes fadeOut {
            to { 
                transform: translateY(-30px);
                opacity: 0;
            }
        }
        
        /* Floating tax elements */
        .tax-element {
            position: absolute;
            font-size: 1.2rem;
            color: var(--pink);
            opacity: 0.7;
            animation: float 10s infinite ease-in-out;
            z-index: -1;
        }
        
        /* Responsive styles */
        @media (max-width: 992px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .new-faq-section {
                padding: 2rem;
            }
            
            h1 {
                font-size: 2.2rem;
            }
            
            .faq-container {
                padding: 1.5rem;
            }
        }
        
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 1.5rem;
                align-items: center;
                text-align: center;
            }
            
            .logo {
                font-size: 2.2rem;
            }
            
            .logo i {
                font-size: 2.4rem;
            }
            
            .faq-tabs {
                flex-direction: column;
                align-items: center;
            }
            
            .faq-tab {
                width: 100%;
                justify-content: center;
            }
            
            .new-faq-section {
                padding: 1.5rem;
            }
            
            .new-faq-form {
                padding: 1.5rem;
            }
            
            .intro-text::before, .intro-text::after {
                display: none;
            }
        }
        
        /* New floating elements */
        .floating-tax-icon {
            position: fixed;
            font-size: 2rem;
            color: var(--pink);
            opacity: 0.2;
            z-index: -1;
            animation: float 15s infinite ease-in-out;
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
    
    <!-- Floating tax icons -->
    <i class="fas fa-file-invoice-dollar floating-tax-icon" style="top: 10%; left: 5%; animation-delay: 0s;"></i>
    <i class="fas fa-money-bill-wave floating-tax-icon" style="top: 30%; right: 8%; animation-delay: 2s;"></i>
    <i class="fas fa-calculator floating-tax-icon" style="bottom: 20%; left: 7%; animation-delay: 4s;"></i>
    <i class="fas fa-percentage floating-tax-icon" style="bottom: 40%; right: 10%; animation-delay: 6s;"></i>
    
    <div class="content">
        <div class="container">
            <header>
                <div class="logo-container">
                    <h1 class="logo">
                        <i class="fas fa-landmark"></i> TaxHub
                    </h1>
                    <!-- Decorative elements around logo -->
                    <i class="fas fa-coins logo-decoration"></i>
                    <i class="fas fa-receipt logo-decoration"></i>
                    <i class="fas fa-chart-pie logo-decoration"></i>
                </div>
                <button class="btn btn-primary" onclick="scrollToForm()">
                    <i class="fas fa-question-circle"></i> Ask a Question
                </button>
            </header>
            
            <h1 class="animate__animated animate__fadeInDown">Frequently Asked Questions</h1>
            <p class="intro-text">Find answers to common questions about property taxes, water bills, assessments, and payments. Can't find what you're looking for? Submit your own question below and our experts will help you out.</p>
            
            <div class="faq-tabs animate__animated animate__fadeIn">
                <div class="faq-tab active" data-category="all">
                    <i class="fas fa-star"></i> All Questions
                </div>
                <div class="faq-tab" data-category="property">
                    <i class="fas fa-home"></i> Property Tax
                </div>
                <div class="faq-tab" data-category="water">
                    <i class="fas fa-tint"></i> Water Bill
                </div>
                <div class="faq-tab" data-category="assessment">
                    <i class="fas fa-chart-line"></i> Assessment
                </div>
                <div class="faq-tab" data-category="payment">
                    <i class="fas fa-credit-card"></i> Payments
                </div>
            </div>
            
            <div class="faq-container animate__animated animate__fadeIn" id="faqContainer">
                <div class="empty-state">
                    <i class="fas fa-spinner fa-spin"></i>
                    <h3>Loading FAQs...</h3>
                    <p>Please wait while we load the frequently asked questions.</p>
                </div>
            </div>
            
            <section class="new-faq-section animate__animated animate__fadeIn" id="faqFormSection">
                <h2 class="form-title">Have a Question?</h2>
                <p class="form-subtitle">Can't find what you're looking for? Submit your question and our team will get back to you with a personalized answer.</p>
                
                <form class="new-faq-form" id="faqForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="user_name" class="required">Your Name</label>
                            <input type="text" id="user_name" name="user_name" required placeholder="John Doe">
                        </div>
                        <div class="form-group">
                            <label for="user_email" class="required">Email Address</label>
                            <input type="email" id="user_email" name="user_email" required placeholder="john@example.com">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="category" class="required">Question Category</label>
                        <select id="category" name="category" required>
                            <option value="">Select a category</option>
                            <option value="property">Property Tax</option>
                            <option value="water">Water Bill</option>
                            <option value="assessment">Assessment</option>
                            <option value="payment">Payments</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="question" class="required">Your Question</label>
                        <textarea id="question" name="question" required placeholder="Type your question here..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="answer">Additional Details (Optional)</label>
                        <textarea id="answer" name="answer" placeholder="Add any additional information that might help us answer your question..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Submit Question
                    </button>
                </form>
            </section>
            
            <footer>
                <p>&copy; <?php echo date('Y'); ?> TaxHub - Property Tax Portal. All rights reserved.</p>
            </footer>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Create floating particles
            createParticles();
            
            // Create floating tax elements
            createFloatingTaxElements();
            
            // Load FAQs on page load
            loadFAQs('all');
            
            // Tab switching
            const tabs = document.querySelectorAll('.faq-tab');
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    const category = this.dataset.category;
                    loadFAQs(category);
                    
                    // Add animation to clicked tab
                    this.classList.add('animate__animated', 'animate__pulse');
                    setTimeout(() => {
                        this.classList.remove('animate__animated', 'animate__pulse');
                    }, 1000);
                });
            });
            
            // FAQ accordion functionality
            document.addEventListener('click', function(e) {
                if (e.target.closest('.faq-question')) {
                    const faqItem = e.target.closest('.faq-item');
                    faqItem.classList.toggle('active');
                    
                    // Add animation
                    faqItem.classList.add('animate__animated', 'animate__flipInX');
                    setTimeout(() => {
                        faqItem.classList.remove('animate__animated', 'animate__flipInX');
                    }, 1000);
                    
                    // Close other open FAQs
                    document.querySelectorAll('.faq-item').forEach(item => {
                        if (item !== faqItem && item.classList.contains('active')) {
                            item.classList.remove('active');
                        }
                    });
                }
            });
            
            // Form submission
            const faqForm = document.getElementById('faqForm');
            faqForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = {
                    user_name: document.getElementById('user_name').value.trim(),
                    user_email: document.getElementById('user_email').value.trim(),
                    category: document.getElementById('category').value,
                    question: document.getElementById('question').value.trim(),
                    answer: document.getElementById('answer').value.trim()
                };
                
                // Client-side validation
                if (!formData.user_name || !formData.user_email || !formData.category || !formData.question) {
                    showAlert('error', 'Please fill in all required fields');
                    return;
                }
                
                if (!validateEmail(formData.user_email)) {
                    showAlert('error', 'Please enter a valid email address');
                    return;
                }
                
                // Show loading state
                const submitBtn = faqForm.querySelector('button[type="submit"]');
                const originalBtnText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
                submitBtn.disabled = true;
                
                // Add animation to form
                faqForm.classList.add('animate__animated', 'animate__pulse');
                
                fetch(window.location.href, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(formData)
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showAlert('success', data.message);
                        faqForm.reset();
                        // Create confetti effect
                        createConfetti();
                        // Reload FAQs for the current category
                        const activeTab = document.querySelector('.faq-tab.active');
                        if (activeTab) {
                            loadFAQs(activeTab.dataset.category);
                        }
                    } else {
                        showAlert('error', data.message || 'Something went wrong. Please try again.');
                    }
                })
                .catch(error => {
                    showAlert('error', 'There was a problem submitting your question. Please try again.');
                    console.error('Error:', error);
                })
                .finally(() => {
                    submitBtn.innerHTML = originalBtnText;
                    submitBtn.disabled = false;
                    faqForm.classList.remove('animate__animated', 'animate__pulse');
                });
            });
            
            // Add hover effect to buttons and tabs
            document.querySelectorAll('.btn, .faq-tab').forEach(element => {
                element.addEventListener('mouseenter', function() {
                    this.classList.add('animate__animated', 'animate__pulse');
                });
                
                element.addEventListener('mouseleave', function() {
                    this.classList.remove('animate__animated', 'animate__pulse');
                });
            });
            
            // Add focus effects to form inputs
            document.querySelectorAll('input, textarea, select').forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('animate__animated', 'animate__pulse');
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('animate__animated', 'animate__pulse');
                });
            });
        });
        
        // Create floating particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 50;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                // Random size between 2px and 8px
                const size = Math.random() * 6 + 2;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                
                // Random position
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.bottom = `-${size}px`;
                
                // Random animation duration between 10s and 25s
                const duration = Math.random() * 15 + 10;
                particle.style.animationDuration = `${duration}s`;
                
                // Random delay
                particle.style.animationDelay = `${Math.random() * 15}s`;
                
                // Random color
                const colors = ['#4361ee', '#f72585', '#4cc9f0', '#7209b7', '#f8961e'];
                particle.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                
                // Random opacity
                particle.style.opacity = Math.random() * 0.6 + 0.2;
                
                particlesContainer.appendChild(particle);
            }
        }
        
        // Create floating tax elements
        function createFloatingTaxElements() {
            const elements = [
                'fa-file-invoice-dollar', 'fa-money-bill-wave', 'fa-calculator', 
                'fa-percentage', 'fa-coins', 'fa-receipt', 'fa-chart-pie'
            ];
            
            for (let i = 0; i < 10; i++) {
                const element = document.createElement('i');
                element.className = `fas ${elements[Math.floor(Math.random() * elements.length)]} tax-element`;
                
                // Random position
                element.style.left = `${Math.random() * 100}%`;
                element.style.top = `${Math.random() * 100}%`;
                
                // Random size
                const size = Math.random() * 1.5 + 0.5;
                element.style.fontSize = `${size}rem`;
                
                // Random animation duration and delay
                const duration = Math.random() * 20 + 10;
                element.style.animationDuration = `${duration}s`;
                element.style.animationDelay = `${Math.random() * 10}s`;
                
                // Random color (mostly pink with some variation)
                const colors = ['#f72585', '#ff70a6', '#ff9ebb', '#f72585', '#ff70a6'];
                element.style.color = colors[Math.floor(Math.random() * colors.length)];
                
                // Random opacity
                element.style.opacity = Math.random() * 0.4 + 0.1;
                
                document.body.appendChild(element);
            }
        }
        
        // Email validation function
        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
        
        // Alert function
        function showAlert(type, message) {
            // Remove any existing alerts first
            const existingAlert = document.querySelector('.alert');
            if (existingAlert) {
                existingAlert.style.animation = 'fadeOut 0.5s ease-in-out forwards';
                setTimeout(() => {
                    existingAlert.remove();
                }, 500);
            }
            
            const alertBox = document.createElement('div');
            alertBox.className = `alert alert-${type}`;
            
            const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            alertBox.innerHTML = `
                <i class="fas ${icon}"></i>
                <span>${message}</span>
            `;
            
            document.body.appendChild(alertBox);
            
            setTimeout(() => {
                alertBox.style.animation = 'fadeOut 0.5s ease-in-out forwards';
                setTimeout(() => {
                    alertBox.remove();
                }, 500);
            }, 5000);
        }
        
        // Add smooth scrolling to form
        window.scrollToForm = function() {
            const formSection = document.getElementById('faqFormSection');
            formSection.scrollIntoView({ behavior: 'smooth' });
            
            // Add animation to form section
            formSection.classList.add('animate__animated', 'animate__pulse');
            setTimeout(() => {
                formSection.classList.remove('animate__animated', 'animate__pulse');
            }, 1000);
            
            document.getElementById('user_name').focus();
        };
        
        function loadFAQs(category) {
            const faqContainer = document.getElementById('faqContainer');
            faqContainer.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-spinner fa-spin"></i>
                    <h3>Loading FAQs...</h3>
                    <p>Please wait while we load the frequently asked questions.</p>
                </div>
            `;
            
            fetch(`?get_faqs=1&category=${category}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    faqContainer.innerHTML = '';
                    
                    if (data.length === 0) {
                        faqContainer.innerHTML = `
                            <div class="empty-state animate__animated animate__fadeIn">
                                <i class="fas fa-question-circle"></i>
                                <h3>No FAQs Found</h3>
                                <p>There are no frequently asked questions in this category yet. Be the first to ask a question!</p>
                                <button class="btn btn-primary" onclick="scrollToForm()" style="margin-top: 1.5rem;">
                                    <i class="fas fa-question-circle"></i> Ask a Question
                                </button>
                            </div>
                        `;
                        return;
                    }
                    
                    data.forEach((faq, index) => {
                        const faqItem = document.createElement('div');
                        faqItem.className = `faq-item animate__animated animate__fadeIn`;
                        faqItem.style.animationDelay = `${index * 0.1}s`;
                        
                        // Get category display name
                        let categoryDisplay = '';
                        switch(faq.category) {
                            case 'property': categoryDisplay = 'Property Tax'; break;
                            case 'water': categoryDisplay = 'Water Bill'; break;
                            case 'assessment': categoryDisplay = 'Assessment'; break;
                            case 'payment': categoryDisplay = 'Payments'; break;
                            default: categoryDisplay = 'General';
                        }
                        
                        faqItem.innerHTML = `
                            <div class="faq-question">
                                <span>
                                    ${faq.question}
                                    <span class="faq-category">${categoryDisplay}</span>
                                </span>
                                <div class="faq-toggle"><i class="fas fa-chevron-down"></i></div>
                            </div>
                            <div class="faq-answer">
                                <p>${faq.answer || 'Our team is reviewing this question and will provide an answer soon.'}</p>
                                ${faq.user_name ? `
                                <div style="margin-top: 1rem; font-size: 0.9rem; color: var(--gray);">
                                    <i class="fas fa-user" style="color: var(--pink);"></i>
                                    <span>Submitted by ${faq.user_name} on ${new Date(faq.created_at).toLocaleDateString()}</span>
                                </div>
                                ` : ''}
                            </div>
                        `;
                        
                        faqContainer.appendChild(faqItem);
                        
                        // Animate each FAQ item as it's added
                        setTimeout(() => {
                            faqItem.classList.add('animate__fadeInUp');
                        }, index * 100);
                    });
                })
                .catch(error => {
                    console.error('Error loading FAQs:', error);
                    faqContainer.innerHTML = `
                        <div class="empty-state animate__animated animate__fadeIn">
                            <i class="fas fa-exclamation-triangle"></i>
                            <h3>Error Loading FAQs</h3>
                            <p>We couldn't load the frequently asked questions. Please try again later.</p>
                            <button class="btn btn-primary" onclick="loadFAQs('all')" style="margin-top: 1.5rem;">
                                <i class="fas fa-sync-alt"></i> Try Again
                            </button>
                        </div>
                    `;
                });
        }
        
        // Confetti effect
        function createConfetti() {
            const colors = ['#f72585', '#4361ee', '#4cc9f0', '#7209b7', '#f8961e'];
            const container = document.createElement('div');
            container.style.position = 'fixed';
            container.style.top = '0';
            container.style.left = '0';
            container.style.width = '100%';
            container.style.height = '100%';
            container.style.pointerEvents = 'none';
            container.style.zIndex = '1000';
            document.body.appendChild(container);
            
            for (let i = 0; i < 150; i++) {
                const confetti = document.createElement('div');
                confetti.style.position = 'absolute';
                confetti.style.width = `${Math.random() * 10 + 5}px`;
                confetti.style.height = `${Math.random() * 10 + 5}px`;
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                
                // Random shape
                if (Math.random() > 0.5) {
                    confetti.style.borderRadius = '50%';
                } else {
                    confetti.style.borderRadius = '0';
                }
                
                // Random position at top
                confetti.style.left = `${Math.random() * 100}%`;
                confetti.style.top = `-10px`;
                
                // Random rotation
                confetti.style.transform = `rotate(${Math.random() * 360}deg)`;
                
                // Animation
                const animationDuration = Math.random() * 3 + 2;
                confetti.style.animation = `confetti-fall ${animationDuration}s linear forwards`;
                
                // Random delay
                confetti.style.animationDelay = `${Math.random() * 0.5}s`;
                
                container.appendChild(confetti);
                
                // Remove after animation
                setTimeout(() => {
                    confetti.remove();
                }, animationDuration * 1000);
            }
            
            // Remove container after all confetti is gone
            setTimeout(() => {
                container.remove();
            }, 3000);
        }
        
        // Add keyframes for confetti
        const style = document.createElement('style');
        style.innerHTML = `
            @keyframes confetti-fall {
                0% {
                    transform: translateY(0) rotate(0deg) translateX(0);
                    opacity: 1;
                }
                100% {
                    transform: translateY(100vh) rotate(360deg) translateX(${Math.random() > 0.5 ? '' : '-'}${Math.random() * 200}px);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
<?php
// Close database connection
$conn->close();
?>