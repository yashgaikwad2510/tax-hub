<?php
session_start();

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration - TaxHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            max-width: 1200px;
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

        .hero-section {
            flex: 1;
            padding: 4rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--purple) 100%);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
            transition: all 0.5s ease;
        }

        .hero-section:hover {
            transform: translateY(-5px);
        }

        .hero-section::before {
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
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            animation: fadeInDown 0.8s ease-out;
        }

        .logo i {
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

        .hero-section h2 {
            font-size: 2.2rem;
            margin-bottom: 1.5rem;
            line-height: 1.3;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            animation: fadeInRight 0.8s ease-out;
        }

        .hero-section p {
            font-size: 1.2rem;
            margin-bottom: 2.5rem;
            line-height: 1.6;
            opacity: 0.9;
            animation: fadeInRight 0.8s ease-out 0.2s;
            animation-fill-mode: both;
        }

        .features {
            margin-top: 2.5rem;
        }

        .feature {
            display: flex;
            align-items: center;
            margin-bottom: 1.8rem;
            animation: fadeInRight 0.8s ease-out;
            animation-fill-mode: both;
            padding: 15px;
            border-radius: 15px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
        }

        .feature:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(10px);
        }

        .feature:nth-child(1) { animation-delay: 0.3s; }
        .feature:nth-child(2) { animation-delay: 0.5s; }
        .feature:nth-child(3) { animation-delay: 0.7s; }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 20px;
            font-size: 1.5rem;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .feature:hover .feature-icon {
            transform: rotate(15deg) scale(1.1);
            background: rgba(255, 255, 255, 0.3);
        }

        .feature h3 {
            font-size: 1.2rem;
            margin-bottom: 0.3rem;
        }

        .feature p {
            font-size: 0.95rem;
            margin-bottom: 0;
            opacity: 0.8;
        }

        .register-section {
            flex: 1;
            padding: 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            transition: all 0.5s ease;
        }

        .register-section:hover {
            transform: translateY(-5px);
        }

        .register-section h2 {
            font-size: 2rem;
            color: var(--dark);
            margin-bottom: 2rem;
            text-align: center;
            position: relative;
            display: inline-block;
            align-self: center;
        }

        .register-section h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.5s ease;
        }

        .register-section:hover h2::after {
            transform: scaleX(1);
        }

        form {
            display: flex;
            flex-direction: column;
        }

        .input-group {
            position: relative;
            margin-bottom: 1.8rem;
        }

        form input {
            width: 100%;
            padding: 1.2rem 1.2rem 1.2rem 3.5rem;
            font-size: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        form input:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.2);
            outline: none;
            background-color: white;
            transform: translateY(-2px);
        }

        .input-icon {
            position: absolute;
            left: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            transition: all 0.3s ease;
            font-size: 1.2rem;
        }

        input:focus + .input-icon {
            color: var(--primary);
            transform: translateY(-50%) scale(1.2);
        }

        .error {
            color: var(--danger);
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 0.95rem;
            animation: shake 0.5s ease-in-out, pulse 2s infinite;
            padding: 0.8rem;
            background: rgba(239, 35, 60, 0.1);
            border-radius: 8px;
            border-left: 4px solid var(--danger);
        }

        .success {
            color: var(--success);
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 0.95rem;
            animation: fadeInUp 0.5s ease-out;
            padding: 0.8rem;
            background: rgba(76, 201, 240, 0.1);
            border-radius: 8px;
            border-left: 4px solid var(--success);
        }

        .btn {
            padding: 1.2rem;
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
            margin-bottom: 1.5rem;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--purple-light) 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4);
        }

        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--gray);
            background: none;
            border: none;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s;
        }

        .toggle-password:hover {
            color: var(--primary);
            background: rgba(67, 97, 238, 0.1);
        }

        .password-strength {
            margin-top: 8px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .strength-text {
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .strength-bars {
            display: flex;
            gap: 5px;
            height: 5px;
        }

        .strength-bar {
            flex: 1;
            height: 100%;
            border-radius: 3px;
            background-color: #e9ecef;
            transition: all 0.3s;
        }

        .requirements {
            margin-top: 10px;
            padding: 0;
            list-style: none;
        }

        .requirement {
            font-size: 12px;
            color: var(--gray);
            margin-bottom: 3px;
            display: flex;
            align-items: center;
            transition: all 0.3s;
        }

        .requirement::before {
            content: '○';
            margin-right: 5px;
            font-size: 6px;
            color: var(--gray);
        }

        .requirement.valid {
            color: var(--success);
        }

        .requirement.valid::before {
            content: '✓';
            color: var(--success);
        }

        .login-link {
            text-align: center;
            margin-top: 2rem;
            color: var(--gray);
            font-size: 1rem;
        }

        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
        }

        .login-link a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent);
            transition: width 0.3s ease;
        }

        .login-link a:hover {
            color: var(--secondary);
        }

        .login-link a:hover::after {
            width: 100%;
        }

        .client-error {
            color: var(--danger);
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 0.95rem;
            padding: 0.8rem;
            background: rgba(239, 35, 60, 0.1);
            border-radius: 8px;
            border-left: 4px solid var(--danger);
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

        /* Confetti effect */
        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            background: var(--accent);
            opacity: 0;
        }

        /* Responsive styles */
        @media (max-width: 992px) {
            .container {
                flex-direction: column;
                max-width: 600px;
            }
            
            .hero-section, .register-section {
                padding: 3rem 2rem;
                width: 100%;
            }
            
            .hero-section {
                text-align: center;
            }
            
            .feature {
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .content {
                padding: 1rem;
            }
            
            .container {
                border-radius: 15px;
            }
            
            .hero-section, .register-section {
                padding: 2rem 1.5rem;
            }
            
            .logo {
                font-size: 2.2rem;
            }
            
            .hero-section h2 {
                font-size: 1.6rem;
            }
            
            .register-section h2 {
                font-size: 1.8rem;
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

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-5px); }
            40%, 80% { transform: translateX(5px); }
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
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
            <div class="hero-section">
                <h1 class="logo">
                    <i class="fas fa-landmark"></i> TaxHub
                </h1>
                <h2>Join Our Tax Community</h2>
                <p>Register today to simplify your property tax management and gain access to exclusive features.</p>
                
                <div class="features">
                    <div class="feature">
                        <div class="feature-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <div>
                            <h3>Quick Setup</h3>
                            <p>Get started in minutes</p>
                        </div>
                    </div>
                    <div class="feature">
                        <div class="feature-icon">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <div>
                            <h3>Detailed Analytics</h3>
                            <p>Track your tax history</p>
                        </div>
                    </div>
                    <div class="feature">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <h3>Secure Data</h3>
                            <p>256-bit encryption</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="register-section">
                <h2>Create Your Account</h2>
                
                <?php if (isset($_SESSION['registration_error'])): ?>
                    <div class="error animate__animated animate__shakeX">
                        <?php echo $_SESSION['registration_error']; unset($_SESSION['registration_error']); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['registration_success'])): ?>
                    <div class="success">
                        <?php echo $_SESSION['registration_success']; unset($_SESSION['registration_success']); ?>
                    </div>
                <?php endif; ?>
                
                <form id="registerForm" action="register_process.php" method="post">
                    <div class="input-group">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" name="full_name" placeholder="Full Name" required />
                    </div>
                    
                    <div class="input-group">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" name="email" placeholder="Email Address" required />
                    </div>
                    
                    <div class="input-group">
                        <div class="password-container">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" id="password" name="password" placeholder="Password" required />
                            <button type="button" class="toggle-password" onclick="togglePasswordVisibility()">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        <div class="password-strength">
                            <span class="strength-text" id="strength-text"></span>
                            <div class="strength-bars">
                                <div class="strength-bar" id="strength-bar-1"></div>
                                <div class="strength-bar" id="strength-bar-2"></div>
                                <div class="strength-bar" id="strength-bar-3"></div>
                                <div class="strength-bar" id="strength-bar-4"></div>
                            </div>
                        </div>
                        <ul class="requirements" id="requirements">
                            <li class="requirement" id="length-req">At least 8 characters</li>
                            <li class="requirement" id="special-req">Contains special character</li>
                            <li class="requirement" id="number-req">Contains number</li>
                            <li class="requirement" id="upper-req">Contains uppercase letter</li>
                        </ul>
                    </div>
                    
                    <div class="input-group">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required />
                    </div>
                    
                    <div class="input-group">
                        <i class="fas fa-phone input-icon"></i>
                        <input type="text" name="phone_number" placeholder="Phone Number" required />
                    </div>
                    
                    <div class="input-group">
                        <i class="fas fa-map-marker-alt input-icon"></i>
                        <input type="text" name="address" placeholder="Address" required />
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-user-plus" style="margin-right: 10px;"></i> Register Now
                    </button>
                    
                    <div class="login-link">
                        Already have an account? <a href="login.php">Sign in</a>
                    </div>
                    
                    <p id="client-error-message" class="client-error"></p>
                </form>
            </div>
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
        
        // Toggle password visibility
        function togglePasswordVisibility() {
            const passwordField = document.getElementById("password");
            const confirmField = document.getElementById("confirm_password");
            const icon = document.querySelector('.toggle-password i');
            
            if (passwordField.type === "password") {
                passwordField.type = "text";
                if (confirmField) confirmField.type = "text";
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = "password";
                if (confirmField) confirmField.type = "password";
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Update password strength meter
        function updatePasswordRequirements(password) {
            const requirements = {
                length: password.length >= 8,
                special: /[!@#$%^&*(),.?":{}|<>]/.test(password),
                number: /\d/.test(password),
                upper: /[A-Z]/.test(password)
            };
            
            // Update requirement indicators
            document.getElementById('length-req').classList.toggle('valid', requirements.length);
            document.getElementById('special-req').classList.toggle('valid', requirements.special);
            document.getElementById('number-req').classList.toggle('valid', requirements.number);
            document.getElementById('upper-req').classList.toggle('valid', requirements.upper);
            
            // Calculate strength (0-4)
            const strength = Object.values(requirements).filter(Boolean).length;
            
            // Update strength bars
            for (let i = 1; i <= 4; i++) {
                const bar = document.getElementById(`strength-bar-${i}`);
                if (i <= strength) {
                    bar.style.backgroundColor = [
                        '#e63946', // red for weak
                        '#f4a261', // orange for fair
                        '#2a9d8f', // teal for good
                        '#1d3557'  // dark blue for strong
                    ][i - 1];
                } else {
                    bar.style.backgroundColor = '#e9ecef';
                }
            }
            
            // Update strength text
            const strengthText = document.getElementById('strength-text');
            const strengthMessages = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
            const strengthColors = ['#e63946', '#f4a261', '#f4a261', '#2a9d8f', '#1d3557'];
            
            strengthText.textContent = strengthMessages[strength];
            strengthText.style.color = strengthColors[strength];
            
            return strength;
        }

        // Form validation
        function validateForm() {
            const password = document.getElementById("password").value;
            const confirmPassword = document.getElementById("confirm_password").value;
            const clientErrorMessage = document.getElementById("client-error-message");
            
            // Reset error message
            clientErrorMessage.textContent = "";
            clientErrorMessage.classList.remove("animate__animated", "animate__shakeX");
            
            // Check password strength
            const strength = updatePasswordRequirements(password);
            
            // Validate password match
            let errors = [];
            if (password !== confirmPassword) {
                errors.push("Passwords do not match.");
            }
            
            // Require minimum strength (at least 3 out of 4)
            if (strength < 3) {
                errors.push("Please make your password stronger.");
            }
            
            // Show errors if any
            if (errors.length > 0) {
                clientErrorMessage.textContent = errors.join(" ");
                clientErrorMessage.classList.add("animate__animated", "animate__shakeX");
                return false;
            }
            
            return true;
        }
        
        // Real-time password validation
        document.getElementById("password").addEventListener("input", function(e) {
            updatePasswordRequirements(e.target.value);
        });
        
        document.getElementById("confirm_password").addEventListener("input", function() {
            validateForm();
        });

        // Add ripple effect to register button
        document.querySelector('.btn-primary').addEventListener('click', function(e) {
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

        // Form submission effect
        const registerForm = document.getElementById('registerForm');
        if (registerForm) {
            registerForm.addEventListener('submit', function(e) {
                if (!validateForm()) {
                    e.preventDefault();
                    return;
                }
                
                const submitButton = this.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right: 10px;"></i> Creating Account...';
                    submitButton.disabled = true;
                    
                    // Simulate API call
                    setTimeout(() => {
                        // In a real app, this would be handled by the server response
                        // Here we're just simulating success
                        submitButton.innerHTML = '<i class="fas fa-check" style="margin-right: 10px;"></i> Account Created!';
                        submitButton.style.background = 'linear-gradient(135deg, var(--success) 0%, var(--success-light) 100%)';
                        
                        // Create confetti effect
                        createConfetti();
                    }, 1500);
                }
            });
        }

        // Confetti effect
        function createConfetti() {
            const colors = ['#f72585', '#4361ee', '#4cc9f0', '#7209b7', '#f8961e'];
            
            for (let i = 0; i < 100; i++) {
                const confetti = document.createElement('div');
                confetti.classList.add('confetti');
                confetti.style.left = `${Math.random() * 100}%`;
                confetti.style.top = `${Math.random() * 100}%`;
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.transform = `rotate(${Math.random() * 360}deg)`;
                confetti.style.width = `${Math.random() * 10 + 5}px`;
                confetti.style.height = `${Math.random() * 10 + 5}px`;
                
                // Random shape
                if (Math.random() > 0.5) {
                    confetti.style.borderRadius = '50%';
                } else {
                    confetti.style.borderRadius = '0';
                }
                
                // Animation
                confetti.style.animation = `confetti-fall ${Math.random() * 3 + 2}s linear forwards`;
                confetti.style.opacity = '1';
                
                document.body.appendChild(confetti);
                
                // Remove after animation
                setTimeout(() => {
                    confetti.remove();
                }, 3000);
            }
        }

        // Add CSS for animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
            @keyframes confetti-fall {
                0% {
                    transform: translateY(-100vh) rotate(0deg);
                    opacity: 1;
                }
                100% {
                    transform: translateY(100vh) rotate(360deg);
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