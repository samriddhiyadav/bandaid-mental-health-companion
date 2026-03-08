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
    <title>BandAId - Color Therapy Game</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            background: var(--gradient);
            background-attachment: fixed;
            background-size: cover;
            color: #333;
            height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        .main-header {
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            padding: 10px 25px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            margin: 20px auto;
            width: 90%;
            max-width: 800px;
            border: 1px solid rgba(255, 255, 255, 0.3);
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
        }

        .project-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--violet);
        }

        .game-container {
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin: 20px auto;
            width: 90%;
            max-width: 800px;
            height: 70vh;
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeInUp 0.8s ease-out;
            position: relative;
            overflow: hidden;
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

        .game-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .game-title {
            font-size: 2rem;
            color: var(--violet);
            margin-bottom: 10px;
        }

        .game-description {
            color: #555;
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        .game-canvas-container {
            flex: 1;
            position: relative;
            border-radius: 30px;
            overflow: hidden;
            background-color: rgba(255, 255, 255, 0.5);
        }

        #game-canvas {
            width: 100%;
            height: 100%;
            display: block;
        }

        .game-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }

        .game-score {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--violet);
        }

        .game-score span {
            font-weight: 700;
            color: var(--liberty);
        }

        .game-buttons {
            display: flex;
            gap: 10px;
        }

        .game-btn {
            background-color: var(--liberty);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .game-btn:hover {
            background-color: var(--light-violet);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(117, 133, 255, 0.3);
        }

        .game-start-screen {
            text-align: center;
            padding: 40px 20px;
        }

        .game-instructions {
            margin-bottom: 30px;
            color: #555;
            line-height: 1.6;
        }

        .start-btn {
            background-color: var(--liberty);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 10px;
            font-size: 1.1rem;
        }

        .start-btn:hover {
            background-color: var(--light-violet);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(117, 133, 255, 0.3);
        }

        .game-end-screen {
            text-align: center;
            padding: 40px 20px;
            display: none;
        }

        .game-result {
            font-size: 1.5rem;
            color: var(--violet);
            margin-bottom: 20px;
        }

        .final-score {
            font-size: 3rem;
            font-weight: 700;
            color: var(--violet);
            margin-bottom: 20px;
        }

        .game-feedback {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .game-bubble {
            position: absolute;
            border-radius: 50%;
            background-color: rgb(253, 3, 3);
            animation: floatBubble linear infinite;
            z-index: 1;
        }

        @keyframes floatBubble {
            0% {
                transform: translateY(0) rotate(0deg) scale(1);
                opacity: 0;
            }

            10% {
                opacity: 0.7;
            }

            90% {
                opacity: 0.7;
            }

            100% {
                transform: translateY(-100vh) rotate(360deg) scale(1.2);
                opacity: 0;
            }
        }

        .hidden {
            display: none !important;
        }

        @media (max-width: 768px) {
            .game-container {
                padding: 20px;
                width: 95%;
                height: 65vh;
            }

            .game-title {
                font-size: 1.5rem;
            }

            .game-description {
                font-size: 1rem;
            }

            .main-header {
                padding: 8px 15px;
            }

            .logo {
                height: 30px;
            }

            .project-name {
                font-size: 1.2rem;
            }
        }
    </style>
</head>

<body>
    <header class="main-header">
        <div class="header-content">
            <div class="brand">
                <img src="../assets/images/logo.svg" alt="BandAId Logo" class="logo">
                <h1 class="project-name">BandAId</h1>
            </div>
            <a href="../pages/dashboard.php" class="game-btn" style="text-decoration: none">
                Back to Dashboard
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M12 5L19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </a>
        </div>
    </header>

    <div id="game-container" class="game-container">
        <!-- Game bubbles will be generated inside the container -->
        <div class="game-header">
            <h2 class="game-title">Color Therapy Game</h2>
            <p class="game-description">Pop bubbles to relax and improve your mood</p>
        </div>

        <div id="game-start" class="game-start-screen">
            <div class="game-instructions">
                <p>This game is designed to help you relax and focus. Choose when you'd like to play:</p>
                <p><strong>Before:</strong> To prepare for a stressful situation (calmer colors, slower pace)</p>
                <p><strong>After:</strong> To unwind and decompress (brighter colors, faster pace)</p>
            </div>
            <button id="start-before" class="start-btn">
                <i class="fas fa-play-circle"></i> Play Before
            </button>
            <button id="start-after" class="start-btn">
                <i class="fas fa-play-circle"></i> Play After
            </button>
        </div>

        <div id="game-content" class="game-canvas-container">
            <canvas id="game-canvas"></canvas>
            <div class="game-controls">
                <div class="game-score">Bubbles popped: <span id="score-display">0</span></div>
                <div class="game-buttons">
                    <button id="sound-toggle" class="game-btn">
                        <i class="fas fa-volume-up"></i>
                    </button>
                </div>
            </div>
        </div>

        <div id="game-end" class="game-end-screen">
            <h3 class="game-result">Session Complete!</h3>
            <div class="final-score" id="final-score">0</div>
            <p class="game-feedback" id="game-feedback">You popped 0 bubbles. Great job taking time for yourself!</p>
            <button id="play-again" class="start-btn">
                <i class="fas fa-redo"></i> Play Again
            </button>
            <a href="../pages/dashboard.php" class="start-btn" style="text-decoration: none">
                <i class="fas fa-home"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <script src="../assets/js/game.js"></script>
    <script>
        // Initialize game when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            const game = new ColorTherapyGame('game-canvas');

            // Play again button
            document.getElementById('play-again').addEventListener('click', () => {
                document.getElementById('game-end').classList.add('hidden');
                document.getElementById('game-start').classList.remove('hidden');
            });

            // Generate feedback based on score
            function generateFeedback(score) {
                if (score < 30) {
                    return "You popped a few bubbles. Try to relax and take your time next round.";
                } else if (score < 70) {
                    return `You popped ${score} bubbles. Nice job finding your rhythm!`;
                } else if (score < 120) {
                    return `Wow! ${score} bubbles popped. You're really getting into the flow.`;
                } else {
                    return `Amazing! ${score} bubbles popped. You've mastered the art of bubble popping!`;
                }
            }

            // Override the game's endGame method to show our custom end screen
            const originalEndGame = game.endGame;
            game.endGame = async function () {
                await originalEndGame.call(this);

                // Show custom end screen
                document.getElementById('game-content').classList.add('hidden');
                document.getElementById('game-end').classList.remove('hidden');

                // Update final score and feedback
                const finalScore = this.score;
                document.getElementById('final-score').textContent = finalScore;
                document.getElementById('game-feedback').textContent = generateFeedback(finalScore);
            };

            // Override startGame to show our game content
            const originalStartGame = game.startGame;
            game.startGame = function (mode) {
                document.getElementById('game-start').classList.add('hidden');
                document.getElementById('game-content').classList.remove('hidden');
                originalStartGame.call(this, mode);
            };

            // Set up mode buttons
            document.getElementById('start-before').addEventListener('click', () => {
                game.startGame('before');
            });

            document.getElementById('start-after').addEventListener('click', () => {
                game.startGame('after');
            });

            // For debugging/development
            window.game = game;
        });
    </script>
</body>

</html>