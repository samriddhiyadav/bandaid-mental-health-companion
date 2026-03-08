<?php
// Determine the protocol (http or https)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') ? 'https://' : 'http://';
$base_url = $protocol . $_SERVER['HTTP_HOST'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BandAId - Emotional First Aid</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

        :root {
            --violet: rgb(51, 32, 94);
            --light-violet: #421341;
            --dark-vanilla: rgb(222, 192, 174);
            --parrot-pink: rgb(255, 180, 190);
            --liberty: rgb(117, 133, 255);
            --lavender-purple: rgb(202, 183, 255);
            --cadet-blue: rgb(222, 226, 255);
            --gradient: linear-gradient(135deg, var(--dark-vanilla) 0%, var(--parrot-pink) 40%, var(--lavender-purple) 80%, var(--liberty) 100%);

        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: url('assets/images/bg.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
            overflow: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.03);
            z-index: 0;
        }

        .hero {
            height: 100vh;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 0 20px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 1000px;
            animation: fadeInUp 1s ease-out 0.3s both;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: white;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.5rem;
            color: white;
            margin-bottom: 30px;
            text-shadow: 0 1px 5px rgba(0, 0, 0, 0.2);
            font-weight: 400;
            opacity: 0;
            animation: fadeIn 0.8s ease-out 0.6s both;
        }

        .highlight {
            color: var(--violet);
            text-shadow: 0 2px 10px rgba(255, 180, 190, 0.5);
            position: relative;
            display: inline-block;
        }

        .cta-button {
            background-color: var(--light-violet);
            color: white;
            padding: 15px 40px;
            border-radius: 30px;
            font-weight: 600;
            text-decoration: none;
            font-size: 1.2rem;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            display: inline-block;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            opacity: 0;
            animation: fadeInUp 0.8s ease-out 0.9s both;
        }

        .cta-button:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            background-color: var(--violet);
        }

        .cta-button::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent 25%, rgba(255, 255, 255, 0.1) 50%, transparent 75%);
            background-size: 200% 100%;
            animation: shine 3s infinite;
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

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes shine {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        .floating {
            animation: floating 6s ease-in-out infinite;
        }

        @keyframes floating {

            0%,
            100% {
                transform: translateY(0) translateX(0);
            }

            50% {
                transform: translateY(-15px) translateX(5px);
            }
        }

        .bubble {
            position: absolute;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.1);
            animation: floatBubble linear infinite;
            backdrop-filter: blur(2px);
        }

        @keyframes floatBubble {
            0% {
                transform: translateY(0) rotate(0deg) scale(1);
                opacity: 0;
            }

            10% {
                opacity: 0.3;
            }

            90% {
                opacity: 0.3;
            }

            100% {
                transform: translateY(-100vh) rotate(360deg) scale(1.2);
                opacity: 0;
            }
        }

        .main-header {
            position: absolute;
            top: 30px;
            left: 50%;
            transform: translateX(-50%);
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            padding: 10px 25px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            z-index: 100;
            width: 90%;
            max-width: 900px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            opacity: 0;
            animation: fadeInDown 0.8s ease-out 0.2s both;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo {
            height: 50px;
            width: auto;
            transition: transform 0.3s ease;
        }

        .logo:hover {
            transform: rotate(10deg) scale(1.1);
        }

        .project-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--violet);
            margin-left: 50px;
        }

        .header-nav {
            display: flex;
            gap: 25px;
        }

        .nav-item {
            color: var(--violet);
            text-decoration: none;
            font-weight: 500;
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            padding: 5px 0;
            position: relative;
        }

        .nav-item:hover {
            color: var(--liberty);
            transform: translateY(-2px);
        }

        .nav-item::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--liberty);
            transition: width 0.3s ease;
        }

        .nav-item:hover::after {
            width: 100%;
        }

        .header-cta {
            background-color: var(--violet);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            font-size: 1rem;
        }

        .header-cta:hover {
            background-color: var(--light-violet);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 5px 15px rgba(117, 133, 255, 0.3);
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.2rem;
            }

            .main-header {
                top: 20px;
                padding: 8px 15px;
                width: 95%;
            }

            .logo {
                height: 25px;
            }

            .project-name {
                font-size: 1.2rem;
                margin-left: 30px;
            }

            .header-nav {
                display: none;
            }
        }
    </style>
</head>

<body>
    <section class="hero">
        <!-- Floating bubbles -->
        <div class="bubble" style="width: 30px; height: 30px; top: 20%; left: 10%; animation-duration: 25s;"></div>
        <div class="bubble" style="width: 50px; height: 50px; top: 30%; left: 80%; animation-duration: 30s;"></div>
        <div class="bubble" style="width: 40px; height: 40px; top: 70%; left: 15%; animation-duration: 28s;"></div>
        <div class="bubble" style="width: 25px; height: 25px; top: 60%; left: 70%; animation-duration: 22s;"></div>

        <header class="main-header floating">
            <div class="header-content">
                <div class="brand">
                    <img src="assets/images/logo.svg" alt="BandAId Logo" class="logo">
                    <h1 class="project-name">BandAId</h1>
                </div>
                <nav class="header-nav">
                    <a href="pages/quiz.php" class="nav-item">Take a Quiz</a>
                    <a href="pages/game.php" class="nav-item">Relax with a Game</a>
                    <a href="pages/dashboard.php" class="nav-item">Have a Chat</a>
                </nav>
                <a href="pages/dashboard.php" class="header-cta" style="text-decoration: none">
                    Get Started
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path d="M12 5L19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </a>
            </div>
        </header>

        <div class="hero-content">
            <h2 class="hero-title">First Aid for Your <span class="highlight">Feelings</span></h2>
            <p class="hero-subtitle">Dr. Patch is here to help heal emotional wounds with AI-powered support</p>
            <button class="cta-button">Get Your Emotional Check-Up</button>
        </div>
    </section>

    <script>
        // Create more floating bubbles
        document.addEventListener('DOMContentLoaded', function () {
            const hero = document.querySelector('.hero');

            for (let i = 0; i < 6; i++) {
                const bubble = document.createElement('div');
                bubble.className = 'bubble';

                // Random size between 15px and 50px
                const size = Math.random() * 35 + 15;
                bubble.style.width = `${size}px`;
                bubble.style.height = `${size}px`;

                // Random position
                bubble.style.left = `${Math.random() * 100}%`;
                bubble.style.top = `${Math.random() * 100 + 100}%`;

                // Random animation duration between 20s and 40s
                bubble.style.animationDuration = `${Math.random() * 20 + 20}s`;

                hero.appendChild(bubble);
            }

            // Add click handler for CTA button
            document.querySelector('.cta-button').addEventListener('click', function () {
                this.textContent = 'Loading...';
                setTimeout(() => {
                    this.textContent = 'Welcome to BandAId!';
                }, 1000);
            });
        });
    </script>
</body>

</html>