<?php
// Determine the protocol (http or https)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') ? 'https://' : 'http://';
$base_url = $protocol . $_SERVER['HTTP_HOST'];

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Add this near the top of dashboard.php
define('TINYLLAMA_API_URL', $_ENV['TINYLLAMA_API_URL'] ?? 'http://localhost:11434/api/generate');
define('TINYLLAMA_MODEL', $_ENV['TINYLLAMA_MODEL'] ?? 'tinyllama');
define('TINYLLAMA_TIMEOUT', $_ENV['TINYLLAMA_TIMEOUT'] ?? 30);
define('TINYLLAMA_MAX_TOKENS', $_ENV['TINYLLAMA_MAX_TOKENS'] ?? 512);
define('TINYLLAMA_TEMPERATURE', $_ENV['TINYLLAMA_TEMPERATURE'] ?? 0.7);
define('TINYLLAMA_TOP_P', $_ENV['TINYLLAMA_TOP_P'] ?? 0.9);

// Generate a session token if one doesn't exist
if (!isset($_SESSION['session_token'])) {
    $_SESSION['session_token'] = bin2hex(random_bytes(32));
}

// Include database connection
require_once '../includes/db.php';

class TinyLLama {
    public function generateResponse($prompt) {
        try {
            $data = [
                'model' => TINYLLAMA_MODEL,
                'prompt' => $prompt,
                'stream' => false,
                'options' => [
                    'temperature' => TINYLLAMA_TEMPERATURE,
                    'top_p' => TINYLLAMA_TOP_P,
                    'num_predict' => TINYLLAMA_MAX_TOKENS
                ]
            ];

            $ch = curl_init(TINYLLAMA_API_URL);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json'
            ]);
            curl_setopt($ch, CURLOPT_TIMEOUT, TINYLLAMA_TIMEOUT);

            $response = curl_exec($ch);
            
            if (curl_errno($ch)) {
                error_log("TinyLLama CURL error: " . curl_error($ch));
                return false;
            }

            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            if ($httpCode !== 200) {
                error_log("TinyLLama API returned HTTP $httpCode");
                return false;
            }

            $responseData = json_decode($response, true);
            return $responseData['response'] ?? false;
        } catch (Exception $e) {
            error_log("TinyLLama error: " . $e->getMessage());
            return false;
        }
    }
}

try {
    $db = Database::getInstance();

    // Check if user exists in database, if not create them
    $user = getUserBySessionToken($_SESSION['session_token']);
    if (!$user) {
        $userId = bin2hex(random_bytes(18)); // Generate a UUID-like ID
        createNewUser($userId, $_SESSION['session_token']);
        $user = getUserBySessionToken($_SESSION['session_token']);
    }
} catch (Exception $e) {
    // If database connection fails, continue in anonymous mode without saving data
    error_log("Database error: " . $e->getMessage());
    $user = null;
}

// Handle AI chat requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'chat') {
    header('Content-Type: application/json');
    
    $userMessage = trim($_POST['message']);
    $response = generateAIResponse($userMessage);
    
    echo json_encode(['response' => $response]);
    exit;
}

