class ColorTherapyGame {
    constructor(canvasId) {
        this.canvas = document.getElementById(canvasId);
        this.ctx = this.canvas.getContext('2d');
        this.bubbles = [];
        this.score = 0;
        this.timeSpent = 0;
        this.gameInterval = null;
        this.sessionId = null;
        this.sessionMood = 'before'; // 'before' or 'after'
        this.isRunning = false;
        this.bubbleColors = [];
        this.userId = null;
        this.soundEnabled = true;

        // Game settings - will be adjusted based on mode
        this.settings = {
            bubbleCount: 15, // Reduced from 30 to make it less crowded
            minRadius: 20,
            maxRadius: 60,
            bubbleSpeed: 1, // Base speed, will be adjusted by mode
            spawnRate: 1500, // ms (slower spawn rate)
            sessionDuration: 180000 // 3 minutes
        };

        // Initialize
        this.setCanvasSize();
        this.loadUserSession();
        this.setupEventListeners();
        this.generateColorPalette();

        // Sound effects
        this.sounds = {
            pop: new Audio('../assets/sounds/pop.mp3'),
            background: new Audio('../assets/sounds/ambient.mp3')
        };

        // Set sound volumes
        this.sounds.pop.volume = 0.3;
        this.sounds.background.volume = 0.1;
        this.sounds.background.loop = true;
    }

    setCanvasSize() {
        this.canvas.width = this.canvas.offsetWidth;
        this.canvas.height = this.canvas.offsetHeight;
    }

    loadUserSession() {
        // Try to get user session from cookie
        const cookies = document.cookie.split(';');
        for (const cookie of cookies) {
            const [name, value] = cookie.trim().split('=');
            if (name === 'bandaid_session') {
                this.fetchUserData(value);
                break;
            }
        }
    }

    async fetchUserData(sessionToken) {
        try {
            const response = await fetch('/api/auth', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            if (response.ok) {
                const data = await response.json();
                this.userId = data.user_id;
                this.soundEnabled = data.preferences?.enable_sound_effects ?? true;
            }
        } catch (error) {
            console.error('Failed to fetch user data:', error);
        }
    }

    setupEventListeners() {
        // Window resize
        window.addEventListener('resize', () => {
            this.setCanvasSize();
            this.render();
        });

        // Bubble popping
        this.canvas.addEventListener('click', (e) => {
            if (!this.isRunning) return;

            const rect = this.canvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            this.popBubble(x, y);
        });

        // Mobile touch support
        this.canvas.addEventListener('touchstart', (e) => {
            if (!this.isRunning) return;
            e.preventDefault();

            const rect = this.canvas.getBoundingClientRect();
            const x = e.touches[0].clientX - rect.left;
            const y = e.touches[0].clientY - rect.top;

            this.popBubble(x, y);
        });

        // Toggle sound button
        document.getElementById('sound-toggle')?.addEventListener('click', () => {
            this.toggleSound();
        });
    }

    generateColorPalette() {
        // Generate a harmonious color palette based on mood
        let baseHue, saturation, lightness;

        if (this.sessionMood === 'before') {
            // Calmer colors (blues, greens, purples)
            baseHue = 200 + Math.random() * 100; // 200-300 range
            saturation = 50 + Math.random() * 30; // 50-80%
            lightness = 60 + Math.random() * 20; // 60-80%
        } else {
            // Brighter colors (oranges, yellows, pinks)
            baseHue = 20 + Math.random() * 60; // 20-80 range
            saturation = 70 + Math.random() * 30; // 70-100%
            lightness = 50 + Math.random() * 20; // 50-70%
        }

        const paletteSize = 10;
        for (let i = 0; i < paletteSize; i++) {
            const hue = (baseHue + (i * 30) + Math.random() * 15) % 360;
            this.bubbleColors.push(`hsl(${hue}, ${saturation}%, ${lightness}%)`);
        }
    }

    getRandomColor() {
        return this.bubbleColors[Math.floor(Math.random() * this.bubbleColors.length)];
    }

    createBubble() {
        const radius = this.settings.minRadius + Math.random() * (this.settings.maxRadius - this.settings.minRadius);
        const x = Math.random() * (this.canvas.width - radius * 2) + radius;
        const y = this.canvas.height + radius;

        const bubble = {
            x,
            y,
            radius,
            color: this.getRandomColor(),
            speed: this.settings.bubbleSpeed * (0.8 + Math.random() * 0.4), // Some variation
            wobble: Math.random() * 2,
            wobbleSpeed: 0.05 + Math.random() * 0.1,
            wobbleOffset: Math.random() * Math.PI * 2
        };

        this.bubbles.push(bubble);
        return bubble;
    }

    updateBubbles() {
        for (let i = this.bubbles.length - 1; i >= 0; i--) {
            const bubble = this.bubbles[i];

            // Move upward
            bubble.y -= bubble.speed;

            // Wobble effect
            bubble.wobbleOffset += bubble.wobbleSpeed;
            bubble.x += Math.sin(bubble.wobbleOffset) * bubble.wobble;

            // Remove if off screen
            if (bubble.y + bubble.radius < 0) {
                this.bubbles.splice(i, 1);
            }
        }

        // Maintain bubble count
        if (this.bubbles.length < this.settings.bubbleCount) {
            this.createBubble();
        }
    }

    popBubble(x, y) {
        for (let i = this.bubbles.length - 1; i >= 0; i--) {
            const bubble = this.bubbles[i];
            const distance = Math.sqrt((x - bubble.x) ** 2 + (y - bubble.y) ** 2);

            if (distance <= bubble.radius) {
                // Play pop sound if enabled
                if (this.soundEnabled) {
                    this.sounds.pop.currentTime = 0;
                    this.sounds.pop.play().catch(e => console.log('Sound playback prevented:', e));
                }

                // Create pop effect
                this.createPopEffect(bubble.x, bubble.y, bubble.color);

                // Remove bubble
                this.bubbles.splice(i, 1);
                this.score++;

                // Update score display
                document.getElementById('score-display').textContent = this.score;

                break;
            }
        }
    }

    createPopEffect(x, y, color) {
        const particles = 10;
        const particleSize = 3;

        for (let i = 0; i < particles; i++) {
            const angle = Math.random() * Math.PI * 2;
            const speed = 1 + Math.random() * 3;

            setTimeout(() => {
                this.ctx.fillStyle = color;
                this.ctx.beginPath();
                this.ctx.arc(
                    x + Math.cos(angle) * speed * 5,
                    y + Math.sin(angle) * speed * 5,
                    particleSize,
                    0,
                    Math.PI * 2
                );
                this.ctx.fill();
            }, i * 20);
        }
    }

    render() {
        // Clear canvas
        this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);

        // Draw bubbles
        this.bubbles.forEach(bubble => {
            // Bubble
            this.ctx.fillStyle = bubble.color;
            this.ctx.beginPath();
            this.ctx.arc(bubble.x, bubble.y, bubble.radius, 0, Math.PI * 2);
            this.ctx.fill();

            // Highlight
            this.ctx.fillStyle = 'rgba(255, 255, 255, 0.3)';
            this.ctx.beginPath();
            this.ctx.arc(
                bubble.x - bubble.radius * 0.3,
                bubble.y - bubble.radius * 0.3,
                bubble.radius * 0.2,
                0,
                Math.PI * 2
            );
            this.ctx.fill();
        });
    }

