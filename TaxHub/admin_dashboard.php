<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: index.php");
    exit();
}

require_once 'db_config.php';

// Handle actions
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    
    switch($action) {
        case 'delete':
            $type = $_GET['type'] ?? '';
            $id = (int)($_GET['id'] ?? 0);
            $return_page = $_GET['return_page'] ?? 'dashboard';
            
            $valid_types = ['user', 'property_tax', 'water_tax', 'faq'];
            if (in_array($type, $valid_types)) {
                $table_map = [
                    'user' => 'users',
                    'property_tax' => 'property_tax_receipts',
                    'water_tax' => 'water_tax_receipts',
                    'faq' => 'faqs'
                ];
                
                if (isset($table_map[$type]) && $id > 0) {
                    $table = $table_map[$type];
                    $stmt = $conn->prepare("DELETE FROM $table WHERE id = ?");
                    $stmt->bind_param("i", $id);
                    $stmt->execute();
                }
            }
            
            header("Location: admin_dashboard.php?page=$return_page");
            exit();
    }
}

// Handle FAQ answer submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_answer'])) {
    $faq_id = $_POST['faq_id'];
    $answer = $_POST['answer'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $stmt = $conn->prepare("UPDATE faqs SET answer = ?, is_active = ? WHERE id = ?");
    $stmt->bind_param("sii", $answer, $is_active, $faq_id);
    $stmt->execute();
    
    header("Location: admin_dashboard.php?page=faqs");
    exit();
}