// Function to generate AI response using TinyLLama
function generateAIResponse($userMessage) {
    // Simple keyword-based responses as fallback
    $fallbackResponses = [
        "I'm here to listen. Can you tell me more about that?",
        "That's interesting. How does that make you feel?",
        "Thanks for sharing. What else is on your mind?",
        "I understand. Would you like to explore this further?"
    ];
    
    try {
        // Try TinyLLama first
        $tinyLlama = new TinyLLama();
        $response = $tinyLlama->generateResponse(
            "You are Dr. Patch, a friendly emotional support AI. " .
            "Respond to this user message with empathy and care: " . $userMessage
        );
        
        if (!empty($response)) {
            return $response;
        }
        
        // Fallback to keyword matching if TinyLLama fails
        $lowerMsg = strtolower($userMessage);
        
        if (strpos($lowerMsg, 'hello') !== false || strpos($lowerMsg, 'hi') !== false) {
            return "Hi there! I'm Dr. Patch. How can I help you today?";
        } elseif (strpos($lowerMsg, 'help') !== false) {
            return "I'm here to help. What do you need assistance with?";
        } elseif (strpos($lowerMsg, 'sad') !== false) {
            return "I'm sorry to hear you're feeling sad. Would you like to talk about what's bothering you?";
        } elseif (strpos($lowerMsg, 'anxious') !== false || strpos($lowerMsg, 'anxiety') !== false) {
            return "Anxiety can feel overwhelming. Try taking some deep breaths with me. Breathe in for 4 seconds, hold for 4, and exhale for 6.";
        } elseif (strpos($lowerMsg, 'happy') !== false) {
            return "It's wonderful that you're feeling happy! What's bringing you joy today?";
        } elseif (strpos($lowerMsg, 'angry') !== false) {
            return "Anger is a natural emotion. Let's explore healthy ways to process these feelings.";
        } else {
            return $fallbackResponses[array_rand($fallbackResponses)];
        }
    } catch (Exception $e) {
        error_log("AI response error: " . $e->getMessage());
        return "I'm having trouble understanding right now. Could you rephrase that?";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BandAId - Emotional Wellness Dashboard</title>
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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow-x: hidden;
        }

        .main-header {
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            padding: 10px 25px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            margin: 20px auto;
            width: 90%;
            max-width: 1200px;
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

        .dashboard-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            width: 90%;
            max-width: 1200px;
            margin: 0 auto 40px;
        }

        @media (min-width: 1024px) {
            .dashboard-container {
                grid-template-columns: 1fr 1fr;
            }
        }

        .dashboard-card {
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeInUp 0.8s ease-out;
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

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 1.5rem;
            color: var(--violet);
            font-weight: 700;
        }

        .card-icon {
            width: 40px;
            height: 40px;
            background-color: var(--liberty);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        .mood-options {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        @media (min-width: 768px) {
            .mood-options {
                grid-template-columns: repeat(5, 1fr);
            }
        }

        .mood-btn {
            background-color: white;
            border: 2px solid rgba(117, 133, 255, 0.3);
            border-radius: 15px;
            padding: 15px 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .mood-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(117, 133, 255, 0.2);
        }

        .mood-btn i {
            font-size: 1.8rem;
            margin-bottom: 8px;
        }

        .mood-btn.happy {
            color: #4CAF50;
            border-color: rgba(76, 175, 80, 0.3);
        }

        .mood-btn.happy:hover {
            background-color: rgba(76, 175, 80, 0.1);
            border-color: #4CAF50;
        }

        .mood-btn.sad {
            color: #2196F3;
            border-color: rgba(33, 150, 243, 0.3);
        }

        .mood-btn.sad:hover {
            background-color: rgba(33, 150, 243, 0.1);
            border-color: #2196F3;
        }

        .mood-btn.anxious {
            color: #FF9800;
            border-color: rgba(255, 152, 0, 0.3);
        }

        .mood-btn.anxious:hover {
            background-color: rgba(255, 152, 0, 0.1);
            border-color: #FF9800;
        }

        .mood-btn.angry {
            color: #F44336;
            border-color: rgba(244, 67, 54, 0.3);
        }

        .mood-btn.angry:hover {
            background-color: rgba(244, 67, 54, 0.1);
            border-color: #F44336;
        }

        .mood-btn.neutral {
            color: #9E9E9E;
            border-color: rgba(158, 158, 158, 0.3);
        }

        .mood-btn.neutral:hover {
            background-color: rgba(158, 158, 158, 0.1);
            border-color: #9E9E9E;
        }

        .mood-text {
            font-size: 0.9rem;
            font-weight: 600;
        }

        .mood-intensity {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .intensity-label {
            font-size: 0.9rem;
            color: #555;
        }

        .intensity-slider {
            width: 100%;
            -webkit-appearance: none;
            height: 8px;
            border-radius: 4px;
            background: rgba(117, 133, 255, 0.2);
            outline: none;
            margin: 15px 0;
        }

        .intensity-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--liberty);
            cursor: pointer;
        }

        .mood-note {
            width: 100%;
            padding: 15px;
            border-radius: 15px;
            border: 2px solid rgba(117, 133, 255, 0.3);
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            margin-bottom: 15px;
            resize: none;
            min-height: 100px;
        }

        .mood-note:focus {
            outline: none;
            border-color: var(--liberty);
        }

        .submit-btn {
            background-color: var(--liberty);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 1.1rem;
        }

        .submit-btn:hover {
            background-color: var(--light-violet);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(117, 133, 255, 0.3);
        }

        .tool-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }

        .tool-btn {
            background-color: white;
            border: 2px solid rgba(117, 133, 255, 0.3);
            border-radius: 15px;
            padding: 20px 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
        }

        .tool-btn:hover {
            background-color: rgba(117, 133, 255, 0.1);
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(117, 133, 255, 0.2);
        }

        .tool-btn i {
            font-size: 1.8rem;
            margin-bottom: 10px;
            color: var(--liberty);
        }

        .tool-text {
            font-size: 1rem;
            font-weight: 600;
            text-align: center;
        }

        .chat-container {
            display: flex;
            flex-direction: column;
            height: 500px;
            position: relative;
        }

        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
            margin-bottom: 15px;
            background-color: rgba(255, 255, 255, 0.7);
            border-radius: 15px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .chat-messages::-webkit-scrollbar {
            width: 6px;
        }

        .chat-messages::-webkit-scrollbar-track {
            background: rgba(222, 192, 174, 0.1);
            border-radius: 4px;
        }

        .chat-messages::-webkit-scrollbar-thumb {
            background: rgba(117, 133, 255, 0.3);
            border-radius: 4px;
        }

        .message {
            max-width: 80%;
            padding: 12px 15px;
            border-radius: 15px;
            font-size: 0.95rem;
            line-height: 1.4;
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .user-message {
            align-self: flex-end;
            background-color: var(--liberty);
            color: white;
            border-bottom-right-radius: 5px;
        }

        .ai-message {
            align-self: flex-start;
            background-color: white;
            border: 1px solid rgba(117, 133, 255, 0.2);
            border-bottom-left-radius: 5px;
        }

        .chat-input-container {
            display: flex;
            gap: 10px;
        }

        .chat-input {
            flex: 1;
            padding: 12px 15px;
            border-radius: 30px;
            border: 2px solid rgba(117, 133, 255, 0.3);
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
        }

        .chat-input:focus {
            outline: none;
            border-color: var(--liberty);
        }

        .send-btn {
            background-color: var(--liberty);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .send-btn:hover {
            background-color: var(--light-violet);
            transform: translateY(-2px);
        }

        .emergency-card {
            background-color: rgba(244, 67, 54, 0.1);
            border: 2px solid rgba(244, 67, 54, 0.3);
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
            text-align: center;
        }

        .emergency-title {
            color: #F44336;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .emergency-text {
            color: #555;
            margin-bottom: 15px;
            font-size: 0.95rem;
        }

        .emergency-btn {
            background-color: #F44336;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .emergency-btn:hover {
            background-color: #D32F2F;
            transform: translateY(-2px);
        }

        .bubble {
            position: fixed;
            border-radius: 50%;
            background-color: rgb(253, 225, 225);
            animation: floatBubble linear infinite;
            backdrop-filter: blur(2px);
            z-index: -1;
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

        .typing-indicator {
            display: none;
            align-self: flex-start;
            background-color: white;
            border: 1px solid rgba(117, 133, 255, 0.2);
            border-radius: 15px;
            padding: 10px 15px;
            margin-bottom: 15px;
        }

        .typing-dots {
            display: flex;
            gap: 5px;
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            background-color: #aaa;
            border-radius: 50%;
            animation: typingAnimation 1.4s infinite ease-in-out;
        }

        .typing-dot:nth-child(1) {
            animation-delay: 0s;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typingAnimation {

            0%,
            60%,
            100% {
                transform: translateY(0);
            }

            30% {
                transform: translateY(-5px);
            }
        }

        @media (max-width: 768px) {
            .main-header {
                padding: 8px 15px;
            }

            .logo {
                height: 30px;
            }

            .project-name {
                font-size: 1.2rem;
            }

            .dashboard-card {
                padding: 20px;
            }

            .card-title {
                font-size: 1.3rem;
            }

            .mood-options {
                grid-template-columns: repeat(3, 1fr);
            }

            .tool-card {
                grid-template-columns: 1fr;
            }
        }

        .nav-btn {
            background-color: var(--liberty);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-btn:hover {
            background-color: var(--light-violet);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(117, 133, 255, 0.3);
        }
    </style>
</head>

<body>
    <!-- Floating bubbles -->
    <div class="bubble" style="width: 30px; height: 30px; top: 20%; left: 10%; animation-duration: 25s;"></div>
    <div class="bubble" style="width: 50px; height: 50px; top: 30%; left: 80%; animation-duration: 30s;"></div>
    <div class="bubble" style="width: 40px; height: 40px; top: 70%; left: 15%; animation-duration: 28s;"></div>
    <div class="bubble" style="width: 25px; height: 25px; top: 60%; left: 70%; animation-duration: 22s;"></div>

    <header class="main-header">
        <div class="header-content">
            <div class="brand">
                <img src="../assets/images/logo.svg" alt="BandAId Logo" class="logo">
                <h1 class="project-name">BandAId</h1>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="game.php" class="nav-btn" style="text-decoration: none">
                    Color Therapy
                    <i class="fas fa-gamepad"></i>
                </a>
                <a href="quiz.php" class="nav-btn" style="text-decoration: none">
                    Wellness Quiz
                    <i class="fas fa-clipboard-list"></i>
                </a>
            </div>
        </div>
    </header>

    <div class="dashboard-container">
        <!-- Mood Tracker Card -->
        <div class="dashboard-card">
            <div class="card-header">
                <h2 class="card-title">How Are You Feeling?</h2>
                <div class="card-icon">
                    <i class="fas fa-heart"></i>
                </div>
            </div>

            <div class="mood-options">
                <div class="mood-btn happy" data-mood="happy">
                    <i class="fas fa-smile"></i>
                    <span class="mood-text">Happy</span>
                </div>
                <div class="mood-btn sad" data-mood="sad">
                    <i class="fas fa-sad-tear"></i>
                    <span class="mood-text">Sad</span>
                </div>
                <div class="mood-btn anxious" data-mood="anxious">
                    <i class="fas fa-flushed"></i>
                    <span class="mood-text">Anxious</span>
                </div>
                <div class="mood-btn angry" data-mood="angry">
                    <i class="fas fa-angry"></i>
                    <span class="mood-text">Angry</span>
                </div>
                <div class="mood-btn neutral" data-mood="neutral">
                    <i class="fas fa-meh"></i>
                    <span class="mood-text">Neutral</span>
                </div>
            </div>

            <div class="mood-intensity">
                <span class="intensity-label">Not intense</span>
                <span class="intensity-label">Very intense</span>
            </div>
            <input type="range" min="1" max="5" value="3" class="intensity-slider" id="intensity-slider">

            <textarea class="mood-note" id="mood-note" placeholder="Add a note about how you're feeling..."></textarea>

            <button class="submit-btn" id="submit-mood">
                <i class="fas fa-paper-plane"></i> Log Mood
            </button>

            <div class="tool-card">
                <a href="game.php" class="tool-btn">
                    <i class="fas fa-gamepad"></i>
                    <span class="tool-text">Color Therapy Game</span>
                </a>
                <a href="quiz.php" class="tool-btn">
                    <i class="fas fa-clipboard-list"></i>
                    <span class="tool-text">Wellness Quiz</span>
                </a>
            </div>

            <div class="emergency-card">
                <h3 class="emergency-title">Need Immediate Help?</h3>
                <p class="emergency-text">If you're in crisis, please contact emergency services or a helpline.</p>
                <a href="#" class="emergency-btn" id="emergency-help">
                    <i class="fas fa-phone-alt"></i> Emergency Resources
                </a>
            </div>
        </div>

        <!-- Chat with Dr. Patch Card -->
        <div class="dashboard-card">
            <div class="card-header">
                <h2 class="card-title">Chat with Dr. Patch</h2>
                <div class="card-icon">
                    <i class="fas fa-comment-medical"></i>
                </div>
            </div>

            <div class="chat-container">
                <div class="chat-messages" id="chat-messages">
                    <div class="message ai-message">
                        Hi there! I'm Dr. Patch. How can I help you today?
                    </div>
                </div>

                <div class="typing-indicator" id="typing-indicator">
                    <div class="typing-dots">
                        <div class="typing-dot"></div>
                        <div class="typing-dot"></div>
                        <div class="typing-dot"></div>
                    </div>
                </div>

                <div class="chat-input-container">
                    <input type="text" class="chat-input" id="chat-input" placeholder="Type your message here...">
                    <button class="send-btn" id="send-btn">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Mood Tracking
            let currentMood = null;
            let intensity = 3;

            // Set up mood buttons
            document.querySelectorAll('.mood-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    // Remove active class from all buttons
                    document.querySelectorAll('.mood-btn').forEach(b => {
                        b.style.backgroundColor = 'white';
                    });

                    // Add active state to clicked button
                    this.style.backgroundColor = 'rgba(117, 133, 255, 0.1)';
                    currentMood = this.getAttribute('data-mood');
                });
            });

            // Set up intensity slider
            const intensitySlider = document.getElementById('intensity-slider');
            intensitySlider.addEventListener('input', function () {
                intensity = this.value;
            });

            // Submit mood
            document.getElementById('submit-mood').addEventListener('click', function () {
                if (!currentMood) {
                    alert('Please select a mood first');
                    return;
                }

                const note = document.getElementById('mood-note').value;

                // Create mood data object
                const moodData = {
                    mood: currentMood,
                    intensity: intensity,
                    note: note,
                    timestamp: new Date().toISOString()
                };

                // Send to server if possible
                try {
                    fetch('<?php echo $base_url; ?>/api/mood', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(moodData)
                    }).then(response => {
                        if (!response.ok) {
                            console.error('Failed to save mood');
                        }
                    });
                } catch (error) {
                    console.error('Error saving mood:', error);
                }

                // Show confirmation
                alert('Mood logged successfully!');

                // Reset form
                document.querySelectorAll('.mood-btn').forEach(b => {
                    b.style.backgroundColor = 'white';
                });
                currentMood = null;
                intensitySlider.value = 3;
                document.getElementById('mood-note').value = '';
            });

            // Chat functionality
            const chatMessages = document.getElementById('chat-messages');
            const chatInput = document.getElementById('chat-input');
            const sendBtn = document.getElementById('send-btn');
            const typingIndicator = document.getElementById('typing-indicator');
            let isTyping = false;

            // Function to add a message to the chat
            function addMessage(text, isUser) {
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${isUser ? 'user-message' : 'ai-message'}`;
                messageDiv.textContent = text;
                chatMessages.appendChild(messageDiv);

                // Scroll to bottom
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            // Function to show/hide typing indicator
            function setTyping(typing) {
                isTyping = typing;
                typingIndicator.style.display = typing ? 'flex' : 'none';
                if (typing) {
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                }
            }

            // Function to send message to server and get AI response
            async function sendChatMessage(message) {
                try {
                    setTyping(true);
                    
                    const response = await fetch('<?php echo $base_url; ?>/bandaid/pages/dashboard.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `action=chat&message=${encodeURIComponent(message)}`
                    });
                    
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    
                    const data = await response.json();
                    return data.response;
                } catch (error) {
                    console.error('Error fetching AI response:', error);
                    return "I'm having trouble responding right now. Please try again later.";
                } finally {
                    setTyping(false);
                }
            }

            // Send message when button is clicked
            sendBtn.addEventListener('click', async function () {
                const message = chatInput.value.trim();
                if (message === '' || isTyping) return;

                // Add user message
                addMessage(message, true);
                chatInput.value = '';
                
                // Get and display AI response
                const aiResponse = await sendChatMessage(message);
                addMessage(aiResponse, false);
            });

            // Send message when Enter is pressed
            chatInput.addEventListener('keypress', function (e) {
                if (e.key === 'Enter' && !isTyping) {
                    sendBtn.click();
                }
            });

            // Function to generate AI response
            function generateAIResponse(userMessage) {
                // Simple keyword-based responses
                const responses = {
                    'hello': ["Hi there! How are you feeling today?", "Hello! What's on your mind?"],
                    'hi': ["Hey! How can I help you today?", "Hi there! How are you doing?"],
                    'help': ["I'm here to help. What do you need assistance with?", "How can I support you right now?"],
                    'sad': ["I'm sorry to hear you're feeling sad. Would you like to talk about what's bothering you?",
                        "It's okay to feel sad sometimes. Remember that feelings are temporary."],
                    'anxious': ["Anxiety can feel overwhelming. Try taking some deep breaths with me.",
                        "When I feel anxious, I find it helps to focus on one thing I can see, hear, and feel."],
                    'happy': ["It's great to hear you're feeling happy! What's bringing you joy today?",
                        "Happiness is wonderful to share. Is there something specific making you happy?"],
                    'angry': ["Anger is a valid emotion. Let's explore healthy ways to express it.",
                        "When I feel angry, I sometimes find it helps to step away for a moment and breathe."],
                    'default': ["I'm here to listen. Can you tell me more about that?",
                        "That's interesting. How does that make you feel?",
                        "Thanks for sharing. What else is on your mind?"]
                };

                // Check for keywords
                const lowerMsg = userMessage.toLowerCase();
                let possibleResponses = responses['default'];

                for (const [keyword, response] of Object.entries(responses)) {
                    if (lowerMsg.includes(keyword)) {
                        possibleResponses = response;
                        break;
                    }
                }

                // Return a random response from the possible ones
                return possibleResponses[Math.floor(Math.random() * possibleResponses.length)];
            }

            // Send message when button is clicked
            sendBtn.addEventListener('click', function () {
                const message = chatInput.value.trim();
                if (message === '') return;

                // Add user message
                addMessage(message, true);
                chatInput.value = '';

                // Simulate AI typing
                simulateTyping(() => {
                    // Generate and add AI response
                    const aiResponse = generateAIResponse(message);
                    addMessage(aiResponse, false);
                });
            });

            // Send message when Enter is pressed
            chatInput.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') {
                    sendBtn.click();
                }
            });

            // Emergency resources
            document.getElementById('emergency-help').addEventListener('click', function (e) {
                e.preventDefault();

                // Show emergency resources
                const resources = [
                    "United States: Suicide & Crisis Lifeline - Call or Text 988",
                    "United Kingdom: Samaritans - 116 123",
                    "Canada: Crisis Services Canada - 1-833-456-4566",
                    "International: Find more resources at https://www.befrienders.org"
                ];

                let message = "Here are some emergency resources:\n\n";
                resources.forEach(resource => {
                    message += `• ${resource}\n`;
                });

                alert(message);
            });

            // Create more floating bubbles
            for (let i = 0; i < 6; i++) {
                const bubble = document.createElement('div');
                bubble.className = 'bubble';

                const size = Math.random() * 35 + 15;
                bubble.style.width = `${size}px`;
                bubble.style.height = `${size}px`;
                bubble.style.left = `${Math.random() * 100}%`;
                bubble.style.top = `${Math.random() * 100 + 100}%`;
                bubble.style.animationDuration = `${Math.random() * 20 + 20}s`;

                document.body.appendChild(bubble);
            }
        });
    </script>
</body>

</html>