    startGame(mode) {
        if (this.isRunning) return;

        // Set mode and adjust settings accordingly
        this.sessionMood = mode;

        // Adjust game settings based on mode
        if (mode === 'before') {
            // Calmer mode - slower bubbles, fewer at a time
            this.settings = {
                bubbleCount: 12,
                minRadius: 20,
                maxRadius: 60,
                bubbleSpeed: 1.5,  // Slower speed for "before" mode
                spawnRate: 2000,
                sessionDuration: 180000
            };
        } else {
            // After mode - faster bubbles, more at a time
            this.settings = {
                bubbleCount: 18,
                minRadius: 20,
                maxRadius: 60,
                bubbleSpeed: 3.5,  // Faster speed for "after" mode
                spawnRate: 1000,
                sessionDuration: 180000
            };
        }

        // Reset game state
        this.bubbles = [];
        this.score = 0;
        this.timeSpent = 0;
        this.isRunning = true;
        this.bubbleColors = [];
        this.generateColorPalette();

        // Update UI
        document.getElementById('score-display').textContent = '0';

        // Make sure canvas is properly sized
        this.setCanvasSize();

        // Start background music if enabled
        if (this.soundEnabled) {
            this.sounds.background.play().catch(e => console.log('Background music prevented:', e));
        }

        // Start game loop
        this.gameInterval = setInterval(() => {
            this.updateBubbles();
            this.render();
            this.timeSpent += 100;

            // End game after session duration
            if (this.timeSpent >= this.settings.sessionDuration) {
                this.endGame();
            }
        }, 100);

        // Initial bubble creation
        for (let i = 0; i < this.settings.bubbleCount; i++) {
            setTimeout(() => this.createBubble(), i * (this.settings.spawnRate / 2));
        }
    }

    async endGame() {
        clearInterval(this.gameInterval);
        this.isRunning = false;

        // Stop background music
        this.sounds.background.pause();
        this.sounds.background.currentTime = 0;

        // Show end screen
        document.getElementById('game-content').classList.add('hidden');
        document.getElementById('game-end').classList.remove('hidden');
        document.getElementById('final-score').textContent = this.score;

        // Generate feedback based on score
        const feedback = this.generateFeedback(this.score);
        document.getElementById('game-feedback').textContent = feedback;

        // Log session to database if user is logged in
        if (this.userId) {
            try {
                const response = await fetch('/api/mood/game', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        bubbles_popped: this.score,
                        time_spent: Math.floor(this.timeSpent / 1000),
                        session_mood: this.sessionMood
                    })
                });

                if (!response.ok) {
                    throw new Error('Failed to save game session');
                }

                const data = await response.json();
                this.sessionId = data.session_id;
            } catch (error) {
                console.error('Error saving game session:', error);
            }
        }
    }

    generateFeedback(score) {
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

    toggleSound() {
        this.soundEnabled = !this.soundEnabled;
        const soundBtn = document.getElementById('sound-toggle');

        if (this.soundEnabled) {
            soundBtn.innerHTML = '<i class="fas fa-volume-up"></i>';
            if (this.isRunning) {
                this.sounds.background.play().catch(e => console.log('Sound enable prevented:', e));
            }
        } else {
            soundBtn.innerHTML = '<i class="fas fa-volume-mute"></i>';
            this.sounds.background.pause();
            this.sounds.background.currentTime = 0;
        }
    }
}

// Initialize game when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    const game = new ColorTherapyGame('game-canvas');

    // For debugging/development
    window.game = game;
});