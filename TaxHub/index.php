<?php
session_start();

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaxHub - Modern Property Tax Portal</title>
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
            scroll-behavior: smooth;
        }

        /* Background shapes animation */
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

        /* Header styles */
        header {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 0 5%;
            overflow: hidden;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            z-index: 2;
        }

        .header-text {
            flex: 1;
            padding-right: 2rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .header-image {
            flex: 1;
            position: relative;
            animation: fadeInRight 0.8s ease-out;
        }

        .header-image img {
            width: 100%;
            max-width: 600px;
            height: auto;
            filter: drop-shadow(0 20px 30px rgba(0, 0, 0, 0.2));
            animation: float-image 6s ease-in-out infinite;
        }

        @keyframes float-image {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            background: linear-gradient(135deg, var(--primary) 0%, var(--purple) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .highlight {
            color: var(--accent);
            -webkit-text-fill-color: var(--accent);
        }

        p.subtitle {
            font-size: 1.3rem;
            margin-bottom: 2.5rem;
            line-height: 1.6;
            opacity: 0.9;
            max-width: 600px;
        }

        .button-container {
            display: flex;
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 1rem 2rem;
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
            border: none;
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
            color: var(--dark);
            border: 1px solid #e9ecef;
        }

        .btn-secondary:hover {
            background: #f8f9fa;
            border-color: #dee2e6;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .btn i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        /* Navigation */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 1.5rem 5%;
            z-index: 1000;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.8);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        nav.scrolled {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            padding: 1rem 5%;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary);
            display: flex;
            align-items: center;
        }

        .logo i {
            margin-right: 10px;
            font-size: 1.8rem;
            color: var(--accent);
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            color: var(--dark);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent);
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        /* Dashboard Buttons in Nav */
        .nav-buttons {
            display: flex;
            gap: 1rem;
            align-items: center;
            margin-left: 2rem;
        }

        .dashboard-btn {
            padding: 0.7rem 1.2rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .user-dash {
            background: linear-gradient(135deg, var(--success) 0%, var(--success-light) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
        }

        .admin-dash {
            background: linear-gradient(135deg, var(--warning) 0%, var(--warning-light) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(248, 150, 30, 0.3);
        }

        .nav-btn {
            padding: 0.7rem 1.5rem;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--purple) 100%);
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
            text-decoration: none;
        }

        .dashboard-btn:hover, .nav-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        /* Sections */
        section {
            padding: 6rem 5%;
            position: relative;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            position: relative;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }

        .section-title span {
            background: linear-gradient(135deg, var(--primary) 0%, var(--purple) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
            transform: scaleX(0.5);
            transform-origin: center;
        }

        /* Features section */
        .features-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            z-index: 1;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.1) 0%, rgba(114, 9, 183, 0.1) 100%);
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .feature-card:hover::before {
            opacity: 1;
        }

        /* Feature Cards - Unique Colors */
        .feature-card.tax-calculation {
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.1) 0%, rgba(114, 9, 183, 0.1) 100%);
            border: 1px solid rgba(67, 97, 238, 0.2);
        }
        .feature-card.tax-calculation .feature-icon {
            background: linear-gradient(135deg, var(--primary) 0%, var(--purple) 100%);
        }
        .feature-card.tax-calculation:hover {
            box-shadow: 0 20px 40px rgba(67, 97, 238, 0.2);
        }

        .feature-card.payments {
            background: linear-gradient(135deg, rgba(76, 201, 240, 0.1) 0%, rgba(128, 221, 246, 0.1) 100%);
            border: 1px solid rgba(76, 201, 240, 0.2);
        }
        .feature-card.payments .feature-icon {
            background: linear-gradient(135deg, var(--success) 0%, var(--success-light) 100%);
        }
        .feature-card.payments:hover {
            box-shadow: 0 20px 40px rgba(76, 201, 240, 0.2);
        }

        .feature-card.support {
            background: linear-gradient(135deg, rgba(247, 37, 133, 0.1) 0%, rgba(255, 112, 166, 0.1) 100%);
            border: 1px solid rgba(247, 37, 133, 0.2);
        }
        .feature-card.support .feature-icon {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
        }
        .feature-card.support:hover {
            box-shadow: 0 20px 40px rgba(247, 37, 133, 0.2);
        }

        .feature-card.information {
            background: linear-gradient(135deg, rgba(248, 150, 30, 0.1) 0%, rgba(255, 179, 71, 0.1) 100%);
            border: 1px solid rgba(248, 150, 30, 0.2);
        }
        .feature-card.information .feature-icon {
            background: linear-gradient(135deg, var(--warning) 0%, var(--warning-light) 100%);
        }
        .feature-card.information:hover {
            box-shadow: 0 20px 40px rgba(248, 150, 30, 0.2);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 2rem;
            color: white;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: rotate(15deg) scale(1.1);
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--dark);
        }

        .feature-card p {
            color: var(--gray);
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .feature-link {
            display: inline-flex;
            align-items: center;
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .feature-link i {
            margin-left: 8px;
            transition: transform 0.3s ease;
        }

        .feature-link:hover {
            color: var(--accent);
        }

        .feature-link:hover i {
            transform: translateX(5px);
        }

        /* About section */
        .about-container {
            display: flex;
            align-items: center;
            gap: 4rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .about-image {
            flex: 1;
            position: relative;
            animation: fadeInLeft 0.8s ease-out;
        }

        .about-image img {
            width: 100%;
            max-width: 500px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            animation: float-image 6s ease-in-out infinite;
        }

        .about-content {
            flex: 1;
            animation: fadeInRight 0.8s ease-out;
        }

        .about-content h2 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            line-height: 1.3;
        }

        .about-content p {
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 2rem;
            color: var(--gray);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .stat-box {
            text-align: center;
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .stat-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1rem;
            color: var(--gray);
        }

        /* Testimonials */
        .testimonials {
            background: linear-gradient(135deg, #f5f7fa 0%, #e6e9f2 100%);
        }

        .testimonial-container {
            display: flex;
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            overflow-x: auto;
            padding-bottom: 2rem;
            scroll-snap-type: x mandatory;
        }

        .testimonial-card {
            min-width: 350px;
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            scroll-snap-align: start;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .testimonial-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 6rem;
            color: rgba(67, 97, 238, 0.1);
            font-family: serif;
            line-height: 1;
        }

        .rating {
            color: var(--warning);
            margin-bottom: 1rem;
        }

        .rating i {
            margin-right: 3px;
        }

        .quote {
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 2rem;
            color: var(--dark);
            font-style: italic;
            position: relative;
        }

        .client {
            display: flex;
            align-items: center;
        }

        .client img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 1rem;
            border: 3px solid var(--primary-light);
        }

        .client-info h4 {
            font-size: 1.2rem;
            margin-bottom: 0.3rem;
            color: var(--dark);
        }

        .client-info p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        /* CTA section */
        .cta {
            background: linear-gradient(135deg, var(--primary) 0%, var(--purple) 100%);
            color: white;
            text-align: center;
            padding: 6rem 5%;
            position: relative;
            overflow: hidden;
        }

        .cta::before {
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

        .cta-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .cta h2 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            line-height: 1.3;
        }

        .cta p {
            font-size: 1.2rem;
            margin-bottom: 2.5rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        .cta-btn {
            background: white;
            color: var(--primary);
            padding: 1.2rem 2.5rem;
            font-size: 1.2rem;
            font-weight: 600;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }

        .cta-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        }

        .cta-btn::after {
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

        .cta-btn:hover::after {
            transform: translateX(100%);
        }

        /* Contact section */
        .contact-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .contact-info {
            display: grid;
            gap: 1.5rem;
        }

        .info-box {
            display: flex;
            align-items: flex-start;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .info-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .info-box i {
            font-size: 1.5rem;
            color: var(--primary);
            margin-right: 1rem;
            padding-top: 3px;
        }

        .info-content h4 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        .info-content p {
            color: var(--gray);
            line-height: 1.6;
        }

        .contact-form {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.2);
            outline: none;
            background-color: white;
        }

        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 5rem 5% 2rem;
        }

        .footer-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-col {
            margin-bottom: 2rem;
        }

        .footer-col h3 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
        }

        .footer-col h3::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 50%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .footer-col p {
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .social-links {
            display: flex;
            gap: 1rem;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col ul li {
            margin-bottom: 0.8rem;
        }

        .footer-col ul li a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .footer-col ul li a:hover {
            color: white;
            transform: translateX(5px);
        }

        .newsletter-form {
            display: flex;
            margin-top: 1.5rem;
        }

        .newsletter-form input {
            flex: 1;
            padding: 0.8rem 1rem;
            border: none;
            border-radius: 8px 0 0 8px;
            font-size: 1rem;
            outline: none;
        }

        .newsletter-form button {
            padding: 0 1.2rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 0 8px 8px 0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .newsletter-form button:hover {
            background: var(--primary-light);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 3rem;
            margin-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.9rem;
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

        /* Support Bubble */
        .support-bubble {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            box-shadow: 0 10px 25px rgba(247, 37, 133, 0.4);
            z-index: 999;
            cursor: pointer;
            transition: all 0.3s ease;
            animation: pulse 2s infinite;
        }

        .support-bubble:hover {
            transform: scale(1.1) translateY(-5px);
            box-shadow: 0 15px 35px rgba(247, 37, 133, 0.5);
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }

        /* Responsive styles */
        @media (max-width: 1200px) {
            .nav-links {
                gap: 1.5rem;
            }
            
            .nav-buttons {
                margin-left: 1rem;
            }
        }

        @media (max-width: 992px) {
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            .header-text {
                padding-right: 0;
                margin-bottom: 3rem;
            }
            
            .button-container {
                justify-content: center;
            }
            
            .about-container {
                flex-direction: column;
            }
            
            .about-image {
                order: -1;
                margin-bottom: 3rem;
            }
            
            .stats {
                grid-template-columns: repeat(1, 1fr);
            }
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2.5rem;
            }
            
            p.subtitle {
                font-size: 1.1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .nav-links {
                display: none;
            }
            
            .nav-buttons {
                display: none;
            }
            
            .hamburger {
                display: block;
            }
            
            .features-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            h1 {
                font-size: 2rem;
            }
            
            .btn {
                padding: 0.8rem 1.5rem;
                font-size: 1rem;
            }
            
            .button-container {
                flex-direction: column;
                gap: 1rem;
            }
            
            .feature-card {
                padding: 1.5rem;
            }
            
            .testimonial-card {
                min-width: 280px;
                padding: 1.5rem;
            }
        }

        /* Hamburger menu */
        .hamburger {
            display: none;
            cursor: pointer;
            width: 30px;
            height: 20px;
            position: relative;
            z-index: 1001;
        }

        .bar {
            width: 100%;
            height: 3px;
            background: var(--primary);
            border-radius: 3px;
            position: absolute;
            left: 0;
            transition: all 0.3s ease;
        }

        .bar:nth-child(1) {
            top: 0;
        }

        .bar:nth-child(2) {
            top: 50%;
            transform: translateY(-50%);
        }

        .bar:nth-child(3) {
            bottom: 0;
        }

        .hamburger.active .bar:nth-child(1) {
            top: 50%;
            transform: translateY(-50%) rotate(45deg);
        }

        .hamburger.active .bar:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active .bar:nth-child(3) {
            bottom: 50%;
            transform: translateY(50%) rotate(-45deg);
        }

        .mobile-menu {
            position: fixed;
            top: 0;
            right: -100%;
            width: 80%;
            max-width: 350px;
            height: 100vh;
            background: white;
            box-shadow: -5px 0 30px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            transition: all 0.3s ease;
            padding: 5rem 2rem;
            display: flex;
            flex-direction: column;
        }

        .mobile-menu.active {
            right: 0;
        }

        .mobile-menu a {
            padding: 1rem 0;
            color: var(--dark);
            text-decoration: none;
            font-weight: 500;
            border-bottom: 1px solid #eee;
            transition: all 0.3s ease;
        }

        .mobile-menu a:hover {
            color: var(--primary);
            padding-left: 10px;
        }

        .mobile-menu .nav-btn, 
        .mobile-menu .dashboard-btn {
            margin-top: 1rem;
            text-align: center;
            border-radius: 8px;
            padding: 0.8rem;
            justify-content: center;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .overlay.active {
            opacity: 1;
            visibility: visible;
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
    
    <!-- Navigation -->
    <nav id="navbar">
        <div class="nav-container">
            <div class="logo">
                <i class="fas fa-landmark"></i> TaxHub
            </div>
            <div class="nav-links">
                <a href="#home" class="nav-link">Home</a>
                <a href="#features" class="nav-link">Features</a>
                <a href="#about" class="nav-link">About</a>
                <a href="#testimonials" class="nav-link">Testimonials</a>
                <a href="#contact" class="nav-link">Contact</a>
                <a href="login.php" class="nav-btn">Login</a>
            </div>
            <div class="nav-buttons">
                <a href="user_login.php" class="dashboard-btn user-dash">
                    <i class="fas fa-user"></i> My Details
                </a>
                <a href="admin_login.php" class="dashboard-btn admin-dash">
                    <i class="fas fa-lock"></i> Admin
                </a>
            </div>
            <div class="hamburger">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </div>
        </div>
    </nav>
    
    <!-- Mobile Menu -->
    <div class="overlay"></div>
    <div class="mobile-menu">
        <a href="#home" class="nav-link">Home</a>
        <a href="#features" class="nav-link">Features</a>
        <a href="#about" class="nav-link">About</a>
        <a href="#testimonials" class="nav-link">Testimonials</a>
        <a href="#contact" class="nav-link">Contact</a>
        <a href="login.php" class="nav-btn">Login</a>
        <a href="user_login.php" class="dashboard-btn user-dash">
            <i class="fas fa-user"></i> My Details
        </a>
        <a href="admin_login.php" class="dashboard-btn admin-dash">
            <i class="fas fa-lock"></i> Admin
        </a>
    </div>
    
    <!-- Hero Section -->
    <header id="home">
        <div class="header-content">
            <div class="header-text">
                <h1>Modern Property Tax <span class="highlight">Management</span></h1>
                <p class="subtitle">Streamline your property tax payments with our intuitive platform. Save time, avoid penalties, and manage all your properties in one place.</p>
                <div class="button-container">
                    <button class="btn btn-primary" onclick="window.location.href='login.php'">
                        <i class="fas fa-rocket"></i> Get Started
                    </button>
                    <button class="btn btn-secondary">
                        <i class="fas fa-play-circle"></i> Watch Demo
                    </button>
                </div>
            </div>
            <div class="header-image">
                <img src="https://illustrations.popsy.co/amber/digital-nomad.svg" alt="Tax management illustration">
            </div>
        </div>
    </header>
    
    <!-- Features Section -->
    <section class="features" id="features">
        <h2 class="section-title">Our <span>Features</span></h2>
        <div class="features-container">
            <div class="feature-card tax-calculation" onclick="window.location.href='login.php'">
                <div class="feature-icon">
                    <i class="fas fa-calculator"></i>
                </div>
                <h3>Tax Calculation</h3>
                <p>Accurate and quick property tax calculations with real-time updates and detailed breakdowns.</p>
                <a href="#" class="feature-link">
                    Learn more <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="feature-card payments" onclick="window.location.href='login.php'">
                <div class="feature-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <h3>Online Payments</h3>
                <p>Secure and convenient online payment options with multiple methods and instant receipts.</p>
                <a href="#" class="feature-link">
                    Learn more <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="feature-card support" onclick="window.location.href='faq.php'">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>24/7 Support</h3>
                <p>Round-the-clock assistance from our expert team to resolve any tax-related queries instantly.</p>
                <a href="faq.php" class="feature-link">
                    Contact support <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="feature-card information" onclick="window.location.href='taxinfo.php'">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Tax Information</h3>
                <p>Detailed insights and reports about property tax and water tax regulations and news.</p>
                <a href="taxinfo.php" class="feature-link">
                    View details <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>
    
    <!-- About Section -->
    <section class="about" id="about">
        <div class="about-container">
            <div class="about-content">
                <h2 class="section-title">About <span>TaxHub</span></h2>
                <p>We are revolutionizing property tax management with our cutting-edge platform that combines advanced technology with user-friendly design. Our mission is to simplify the tax payment process for property owners across the country.</p>
                <p>With years of experience in the financial technology sector, our team has developed a solution that addresses all the pain points of traditional tax payment systems.</p>
                <div class="stats">
                    <div class="stat-box">
                        <div class="stat-number" data-count="10000">0</div>
                        <div class="stat-label">Happy Clients</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number" data-count="99">0</div>
                        <div class="stat-label">Success Rate</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number" data-count="24">0</div>
                        <div class="stat-label">Support Hours</div>
                    </div>
                </div>
            </div>
            <div class="about-image">
                <img src="https://illustrations.popsy.co/amber/designer.svg" alt="About TaxHub">
            </div>
        </div>
    </section>
    
    <!-- Testimonials Section -->
    <section class="testimonials" id="testimonials">
        <h2 class="section-title">Client <span>Testimonials</span></h2>
        <div class="testimonial-container">
            <div class="testimonial-card">
                <div class="rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="quote">"TaxHub has completely transformed how I manage my property taxes. What used to take hours now takes minutes, and I never miss a payment deadline anymore."</p>
                <div class="client">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="John D.">
                    <div class="client-info">
                        <h4>Rahul Sharma</h4>
                        <p>Property Investor</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </div>
                <p class="quote">"As a real estate agent managing multiple properties, TaxHub has been a game-changer. The analytics help me optimize tax payments for my clients."</p>
                <div class="client">
                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Sarah M.">
                    <div class="client-info">
                        <h4>Priya Patel</h4>
                        <p>Real Estate Agent</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="quote">"The customer support team at TaxHub is exceptional. They helped me resolve a complex tax issue within hours. Highly recommended!"</p>
                <div class="client">
                    <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Michael T.">
                    <div class="client-info">
                        <h4>Arjun Mehta</h4>
                        <p>Business Owner</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="cta">
        <div class="cta-content">
            <h2>Ready to Simplify Your Property Tax Management?</h2>
            <p>Join thousands of property owners who are saving time and money with TaxHub.</p>
            <button class="cta-btn" onclick="window.location.href='login.php'">Get Started Today</button>
        </div>
    </section>
    
    <!-- Contact Section -->
    <section class="contact" id="contact">
        <h2 class="section-title">Contact <span>Us</span></h2>
        <div class="contact-container">
            <div class="contact-info">
                <div class="info-box">
                    <i class="fas fa-envelope"></i>
                    <div class="info-content">
                        <h4>Email</h4>
                        <p>info@taxhub.com</p>
                    </div>
                </div>
                <div class="info-box">
                    <i class="fas fa-phone"></i>
                    <div class="info-content">
                        <h4>Phone</h4>
                        <p>+91 98765 43210</p>
                    </div>
                </div>
                <div class="info-box">
                    <i class="fas fa-map-marker-alt"></i>
                    <div class="info-content">
                        <h4>Address</h4>
                        <p>123 Tax Street, Financial District, Mumbai, India</p>
                    </div>
                </div>
            </div>
            <div class="contact-form">
                <form>
                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" placeholder="Enter your name">
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" placeholder="Enter your email">
                    </div>
                    <div class="form-group">
                        <label for="message">Your Message</label>
                        <textarea id="message" placeholder="How can we help you?"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-col">
                <h3>TaxHub</h3>
                <p>Simplifying property tax management for individuals and businesses across India.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#testimonials">Testimonials</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Services</h3>
                <ul>
                    <li><a href="login.php">Tax Calculation</a></li>
                    <li><a href="login.php">Online Payments</a></li>
                    <li><a href="taxinfo.php">Tax Information</a></li>
                    <li><a href="faq.php">Support</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Quick Access</h3>
                <ul>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="user_login.php">My Details</a></li>
                    <li><a href="admin_login.php">Admin Dashboard</a></li>
                    <li><a href="faq.php">FAQ</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 TaxHub. All Rights Reserved.</p>
        </div>
    </footer>
    
    <!-- 24/7 Support Bubble -->
    <div class="support-bubble" onclick="window.location.href='faq.php'">
        <i class="fas fa-headset"></i>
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
        
        // Animate stats counter
        function animateStats() {
            const statNumbers = document.querySelectorAll('.stat-number');
            const speed = 200; // Lower is faster
            
            statNumbers.forEach(statNumber => {
                const target = parseInt(statNumber.getAttribute('data-count'));
                const increment = target / speed;
                let current = 0;
                
                const timer = setInterval(() => {
                    current += increment;
                    statNumber.textContent = Math.floor(current);
                    
                    if (current >= target) {
                        statNumber.textContent = target;
                        clearInterval(timer);
                    }
                }, 1);
            });
        }
        
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Mobile menu toggle
        const hamburger = document.querySelector('.hamburger');
        const mobileMenu = document.querySelector('.mobile-menu');
        const overlay = document.querySelector('.overlay');
        
        hamburger.addEventListener('click', function() {
            this.classList.toggle('active');
            mobileMenu.classList.toggle('active');
            overlay.classList.toggle('active');
            document.body.classList.toggle('no-scroll');
        });
        
        overlay.addEventListener('click', function() {
            hamburger.classList.remove('active');
            mobileMenu.classList.remove('active');
            this.classList.remove('active');
            document.body.classList.remove('no-scroll');
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                    
                    // Close mobile menu if open
                    hamburger.classList.remove('active');
                    mobileMenu.classList.remove('active');
                    overlay.classList.remove('active');
                    document.body.classList.remove('no-scroll');
                }
            });
        });
        
        // Initialize animations when elements come into view
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                    
                    // Animate stats when about section is visible
                    if (entry.target.id === 'about') {
                        animateStats();
                    }
                }
            });
        }, {
            threshold: 0.1
        });
        
        document.querySelectorAll('.feature-card, .about-content, .testimonial-card, .contact-form').forEach(element => {
            observer.observe(element);
        });
        
        // Add support bubble animation
        const supportBubble = document.querySelector('.support-bubble');
        if (supportBubble) {
            supportBubble.addEventListener('mouseenter', function() {
                this.style.animation = 'none';
                setTimeout(() => {
                    this.style.animation = 'pulse 2s infinite';
                }, 10);
            });
        }
        
        // Initialize on load
        window.addEventListener('load', function() {
            createParticles();
            
            // Animate hero elements
            document.querySelector('.header-text').classList.add('animate__animated', 'animate__fadeInUp');
            document.querySelector('.header-image').classList.add('animate__animated', 'animate__fadeInRight');
        });
    </script>
</body>
</html>