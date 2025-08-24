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

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 0.15;
            }
            50% {
                transform: scale(1.1);
                opacity: 0.2;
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
            justify-content: space-between;
            align-items: center;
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

        .login-section {
            flex: 1;
            padding: 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            transition: all 0.5s ease;
        }

        .login-section:hover {
            transform: translateY(-5px);
        }

        .login-section h2 {
            font-size: 2rem;
            color: var(--dark);
            margin-bottom: 2rem;
            text-align: center;
            position: relative;
            display: inline-block;
            align-self: center;
        }

        .login-section h2::after {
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

        .login-section:hover h2::after {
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

        .btn-google {
            background: white;
            color: var(--dark);
            border: 1px solid #e9ecef;
            margin-bottom: 1.8rem;
        }

        .btn-google:hover {
            background: #f8f9fa;
            border-color: #dee2e6;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .btn-google i {
            margin-right: 12px;
            color: var(--danger);
            font-size: 1.3rem;
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 1.8rem 0;
            color: var(--gray);
            font-size: 1rem;
            position: relative;
        }

        .divider::before, .divider::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid #e9ecef;
        }

        .divider::before {
            margin-right: 1.2rem;
        }

        .divider::after {
            margin-left: 1.2rem;
        }

        .register-link {
            text-align: center;
            margin-top: 2rem;
            color: var(--gray);
            font-size: 1rem;
        }

        .register-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
        }

        .register-link a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent);
            transition: width 0.3s ease;
        }

        .register-link a:hover {
            color: var(--secondary);
        }

        .register-link a:hover::after {
            width: 100%;
        }

        .forgot-password {
            text-align: right;
            font-size: 0.95rem;
            color: var(--primary);
            margin-bottom: 1.8rem;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .forgot-password:hover {
            color: var(--accent);
            transform: translateX(5px);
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
        @media (max-width: 992px) {
            .container {
                flex-direction: column;
                max-width: 600px;
            }
            
            .hero-section, .login-section {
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
            
            .hero-section, .login-section {
                padding: 2rem 1.5rem;
            }
            
            .logo {
                font-size: 2.2rem;
            }
            
            .hero-section h2 {
                font-size: 1.6rem;
            }
            
            .login-section h2 {
                font-size: 1.8rem;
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

        /* Animated checkmark for successful login */
        .checkmark {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: block;
            stroke-width: 5;
            stroke: #fff;
            stroke-miterlimit: 10;
            margin: 0 auto;
            box-shadow: 0 0 0 rgba(76, 201, 240, 0.4);
            animation: checkmark-fill 0.4s ease-in-out 0.4s forwards, checkmark-scale 0.3s ease-in-out 0.9s both;
        }

        .checkmark-circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 5;
            stroke-miterlimit: 10;
            stroke: var(--success);
            fill: none;
            animation: checkmark-stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }

        .checkmark-check {
            transform-origin: 50% 50%;
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            animation: checkmark-stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
        }

        @keyframes checkmark-stroke {
            100% {
                stroke-dashoffset: 0;
            }
        }

        @keyframes checkmark-scale {
            0%, 100% {
                transform: none;
            }
            50% {
                transform: scale3d(1.1, 1.1, 1);
            }
        }

        @keyframes checkmark-fill {
            100% {
                box-shadow: inset 0 0 0 40px var(--success);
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
            <div class="hero-section">
                <h1 class="logo">
                    <i class="fas fa-landmark"></i> TaxHub
                </h1>
                <h2>Modern Property Tax Management</h2>
                <p>Streamline your property tax payments with our intuitive platform. Save time, avoid penalties, and manage all your properties in one place.</p>
                
                <div class="features">
                    <div class="feature">
                        <div class="feature-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <div>
                            <h3>Instant Payments</h3>
                            <p>Pay your taxes in seconds</p>
                        </div>
                    </div>
                    <div class="feature">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div>
                            <h3>Real-time Tracking</h3>
                            <p>Monitor your payment history</p>
                        </div>
                    </div>
                    <div class="feature">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <h3>Secure Platform</h3>
                            <p>Bank-level encryption</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="login-section">
                <h2>Welcome Back</h2>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="error animate__animated animate__shakeX">
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>
                
                <form action="login_process.php" method="post" id="loginForm">
                    <div class="input-group">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="text" name="login" placeholder="Email or Phone Number" required />
                    </div>
                    
                    <div class="input-group">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="password" placeholder="Password" required />
                    </div>
                    
                    <a href="#" class="forgot-password animate__animated animate__fadeIn">
                        Forgot password? <i class="fas fa-arrow-right"></i>
                    </a>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt" style="margin-right: 10px;"></i> Log In
                    </button>
                    
                    <div class="divider">or</div>
                    
                    <button type="button" class="btn btn-google">
                        <i class="fab fa-google"></i> Continue with Google
                    </button>
                    
                    <div class="register-link">
                        Don't have an account? <a href="register.php">Register now</a>
                    </div>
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
        
        // Add interactive animations
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.querySelector('.input-icon').classList.add('animate__animated', 'animate__bounce');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.querySelector('.input-icon').classList.remove('animate__animated', 'animate__bounce');
            });
        });
        
        // Add hover effect to buttons and features
        document.querySelectorAll('.btn, .feature').forEach(element => {
            element.addEventListener('mouseenter', function() {
                this.classList.add('animate__animated', 'animate__pulse');
            });
            
            element.addEventListener('mouseleave', function() {
                this.classList.remove('animate__animated', 'animate__pulse');
            });
        });
        
        // Form submission effect
        const loginForm = document.getElementById('loginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', function(e) {
                // In a real application, this would be handled by the server
                // This is just for visual demonstration
                const submitButton = this.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right: 10px;"></i> Logging In...';
                    submitButton.disabled = true;
                    
                    // Simulate API call
                    setTimeout(() => {
                        submitButton.innerHTML = '<i class="fas fa-check" style="margin-right: 10px;"></i> Success!';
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
        
        // Add keyframes for confetti
        const style = document.createElement('style');
        style.innerHTML = `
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