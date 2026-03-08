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
    <title>BandAId - Emotional Wellness Quiz</title>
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
            max-height: 120vh;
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

        .quiz-container {
            background-color: rgb(255, 255, 255);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin: 20px auto;
            width: 90%;
            max-width: 800px;
            max-height: 100vh;
            overflow-y: auto;
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeInUp 0.8s ease-out;
        }

        .quiz-container::-webkit-scrollbar {
            width: 4px;
        }

        .quiz-container::-webkit-scrollbar-track {
            background: rgba(222, 192, 174, 0.1);
            border-radius: 4px;
        }

        .quiz-container::-webkit-scrollbar-thumb {
            background: transparent;
            border-radius: 4px;
            min-height: 2px;
            /* Ensures it’s never too tiny */
            max-height: 4px;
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

        .quiz-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .quiz-title {
            font-size: 2rem;
            color: var(--violet);
            margin-bottom: 10px;
        }

        .quiz-description {
            color: #555;
            font-size: 1.1rem;
        }

        .quiz-progress {
            height: 8px;
            background-color: rgba(117, 133, 255, 0.2);
            border-radius: 4px;
            margin-bottom: 30px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background-color: var(--liberty);
            border-radius: 4px;
            transition: width 0.4s ease;
        }

        .question-container {
            margin-bottom: 30px;
        }

        .question-text {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: var(--violet);
            font-weight: 600;
        }

        .options-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .option-btn {
            background-color: white;
            border: 2px solid rgba(117, 133, 255, 0.3);
            border-radius: 30px;
            padding: 15px 20px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: left;
            display: flex;
            align-items: center;
        }

        .option-btn:hover {
            border-color: var(--violet);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(117, 133, 255, 0.2);
        }

        .option-btn.selected {
            background-color: var(--violet);
            color: white;
            border-color: var(--violet);
        }

        .option-btn .option-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 25px;
            height: 25px;
            background-color: rgba(117, 133, 255, 0.1);
            border-radius: 50%;
            margin-right: 15px;
            font-weight: 600;
            color: var(--violet);
            transition: all 0.3s ease;
        }

        .option-btn.selected .option-number {
            background-color: rgba(255, 255, 255, 0.3);
            color: white;
        }

        .navigation-btns {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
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

        .nav-btn:disabled {
            background-color: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .results-container {
            text-align: center;
            padding: 30px;
        }

        .results-title {
            font-size: 2rem;
            color: var(--violet);
            margin-bottom: 20px;
        }

        .results-score {
            font-size: 3rem;
            font-weight: 700;
            color: var(--violet);
            margin-bottom: 20px;
        }

        .results-message {
            font-size: 1.2rem;
            color: #555;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .ai-response {
            background-color: rgba(117, 133, 255, 0.1);
            border-left: 4px solid var(--violet);
            padding: 20px;
            border-radius: 0 10px 10px 0;
            margin-top: 30px;
            text-align: left;
            animation: fadeIn 0.8s ease-out;
        }

        .dr-patch {
            width: 50px;
            height: 50px;
            background-color: var(--parrot-pink);
            border-radius: 50%;
            display: inline-block;
            margin-right: 15px;
            vertical-align: middle;
            position: relative;
        }

        .dr-patch::after {
            content: "+";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 24px;
            color: white;
        }

        .bubble {
            position: fixed;
            border-radius: 50%;
            background-color: rgb(253, 225, 225);
            animation: floatBubble linear infinite;
            backdrop-filter: blur(2px);
            z-index: -1;
            top: 20%;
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

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .retake-btn {
            background-color: transparent;
            color: var(--violet);
            border: none;
            padding: 12px 25px;
            border-radius: 30px;
            border: 2px solid var(--violet);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .retake-btn:hover {
            background-color: var(--violet);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 180, 190, 0.3);
            color: white;
        }

        @media (max-width: 768px) {
            .quiz-container {
                padding: 20px;
                width: 95%;
            }

            .quiz-title {
                font-size: 1.5rem;
            }

            .question-text {
                font-size: 1.1rem;
            }

            .option-btn {
                padding: 12px 15px;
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
            <a href="../pages/dashboard.php" class="nav-btn" style="text-decoration: none">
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

    <div class="quiz-container">
        <div class="quiz-header">
            <h2 class="quiz-title">Emotional Wellness Check</h2>
            <p class="quiz-description">Answer these questions to get personalized insights about your emotional state
            </p>
        </div>

        <div class="quiz-progress">
            <div class="progress-bar" id="progress-bar" style="width: 0%"></div>
        </div>

        <div id="quiz-content">
            <!-- Quiz content will be loaded here by JavaScript -->
        </div>
    </div>

    <script>
        // Enhanced Quiz Questions with more detailed weights
        const quizQuestions = [
            {
                question: "How would you describe your overall mood today?",
                options: [
                    "Very positive - feeling great!",
                    "Mostly positive",
                    "Neutral - neither good nor bad",
                    "Somewhat negative",
                    "Very negative - feeling down"
                ],
                weights: [1, 2, 3, 4, 5], // Higher weight = more concerning
                category: "mood"
            },
            {
                question: "How well have you been sleeping recently?",
                options: [
                    "Very well - restful sleep",
                    "Fairly well",
                    "Okay, but could be better",
                    "Not very well",
                    "Poorly - trouble sleeping"
                ],
                weights: [1, 2, 3, 4, 5],
                category: "sleep"
            },
            {
                question: "How often have you felt anxious or stressed in the past week?",
                options: [
                    "Rarely or never",
                    "Occasionally",
                    "Sometimes",
                    "Frequently",
                    "Almost constantly"
                ],
                weights: [1, 2, 3, 4, 5],
                category: "anxiety"
            },
            {
                question: "How connected do you feel to others right now?",
                options: [
                    "Very connected - strong relationships",
                    "Fairly connected",
                    "Somewhat connected",
                    "Somewhat isolated",
                    "Very isolated - lacking connections"
                ],
                weights: [5, 4, 3, 2, 1], // Reversed scale for positive question
                category: "social"
            },
            {
                question: "How would you rate your energy levels recently?",
                options: [
                    "Very high - plenty of energy",
                    "Fairly good",
                    "Average",
                    "Somewhat low",
                    "Very low - constantly tired"
                ],
                weights: [1, 2, 3, 4, 5],
                category: "energy"
            },
            {
                question: "How often do you engage in activities you enjoy?",
                options: [
                    "Daily",
                    "Several times a week",
                    "Once or twice a week",
                    "Rarely",
                    "Almost never"
                ],
                weights: [1, 2, 3, 4, 5],
                category: "enjoyment"
            },
            {
                question: "How well are you able to focus on tasks?",
                options: [
                    "Very well - no problems",
                    "Fairly well",
                    "Somewhat well",
                    "With some difficulty",
                    "With great difficulty"
                ],
                weights: [1, 2, 3, 4, 5],
                category: "focus"
            },
            {
                question: "How often do you feel overwhelmed by your emotions?",
                options: [
                    "Rarely or never",
                    "Occasionally",
                    "Sometimes",
                    "Frequently",
                    "Almost constantly"
                ],
                weights: [1, 2, 3, 4, 5],
                category: "emotional_control"
            }

        ];

        // Quiz state
        let currentQuestion = 0;
        let answers = [];
        let score = 0;
        let categoryScores = {};

        // DOM elements
        const quizContent = document.getElementById('quiz-content');
        const progressBar = document.getElementById('progress-bar');

        // Initialize the quiz
        function initQuiz() {
            showQuestion();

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
        }

        // Show current question
        // Replace the entire showQuestion function with this updated version
        function showQuestion() {
            // Update progress bar
            const progress = ((currentQuestion) / quizQuestions.length) * 100;
            progressBar.style.width = `${progress}%`;

            // Clear previous content
            quizContent.innerHTML = '';

            // Check if quiz is complete
            if (currentQuestion >= quizQuestions.length) {
                showResults();
                return;
            }

            const question = quizQuestions[currentQuestion];

            // Create question element
            const questionContainer = document.createElement('div');
            questionContainer.className = 'question-container';

            const questionText = document.createElement('div');
            questionText.className = 'question-text';
            questionText.textContent = question.question;
            questionContainer.appendChild(questionText);

            // Create options container
            const optionsContainer = document.createElement('div');
            optionsContainer.className = 'options-container';

            // Create option buttons
            question.options.forEach((option, index) => {
                const optionBtn = document.createElement('button');
                optionBtn.className = 'option-btn';
                optionBtn.innerHTML = `
            <span class="option-number">${index + 1}</span>
            ${option}
        `;

                // Check if this option was previously selected
                if (answers[currentQuestion] === index) {
                    optionBtn.classList.add('selected');
                }

                optionBtn.addEventListener('click', () => {
                    // Remove selected class from all options
                    document.querySelectorAll('.option-btn').forEach(btn => {
                        btn.classList.remove('selected');
                    });

                    // Add selected class to clicked option
                    optionBtn.classList.add('selected');

                    // Store the answer
                    answers[currentQuestion] = index;

                    // Enable next button
                    const nextBtn = document.getElementById('next-btn');
                    if (nextBtn) {
                        nextBtn.disabled = false;
                    }
                });

                optionsContainer.appendChild(optionBtn);
            });

            questionContainer.appendChild(optionsContainer);

            // Create navigation buttons
            const navBtns = document.createElement('div');
            navBtns.className = 'navigation-btns';

            // Previous button (not shown on first question)
            if (currentQuestion > 0) {
                const prevBtn = document.createElement('button');
                prevBtn.className = 'nav-btn';
                prevBtn.innerHTML = `
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M19 12H5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M12 19L5 12L12 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Previous
        `;
                prevBtn.addEventListener('click', () => {
                    currentQuestion--;
                    showQuestion();
                });
                navBtns.appendChild(prevBtn);
            } else {
                // Empty div to maintain space
                const spacer = document.createElement('div');
                navBtns.appendChild(spacer);
            }

            // Next/Submit button
            const nextBtn = document.createElement('button');
            nextBtn.className = 'nav-btn';
            nextBtn.id = 'next-btn'; // Add ID for easy selection

            if (currentQuestion < quizQuestions.length - 1) {
                nextBtn.textContent = 'Next';
                nextBtn.innerHTML += `
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M12 5L19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        `;
            } else {
                nextBtn.textContent = 'Submit';
            }

            // Disable if no answer selected
            nextBtn.disabled = answers[currentQuestion] === undefined;

            nextBtn.addEventListener('click', () => {
                if (answers[currentQuestion] === undefined) {
                    return; // Don't proceed if no answer selected
                }

                if (currentQuestion < quizQuestions.length - 1) {
                    currentQuestion++;
                    showQuestion();
                } else {
                    calculateScore();
                    currentQuestion++;
                    showQuestion();
                }
            });

            navBtns.appendChild(nextBtn);
            questionContainer.appendChild(navBtns);

            quizContent.appendChild(questionContainer);
        }

        // Calculate the quiz score and category scores
        function calculateScore() {
            score = 0;
            let maxPossibleScore = 0;
            categoryScores = {};

            answers.forEach((answerIndex, questionIndex) => {
                const question = quizQuestions[questionIndex];
                const questionScore = question.weights[answerIndex];
                score += questionScore;
                maxPossibleScore += Math.max(...question.weights);

                // Calculate category scores
                if (!categoryScores[question.category]) {
                    categoryScores[question.category] = {
                        total: 0,
                        max: 0,
                        count: 0
                    };
                }
                categoryScores[question.category].total += questionScore;
                categoryScores[question.category].max += Math.max(...question.weights);
                categoryScores[question.category].count++;
            });

            // Normalize score to 0-100 (lower is better)
            score = Math.round((score / maxPossibleScore) * 100);

            // Normalize category scores
            for (const category in categoryScores) {
                categoryScores[category].normalized = Math.round(
                    (categoryScores[category].total / categoryScores[category].max) * 100
                );
            }
        }

        function showResults() {
            // Update progress bar to 100%
            progressBar.style.width = '100%';

            // Clear previous content
            quizContent.innerHTML = '';

            // Create results container
            const resultsContainer = document.createElement('div');
            resultsContainer.className = 'results-container';

            // Add results title
            const resultsTitle = document.createElement('h2');
            resultsTitle.className = 'results-title';
            resultsTitle.textContent = 'Your Emotional Wellness Score';
            resultsContainer.appendChild(resultsTitle);

            // Add score (inverted to show wellness instead of distress)
            const wellnessScore = 100 - score;
            const resultsScore = document.createElement('div');
            resultsScore.className = 'results-score';
            resultsScore.textContent = `${wellnessScore}/100`;
            resultsContainer.appendChild(resultsScore);

            // Add message based on score
            const resultsMessage = document.createElement('div');
            resultsMessage.className = 'results-message';

            if (score <= 30) {
                resultsMessage.textContent = "You're doing great! Your emotional wellness is in a good place. Keep up whatever self-care practices are working for you.";
            } else if (score <= 60) {
                resultsMessage.textContent = "You're doing okay, but there might be some areas to focus on. Consider incorporating more relaxation or social connection into your routine.";
            } else {
                resultsMessage.textContent = "It seems like you might be struggling with some emotional challenges. Remember that it's okay to ask for help when you need it.";
            }

            resultsContainer.appendChild(resultsMessage);

            // Add category breakdown
            const categoryBreakdown = document.createElement('div');
            categoryBreakdown.className = 'category-breakdown';
            categoryBreakdown.style.marginTop = '20px';
            categoryBreakdown.style.textAlign = 'left';

            const breakdownTitle = document.createElement('h3');
            breakdownTitle.textContent = 'Breakdown by Category:';
            breakdownTitle.style.color = 'var(--violet)';
            breakdownTitle.style.marginBottom = '15px';
            categoryBreakdown.appendChild(breakdownTitle);

            for (const category in categoryScores) {
                const categoryEl = document.createElement('div');
                categoryEl.style.marginBottom = '10px';

                const categoryName = document.createElement('span');
                categoryName.textContent = `${formatCategoryName(category)}: `;
                categoryName.style.fontWeight = '600';
                categoryEl.appendChild(categoryName);

                const categoryScore = document.createElement('span');
                const categoryWellness = 100 - categoryScores[category].normalized;
                categoryScore.textContent = `${categoryWellness}/100`;

                // Color based on score
                if (categoryScores[category].normalized <= 30) {
                    categoryScore.style.color = '#4CAF50'; // Green
                } else if (categoryScores[category].normalized <= 60) {
                    categoryScore.style.color = '#FFC107'; // Yellow
                } else {
                    categoryScore.style.color = '#F44336'; // Red
                }

                categoryEl.appendChild(categoryScore);
                categoryBreakdown.appendChild(categoryEl);
            }

            resultsContainer.appendChild(categoryBreakdown);

            // Add AI response
            const aiResponse = document.createElement('div');
            aiResponse.className = 'ai-response';

            // Generate AI response
            const aiMessage = generateAIResponse(score, answers, categoryScores);

            aiResponse.innerHTML = `
                <div class="dr-patch"></div>
                <p>${aiMessage}</p>
            `;

            resultsContainer.appendChild(aiResponse);

            // Add buttons container
            const buttonsContainer = document.createElement('div');
            buttonsContainer.style.display = 'flex';
            buttonsContainer.style.justifyContent = 'center';
            buttonsContainer.style.gap = '20px';
            buttonsContainer.style.marginTop = '30px';

            // Add retake quiz button
            const retakeBtn = document.createElement('button');
            retakeBtn.className = 'retake-btn';
            retakeBtn.textContent = 'Retake Quiz';
            retakeBtn.addEventListener('click', () => {
                // Reset quiz state
                currentQuestion = 0;
                answers = [];
                score = 0;
                categoryScores = {};

                // Show first question
                showQuestion();
            });
            buttonsContainer.appendChild(retakeBtn);

            resultsContainer.appendChild(buttonsContainer);

            quizContent.appendChild(resultsContainer);
        }
        // Format category names for display
        function formatCategoryName(category) {
            const names = {
                'mood': 'Overall Mood',
                'sleep': 'Sleep Quality',
                'anxiety': 'Anxiety Levels',
                'social': 'Social Connection',
                'energy': 'Energy Levels',
                'enjoyment': 'Enjoyment of Activities',
                'focus': 'Focus Ability',
                'emotional_control': 'Emotional Control'
            };
            return names[category] || category;
        }

        // Generate AI response based on quiz results
        function generateAIResponse(score, answers, categoryScores) {
            // Base responses
            const baseResponses = [
                "Based on your responses, your emotional wellness is in great shape! Keep doing what you're doing, and don't forget to celebrate your wins, no matter how small.",
                "Your results suggest you're managing well overall, but there might be some areas that could use attention. Consider trying our color therapy game for relaxation.",
                "I notice some signs that you might be experiencing stress or low mood. Remember that emotional health is just as important as physical health. Would you like some resources to help?",
                "Your responses indicate you might be going through a tough time. It's okay to not be okay sometimes. Have you considered talking to someone about how you're feeling?"
            ];

            // Select base response based on score
            let response;
            if (score <= 25) {
                response = baseResponses[0];
            } else if (score <= 50) {
                response = baseResponses[1];
            } else if (score <= 75) {
                response = baseResponses[2];
            } else {
                response = baseResponses[3];
            }

            // Add personalized tips based on specific answers
            const tips = [];

            // Check sleep quality
            if (categoryScores.sleep && categoryScores.sleep.normalized >= 50) {
                tips.push("Your sleep quality could be improved. Try establishing a relaxing bedtime routine and limiting screen time before bed.");
            }

            // Check anxiety levels
            if (categoryScores.anxiety && categoryScores.anxiety.normalized >= 50) {
                tips.push("You reported elevated anxiety levels. Deep breathing exercises or mindfulness meditation might help when you feel overwhelmed.");
            }

            // Check social connection
            if (categoryScores.social && (100 - categoryScores.social.normalized) <= 50) {
                tips.push("Your social connection score suggests you might be feeling isolated. Reaching out to friends or joining a community activity could help.");
            }

            // Check energy levels
            if (categoryScores.energy && categoryScores.energy.normalized >= 50) {
                tips.push("Low energy levels can impact your wellbeing. Regular physical activity and balanced nutrition might help boost your energy.");
            }

            // Check enjoyment of activities
            if (categoryScores.enjoyment && categoryScores.enjoyment.normalized >= 50) {
                tips.push("Engaging in enjoyable activities is important for mental health. Try scheduling time for hobbies or activities you love.");
            }

            // Add tips to response if any
            if (tips.length > 0) {
                response += "\n\nHere are some personalized suggestions for you:\n\n• " + tips.join("\n• ") +
                    "\n\nRemember, Dr. Patch is always here if you need to talk.";
            }

            return response;
        }

        // Save quiz results to the server if user is logged in
        async function saveQuizResults() {
            try {
                // Check for session cookie
                const cookies = document.cookie.split(';').map(c => c.trim());
                const sessionCookie = cookies.find(c => c.startsWith('bandaid_session='));

                if (sessionCookie) {
                    const sessionToken = sessionCookie.split('=')[1];

                    const response = await fetch('<?php echo $base_url; ?>/api/mood', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            mood_type: getMoodTypeFromScore(score),
                            intensity: Math.ceil(score / 20), // Convert to 1-5 scale
                            user_text: 'Completed emotional wellness quiz',
                            is_serious: score > 50 // Serious mode if score is concerning
                        }),
                        credentials: 'include'
                    });

                    if (!response.ok) {
                        console.error('Failed to save quiz results');
                    }
                }
            } catch (error) {
                console.error('Error saving quiz results:', error);
            }
        }

        // Determine mood type based on quiz score
        function getMoodTypeFromScore(score) {
            if (score <= 30) return 'happy';
            if (score <= 60) return 'neutral';
            if (score <= 80) return 'sad';
            return 'anxious';
        }

        // Initialize the quiz when DOM is loaded
        document.addEventListener('DOMContentLoaded', initQuiz);
    </script>
</body>

</html>