// Determine active page
$active_page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Fetch data based on active page
switch($active_page) {
    case 'users':
        $users = $conn->query("SELECT * FROM users ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
        break;
    case 'property_tax':
        $property_taxes = $conn->query("SELECT * FROM property_tax_receipts ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
        break;
    case 'water_tax':
        $water_taxes = $conn->query("SELECT * FROM water_tax_receipts ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
        break;
    case 'faqs':
        $faqs = $conn->query("SELECT * FROM faqs ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
        break;
    default: // dashboard
        // Statistics
        $users_count = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
        $property_tax_count = $conn->query("SELECT COUNT(*) as count FROM property_tax_receipts")->fetch_assoc()['count'];
        $water_tax_count = $conn->query("SELECT COUNT(*) as count FROM water_tax_receipts")->fetch_assoc()['count'];
        $faqs_count = $conn->query("SELECT COUNT(*) as count FROM faqs")->fetch_assoc()['count'];

        // Recent data
        $recent_users = $conn->query("SELECT * FROM users ORDER BY id DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
        $recent_property_taxes = $conn->query("SELECT * FROM property_tax_receipts ORDER BY id DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
        $recent_water_taxes = $conn->query("SELECT * FROM water_tax_receipts ORDER BY id DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
        $recent_faqs = $conn->query("SELECT * FROM faqs ORDER BY id DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
        
        // Chart data
        $property_tax_data = $conn->query("
            SELECT DATE_FORMAT(date, '%Y-%m') as month, SUM(total_amount) as total 
            FROM property_tax_receipts 
            GROUP BY month 
            ORDER BY month DESC 
            LIMIT 12
        ")->fetch_all(MYSQLI_ASSOC);
        
        $water_tax_data = $conn->query("
            SELECT DATE_FORMAT(date, '%Y-%m') as month, SUM(total_water_tax) as total 
            FROM water_tax_receipts 
            GROUP BY month 
            ORDER BY month DESC 
            LIMIT 12
        ")->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaxHub Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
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
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: var(--dark);
            overflow-x: hidden;
        }

        /* Background shapes */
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

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(50px, 80px) rotate(5deg); }
            50% { transform: translate(30px, 50px) rotate(-5deg); }
            75% { transform: translate(-30px, -20px) rotate(3deg); }
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            height: 100vh;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(15px);
            box-shadow: 5px 0 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            z-index: 100;
            border-right: 1px solid rgba(255, 255, 255, 0.3);
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 25px 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .sidebar-header h3 {
            font-weight: 700;
            color: var(--primary);
            font-size: 1.5rem;
            white-space: nowrap;
        }

        .sidebar-header .toggle-btn {
            background: rgba(67, 97, 238, 0.1);
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 10px;
            color: var(--primary);
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-header .toggle-btn:hover {
            background: var(--primary);
            color: white;
            transform: rotate(180deg);
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .sidebar-menu li {
            list-style: none;
            margin-bottom: 5px;
            position: relative;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: var(--dark);
            text-decoration: none;
            transition: all 0.3s ease;
            white-space: nowrap;
            font-weight: 500;
            border-left: 3px solid transparent;
        }

        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            color: var(--primary);
            background: rgba(67, 97, 238, 0.05);
            border-left: 3px solid var(--primary);
        }

        .sidebar-menu li a i {
            margin-right: 15px;
            font-size: 1.1rem;
            min-width: 20px;
            color: var(--gray);
        }

        .sidebar-menu li a:hover i, .sidebar-menu li a.active i {
            color: var(--primary);
        }

        .sidebar.collapsed .sidebar-menu li a span {
            display: none;
        }

        .sidebar.collapsed .sidebar-menu li a i {
            margin-right: 0;
            font-size: 1.3rem;
        }

        .sidebar.collapsed .sidebar-header h3 {
            display: none;
        }

        /* Main content */
        .main-content {
            margin-left: 280px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        .main-content.expanded {
            margin-left: 80px;
        }

        /* Top navbar */
        .top-navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 30px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 99;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }

        .search-box {
            display: flex;
            align-items: center;
            background: rgba(245, 247, 251, 0.8);
            border-radius: 15px;
            padding: 12px 20px;
            width: 350px;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .search-box:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
        }

        .search-box input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            padding: 5px;
            font-size: 0.95rem;
        }

        .search-box i {
            color: var(--gray);
            margin-right: 10px;
            font-size: 1rem;
        }

        .user-profile {
            display: flex;
            align-items: center;
            padding: 8px 15px;
            border-radius: 15px;
            transition: all 0.3s ease;
            cursor: pointer;
            background: rgba(245, 247, 251, 0.8);
        }

        .user-profile:hover {
            background: rgba(67, 97, 238, 0.1);
            transform: translateY(-2px);
        }

        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 12px;
            object-fit: cover;
            border: 2px solid rgba(67, 97, 238, 0.2);
        }

        .user-profile .user-info h5 {
            font-size: 0.95rem;
            margin-bottom: 3px;
            color: var(--dark);
        }

        .user-profile .user-info p {
            font-size: 0.75rem;
            color: var(--gray);
            margin-bottom: 0;
        }

        /* Content wrapper */
        .content-wrapper {
            padding: 30px;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .page-header h2 {
            font-weight: 700;
            color: var(--dark);
            font-size: 1.8rem;
            position: relative;
            display: inline-block;
        }

        .page-header h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 50%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        /* Cards */
        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }

        .card.success::before {
            background: linear-gradient(90deg, var(--success), var(--success-light));
        }

        .card.danger::before {
            background: linear-gradient(90deg, var(--danger), var(--danger-light));
        }

        .card.warning::before {
            background: linear-gradient(90deg, var(--warning), var(--warning-light));
        }

        .card.purple::before {
            background: linear-gradient(90deg, var(--purple), var(--purple-light));
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .card-header h4 {
            font-weight: 600;
            color: var(--dark);
            font-size: 1.1rem;
        }

        .card-header i {
            font-size: 2rem;
            color: rgba(67, 97, 238, 0.2);
            transition: all 0.3s ease;
        }

        .card:hover .card-header i {
            transform: scale(1.2);
            color: var(--primary);
        }

        .card.success:hover .card-header i {
            color: var(--success);
        }

        .card.danger:hover .card-header i {
            color: var(--danger);
        }

        .card.warning:hover .card-header i {
            color: var(--warning);
        }

        .card.purple:hover .card-header i {
            color: var(--purple);
        }

        .card-body h3 {
            font-size: 2.2rem;
            margin-bottom: 10px;
            color: var(--dark);
            font-weight: 700;
        }

        .card-body p {
            color: var(--gray);
            font-size: 0.95rem;
        }

        /* Tables */
        .table-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            padding: 25px;
            margin-bottom: 40px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .table-container h3 {
            margin-bottom: 25px;
            font-weight: 600;
            color: var(--dark);
            font-size: 1.4rem;
            position: relative;
            padding-bottom: 10px;
        }

        .table-container h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--primary);
            border-radius: 3px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        table th {
            background: rgba(67, 97, 238, 0.05);
            color: var(--dark);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        table tr:hover td {
            background: rgba(67, 97, 238, 0.03);
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-success {
            background: rgba(76, 201, 240, 0.1);
            color: var(--success);
        }

        .badge-danger {
            background: rgba(247, 37, 133, 0.1);
            color: var(--danger);
        }

        .badge-warning {
            background: rgba(248, 150, 30, 0.1);
            color: var(--warning);
        }

        .badge-primary {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        .badge-purple {
            background: rgba(114, 9, 183, 0.1);
            color: var(--purple);
        }

        /* Action buttons */
        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border-radius: 10px;
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-right: 8px;
        }

        .action-btn:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        .action-btn.danger {
            background: rgba(247, 37, 133, 0.1);
            color: var(--danger);
        }

        .action-btn.danger:hover {
            background: var(--danger);
            color: white;
            box-shadow: 0 5px 15px rgba(247, 37, 133, 0.3);
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 12px 25px;
            border-radius: 12px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 0.95rem;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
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
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.3), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .btn:hover::after {
            transform: translateX(100%);
        }

        .btn:hover {
            background: var(--primary-light);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4);
        }

        .btn-danger {
            background: var(--danger);
            box-shadow: 0 5px 15px rgba(247, 37, 133, 0.3);
        }

        .btn-danger:hover {
            background: var(--danger-light);
            box-shadow: 0 8px 25px rgba(247, 37, 133, 0.4);
        }

        /* Charts */
        .chart-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .chart-container h3 {
            margin-bottom: 20px;
            font-weight: 600;
            color: var(--dark);
            font-size: 1.4rem;
            position: relative;
            padding-bottom: 10px;
        }

        .chart-container h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--primary);
            border-radius: 3px;
        }

        .chart-wrapper {
            position: relative;
            height: 300px;
            width: 100%;
        }

        .double-chart {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        /* Confirmation modal */
        .confirmation-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 20px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transform: translateY(20px);
            opacity: 0;
            animation: modalFadeIn 0.3s ease-out forwards;
        }

        @keyframes modalFadeIn {
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-content h3 {
            margin-bottom: 20px;
            color: var(--dark);
            font-size: 1.5rem;
        }

        .modal-content p {
            color: var(--gray);
            margin-bottom: 30px;
            font-size: 1.1rem;
        }

        .modal-actions {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        /* Responsive styles */
        @media (max-width: 1200px) {
            .sidebar {
                left: -280px;
            }
            .sidebar.collapsed {
                left: 0;
                width: 80px;
            }
            .main-content {
                margin-left: 0;
            }
            .main-content.expanded {
                margin-left: 80px;
            }
        }

        @media (max-width: 992px) {
            .card-container {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
            .search-box {
                width: 250px;
            }
            .double-chart {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .card-container {
                grid-template-columns: 1fr;
            }
            .search-box {
                width: 200px;
            }
            .content-wrapper {
                padding: 20px;
            }
            .top-navbar {
                padding: 15px 20px;
            }
        }

        @media (max-width: 576px) {
            .search-box {
                display: none;
            }
            .modal-actions {
                flex-direction: column;
            }
            .btn {
                width: 100%;
            }
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(67, 97, 238, 0.4); }
            70% { box-shadow: 0 0 0 15px rgba(67, 97, 238, 0); }
            100% { box-shadow: 0 0 0 0 rgba(67, 97, 238, 0); }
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
        .answer-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px);
        }
        
        .answer-modal-content {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 20px;
            max-width: 700px;
            width: 90%;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transform: translateY(20px);
            opacity: 0;
            animation: modalFadeIn 0.3s ease-out forwards;
        }
        
        .answer-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        
        .answer-modal-header h3 {
            color: var(--dark);
            font-size: 1.5rem;
            margin: 0;
        }
        
        .answer-modal-body {
            margin-bottom: 20px;
        }
        
        .answer-modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }
        
        .answer-form-group {
            margin-bottom: 20px;
        }
        
        .answer-form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }
        
        .answer-form-group textarea {
            width: 100%;
            padding: 15px;
            border-radius: 12px;
            border: 1px solid rgba(0,0,0,0.1);
            min-height: 150px;
            resize: vertical;
            font-family: 'Poppins', sans-serif;
        }
        
        .answer-form-group .checkbox-container {
            display: flex;
            align-items: center;
            margin-top: 15px;
        }
        
        .answer-form-group .checkbox-container input {
            margin-right: 10px;
        }
        
        .answer-form-group .checkbox-container label {
            margin-bottom: 0;
        }
        
        /* FAQ Status in Table */
        .faq-status {
            display: inline-flex;
            align-items: center;
        }
        
        .faq-status .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 6px;
        }
        
        .status-dot.active {
            background-color: var(--success);
        }
        
        .status-dot.inactive {
            background-color: var(--danger);
        }
        
        .status-dot.unanswered {
            background-color: var(--warning);
        }
        
        /* Full Question View */
        .full-question {
            font-weight: 500;
            margin-bottom: 15px;
            padding: 15px;
            background: rgba(245, 247, 251, 0.8);
            border-radius: 10px;
        }
        
        /* Answer Preview */
        .answer-preview {
            margin-top: 15px;
            padding: 15px;
            background: white;
            border-radius: 10px;
            border-left: 3px solid var(--primary);
        }
    </style>
</head>
<body>
    <!-- Background shapes -->
    <div class="background-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
    </div>
    
    <!-- Floating particles -->
    <div class="particles" id="particles"></div>
    
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-landmark" style="margin-right: 10px;"></i> TaxHub</h3>
            <button class="toggle-btn">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        <ul class="sidebar-menu">
            <li>
                <a href="admin_dashboard.php?page=dashboard" class="<?php echo $active_page == 'dashboard' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="admin_dashboard.php?page=users" class="<?php echo $active_page == 'users' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
            </li>
            <li>
                <a href="admin_dashboard.php?page=property_tax" class="<?php echo $active_page == 'property_tax' ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i>
                    <span>Property Tax</span>
                </a>
            </li>
            <li>
                <a href="admin_dashboard.php?page=water_tax" class="<?php echo $active_page == 'water_tax' ? 'active' : ''; ?>">
                    <i class="fas fa-tint"></i>
                    <span>Water Tax</span>
                </a>
            </li>
            <li>
                <a href="admin_dashboard.php?page=faqs" class="<?php echo $active_page == 'faqs' ? 'active' : ''; ?>">
                    <i class="fas fa-question-circle"></i>
                    <span>FAQs</span>
                </a>
            </li>
            <li>
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content <?php echo $active_page != 'dashboard' ? 'expanded' : ''; ?>">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search...">
            </div>
            <div class="user-profile">
                <img src="https://ui-avatars.com/api/?name=Admin&background=4361ee&color=fff" alt="Admin">
                <div class="user-info">
                    <h5>Admin</h5>
                    <p>Super Admin</p>
                </div>
            </div>
        </nav>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <?php if($active_page == 'dashboard'): ?>
                <!-- Dashboard Content -->
                <div class="page-header" data-aos="fade-right">
                    <h2>Dashboard Overview</h2>
                </div>

                <!-- Stats Cards -->
                <div class="card-container">
                    <div class="card animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="100">
                        <div class="card-header">
                            <h4>Total Users</h4>
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="card-body">
                            <h3><?php echo $users_count; ?></h3>
                            <p>Registered Users</p>
                        </div>
                    </div>

                    <div class="card success animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="200">
                        <div class="card-header">
                            <h4>Property Taxes</h4>
                            <i class="fas fa-home"></i>
                        </div>
                        <div class="card-body">
                            <h3><?php echo $property_tax_count; ?></h3>
                            <p>Total Payments</p>
                        </div>
                    </div>

                    <div class="card danger animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="300">
                        <div class="card-header">
                            <h4>Water Taxes</h4>
                            <i class="fas fa-tint"></i>
                        </div>
                        <div class="card-body">
                            <h3><?php echo $water_tax_count; ?></h3>
                            <p>Total Payments</p>
                        </div>
                    </div>

                    <div class="card purple animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="400">
                        <div class="card-header">
                            <h4>FAQs</h4>
                            <i class="fas fa-question-circle"></i>
                        </div>
                        <div class="card-body">
                            <h3><?php echo $faqs_count; ?></h3>
                            <p>Questions Answered</p>
                        </div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="double-chart">
                    <div class="chart-container animate__animated animate__fadeIn" data-aos="fade-up">
                        <h3>Property Tax Revenue</h3>
                        <div class="chart-wrapper">
                            <canvas id="propertyTaxChart"></canvas>
                        </div>
                    </div>
                    
                    <div class="chart-container animate__animated animate__fadeIn" data-aos="fade-up">
                        <h3>Water Tax Revenue</h3>
                        <div class="chart-wrapper">
                            <canvas id="waterTaxChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Recent Tables -->
                <div class="double-chart">
                    <div class="table-container animate__animated animate__fadeIn" data-aos="fade-up">
                        <h3>Recent Users</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo $user['full_name']; ?></td>
                                    <td><?php echo $user['email']; ?></td>
                                    <td><?php echo $user['phone_number']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="table-container animate__animated animate__fadeIn" data-aos="fade-up">
                        <h3>Recent FAQs</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Question</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_faqs as $faq): ?>
                                <tr>
                                    <td><?php echo $faq['id']; ?></td>
                                    <td><?php echo substr($faq['question'], 0, 20) . '...'; ?></td>
                                    <td><?php echo $faq['category']; ?></td>
                                    <td>
                                        <span class="badge <?php echo $faq['is_active'] ? 'badge-success' : 'badge-danger'; ?>">
                                            <?php echo $faq['is_active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php elseif($active_page == 'users'): ?>
                <!-- Users Management -->
                <div class="page-header" data-aos="fade-right">
                    <h2>User Management</h2>
                </div>

                <div class="table-container animate__animated animate__fadeIn" data-aos="fade-up">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo $user['full_name']; ?></td>
                                <td><?php echo $user['email']; ?></td>
                                <td><?php echo $user['phone_number']; ?></td>
                                <td><?php echo substr($user['address'], 0, 20) . '...'; ?></td>
                                <td>
                                    <button class="action-btn danger" onclick="confirmDelete('user', <?php echo $user['id']; ?>, '<?php echo addslashes($user['full_name']); ?>', 'users')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif($active_page == 'property_tax'): ?>
                <!-- Property Tax Management -->
                <div class="page-header" data-aos="fade-right">
                    <h2>Property Tax Records</h2>
                </div>

                <div class="table-container animate__animated animate__fadeIn" data-aos="fade-up">
                    <table>
                        <thead>
                            <tr>
                                <th>Receipt No.</th>
                                <th>Owner</th>
                                <th>Property Details</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($property_taxes as $tax): ?>
                            <tr>
                                <td><?php echo $tax['receipt_number']; ?></td>
                                <td><?php echo $tax['owner']; ?></td>
                                <td>
                                    <?php echo $tax['built_up_area']; ?> sqft, 
                                    <?php echo $tax['building_type']; ?>
                                </td>
                                <td>₹<?php echo number_format($tax['total_amount'], 2); ?></td>
                                <td><?php echo date('d M Y', strtotime($tax['date'])); ?></td>
                                <td>
                                    <button class="action-btn danger" onclick="confirmDelete('property_tax', <?php echo $tax['id']; ?>, 'Receipt <?php echo $tax['receipt_number']; ?>', 'property_tax')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif($active_page == 'water_tax'): ?>
                <!-- Water Tax Management -->
                <div class="page-header" data-aos="fade-right">
                    <h2>Water Tax Records</h2>
                </div>

                <div class="table-container animate__animated animate__fadeIn" data-aos="fade-up">
                    <table>
                        <thead>
                            <tr>
                                <th>Receipt No.</th>
                                <th>Owner</th>
                                <th>Consumption</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($water_taxes as $tax): ?>
                            <tr>
                                <td><?php echo $tax['receipt_number']; ?></td>
                                <td><?php echo $tax['owner']; ?></td>
                                <td><?php echo $tax['water_consumption']; ?> liters</td>
                                <td>₹<?php echo number_format($tax['total_water_tax'], 2); ?></td>
                                <td><?php echo date('d M Y', strtotime($tax['date'])); ?></td>
                                <td>
                                    <button class="action-btn danger" onclick="confirmDelete('water_tax', <?php echo $tax['id']; ?>, 'Receipt <?php echo $tax['receipt_number']; ?>', 'water_tax')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif($active_page == 'faqs'): ?>
                <!-- FAQ Management - Updated Section -->
                <div class="page-header" data-aos="fade-right">
                    <h2>FAQ Management</h2>
                </div>

                <div class="table-container animate__animated animate__fadeIn" data-aos="fade-up">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Question</th>
                                <th>Category</th>
                                <th>User</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($faqs as $faq): ?>
                            <tr>
                                <td><?php echo $faq['id']; ?></td>
                                <td><?php echo substr($faq['question'], 0, 30) . '...'; ?></td>
                                <td><span class="badge badge-purple"><?php echo $faq['category']; ?></span></td>
                                <td><?php echo $faq['user_name']; ?></td>
                                <td>
                                    <div class="faq-status">
                                        <?php if(!empty($faq['answer'])): ?>
                                            <span class="status-dot <?php echo $faq['is_active'] ? 'active' : 'inactive'; ?>"></span>
                                            <span><?php echo $faq['is_active'] ? 'Active' : 'Inactive'; ?></span>
                                        <?php else: ?>
                                            <span class="status-dot unanswered"></span>
                                            <span>Unanswered</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <button class="action-btn" onclick="openAnswerModal(<?php echo $faq['id']; ?>, '<?php echo addslashes($faq['question']); ?>', '<?php echo addslashes($faq['answer']); ?>', <?php echo $faq['is_active']; ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="action-btn danger" onclick="confirmDelete('faq', <?php echo $faq['id']; ?>, 'FAQ #<?php echo $faq['id']; ?>', 'faqs')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="confirmation-modal" id="confirmationModal">
        <div class="modal-content">
            <h3>Confirm Deletion</h3>
            <p>Are you sure you want to delete <span id="itemToDelete"></span>?</p>
            <div class="modal-actions">
                <button class="btn" id="cancelDelete">Cancel</button>
                <a href="#" class="btn btn-danger" id="confirmDeleteLink">Delete</a>
            </div>
        </div>
    </div>

    <!-- FAQ Answer Modal -->
    <div class="answer-modal" id="answerModal">
        <div class="answer-modal-content">
            <div class="answer-modal-header">
                <h3>FAQ Answer</h3>
                <button class="action-btn" onclick="closeAnswerModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="POST" id="answerForm">
                <input type="hidden" name="faq_id" id="faqId">
                
                <div class="answer-modal-body">
                    <div class="full-question" id="fullQuestion"></div>
                    
                    <div class="answer-form-group">
                        <label for="answerText">Answer</label>
                        <textarea id="answerText" name="answer" required placeholder="Enter your answer here..."></textarea>
                    </div>
                    
                    <div class="answer-form-group">
                        <div class="checkbox-container">
                            <input type="checkbox" id="isActive" name="is_active" value="1">
                            <label for="isActive">Make this FAQ active/visible to users</label>
                        </div>
                    </div>
                    
                    <div id="answerPreviewContainer" style="display: none;">
                        <h4>Answer Preview:</h4>
                        <div class="answer-preview" id="answerPreview"></div>
                    </div>
                </div>
                
                <div class="answer-modal-footer">
                    <button type="button" class="btn" onclick="closeAnswerModal()">Cancel</button>
                    <button type="submit" name="submit_answer" class="btn">Save Answer</button>
                </div>
            </form>
        </div>
    </div>

    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS animation
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Toggle sidebar
        document.querySelector('.toggle-btn').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('collapsed');
            document.querySelector('.main-content').classList.toggle('expanded');
        });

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

        // Delete confirmation modal functionality
        function confirmDelete(type, id, name, returnPage) {
            document.getElementById('itemToDelete').textContent = name;
            const deleteUrl = `admin_dashboard.php?action=delete&type=${type}&id=${id}&return_page=${returnPage}`;
            document.getElementById('confirmDeleteLink').href = deleteUrl;
            document.getElementById('confirmationModal').style.display = 'flex';
        }
        
        document.getElementById('cancelDelete').addEventListener('click', function() {
            document.getElementById('confirmationModal').style.display = 'none';
        });
        
        // Close modal when clicking outside
        document.getElementById('confirmationModal').addEventListener('click', function(e) {
            if (e.target === this) {
                this.style.display = 'none';
            }
        });

        // FAQ Answer Modal Functions
        function openAnswerModal(id, question, answer, isActive) {
            document.getElementById('faqId').value = id;
            document.getElementById('fullQuestion').textContent = question;
            document.getElementById('answerText').value = answer || '';
            document.getElementById('isActive').checked = isActive ? true : false;
            
            if (answer) {
                document.getElementById('answerPreview').textContent = answer;
                document.getElementById('answerPreviewContainer').style.display = 'block';
            } else {
                document.getElementById('answerPreviewContainer').style.display = 'none';
            }
            
            document.getElementById('answerModal').style.display = 'flex';
        }
        
        function closeAnswerModal() {
            document.getElementById('answerModal').style.display = 'none';
        }
        
        // Close answer modal when clicking outside
        document.getElementById('answerModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAnswerModal();
            }
        });
        
        // Update answer preview as admin types
        document.getElementById('answerText').addEventListener('input', function() {
            const answer = this.value;
            if (answer) {
                document.getElementById('answerPreview').textContent = answer;
                document.getElementById('answerPreviewContainer').style.display = 'block';
            } else {
                document.getElementById('answerPreviewContainer').style.display = 'none';
            }
        });

        <?php if($active_page == 'dashboard'): ?>
            // Property Tax Chart
            const propertyCtx = document.getElementById('propertyTaxChart').getContext('2d');
            const propertyTaxChart = new Chart(propertyCtx, {
                type: 'line',
                data: {
                    labels: [<?php echo implode(',', array_map(function($item) { return "'" . date('M Y', strtotime($item['month'] . '-01')) . "'"; }, array_reverse($property_tax_data))); ?>],
                    datasets: [{
                        label: 'Property Tax Revenue',
                        data: [<?php echo implode(',', array_map(function($item) { return $item['total']; }, array_reverse($property_tax_data))); ?>],
                        backgroundColor: 'rgba(67, 97, 238, 0.2)',
                        borderColor: 'rgba(67, 97, 238, 1)',
                        borderWidth: 3,
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: 'white',
                        pointBorderColor: 'rgba(67, 97, 238, 1)',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                callback: function(value) {
                                    return '₹' + value.toLocaleString();
                                }
                            }
                        },
                        x: {
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleFont: {
                                size: 14,
                                weight: 'bold'
                            },
                            bodyFont: {
                                size: 12
                            },
                            callbacks: {
                                label: function(context) {
                                    return '₹' + context.raw.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
            
            // Water Tax Chart
            const waterCtx = document.getElementById('waterTaxChart').getContext('2d');
            const waterTaxChart = new Chart(waterCtx, {
                type: 'bar',
                data: {
                    labels: [<?php echo implode(',', array_map(function($item) { return "'" . date('M Y', strtotime($item['month'] . '-01')) . "'"; }, array_reverse($water_tax_data))); ?>],
                    datasets: [{
                        label: 'Water Tax Revenue',
                        data: [<?php echo implode(',', array_map(function($item) { return $item['total']; }, array_reverse($water_tax_data))); ?>],
                        backgroundColor: 'rgba(247, 37, 133, 0.2)',
                        borderColor: 'rgba(247, 37, 133, 1)',
                        borderWidth: 2,
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                callback: function(value) {
                                    return '₹' + value.toLocaleString();
                                }
                            }
                        },
                        x: {
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleFont: {
                                size: 14,
                                weight: 'bold'
                            },
                            bodyFont: {
                                size: 12
                            },
                            callbacks: {
                                label: function(context) {
                                    return '₹' + context.raw.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        <?php endif; ?>

        // Initialize particles on load
        window.addEventListener('load', function() {
            createParticles();
            
            // Add hover animations to cards
            document.querySelectorAll('.card').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.classList.add('animate__animated', 'animate__pulse');
                });
                
                card.addEventListener('mouseleave', function() {
                    this.classList.remove('animate__animated', 'animate__pulse');
                });
            });
        });
    </script>
</body>
</html>