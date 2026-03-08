-- Database: bandaid_db
CREATE DATABASE IF NOT EXISTS bandaid_db;
USE bandaid_db;

-- 1. Anonymous Users Table
CREATE TABLE users (
    user_id VARCHAR(36) PRIMARY KEY,          -- UUID
    session_token VARCHAR(64) NOT NULL,       -- Browser cookie
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_active TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_vibrant_mode BOOLEAN DEFAULT FALSE,    -- Tracks if user prefers vibrant UI
    sarcasm_level ENUM('high', 'medium', 'low', 'off') DEFAULT 'high'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Mood Logs Table
CREATE TABLE mood_entries (
    entry_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(36) NOT NULL,
    mood_type ENUM('happy', 'sad', 'anxious', 'angry', 'neutral', 'excited', 'tired') NOT NULL,
    intensity TINYINT UNSIGNED,               -- 1-10 scale
    user_text TEXT,
    ai_response TEXT,                         -- e.g., "Rx: 10mg of Touch Grass"
    color_hex VARCHAR(7),                     -- #FF6EC7 for vibrant mode
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_serious BOOLEAN DEFAULT FALSE,         -- Flag for serious conversations
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Emergency Resources Table
CREATE TABLE emergency_helplines (
    resource_id INT AUTO_INCREMENT PRIMARY KEY,
    country VARCHAR(50) NOT NULL,
    region VARCHAR(50),                       -- State/province if applicable
    phone VARCHAR(20) NOT NULL,
    text VARCHAR(100) NOT NULL,               -- "Suicide Prevention Lifeline"
    website VARCHAR(255),
    languages VARCHAR(100),                   -- "English, Spanish, French"
    is_24_7 BOOLEAN DEFAULT TRUE,
    last_updated DATE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Color Therapy Game Data
CREATE TABLE color_therapy_sessions (
    session_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(36) NOT NULL,
    bubbles_popped INT DEFAULT 0,
    time_spent_seconds INT DEFAULT 0,
    session_mood ENUM('before', 'after') NOT NULL, -- Mood before/after playing
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. AI Response Templates
CREATE TABLE ai_response_templates (
    template_id INT AUTO_INCREMENT PRIMARY KEY,
    mood_type VARCHAR(20) NOT NULL,           -- Matches mood_entries.mood_type
    sarcastic_response TEXT NOT NULL,
    serious_response TEXT NOT NULL,
    usage_count INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. User Preferences
CREATE TABLE user_preferences (
    preference_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(36) NOT NULL,
    preferred_name VARCHAR(50),
    enable_dark_mode BOOLEAN DEFAULT FALSE,
    enable_sound_effects BOOLEAN DEFAULT TRUE,
    emergency_contact VARCHAR(100),           -- Optional user-provided contact
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample emergency resources
INSERT INTO emergency_helplines (country, phone, text, website, languages)
VALUES 
('United States', '988', 'Suicide & Crisis Lifeline', 'https://988lifeline.org', 'English, Spanish'),
('United Kingdom', '116 123', 'Samaritans Helpline', 'https://www.samaritans.org', 'English'),
('Canada', '1-833-456-4566', 'Crisis Services Canada', 'https://www.crisisservicescanada.ca', 'English, French'),
('Australia', '13 11 14', 'Lifeline Australia', 'https://www.lifeline.org.au', 'English');

-- Insert sample AI response templates
INSERT INTO ai_response_templates (mood_type, sarcastic_response, serious_response)
VALUES
('sad', 'Diagnosis: Case of the Mondays. Rx: One (1) puppy video STAT.', 'I hear you''re feeling down. Would you like to talk more about what''s bothering you?'),
('anxious', 'Alert: Your brain is lying to you. Counter with facts and snacks.', 'Anxiety can feel overwhelming. Try this grounding technique: name 5 things you can see...'),
('angry', 'Prescription: Scream into a pillow. Side effects may include concerned neighbors.', 'Anger is a valid emotion. Let''s explore healthy ways to express it.');


-- 7. Chat Logs Table
CREATE TABLE chat_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(36) NOT NULL,
    user_message TEXT NOT NULL,
    ai_response TEXT NOT NULL,
    is_serious BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Chat Responses Table
CREATE TABLE chat_responses (
    response_id INT AUTO_INCREMENT PRIMARY KEY,
    keyword VARCHAR(50) NOT NULL,
    response_text TEXT NOT NULL,
    priority INT DEFAULT 1,                   -- Higher priority matches first
    mood_type VARCHAR(20)                     -- Optional mood association
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert some sample chat responses
INSERT INTO chat_responses (keyword, response_text, priority, mood_type)
VALUES
('hello', 'Hi there! How are you feeling today?', 2, NULL),
('hi', 'Hello! What would you like to talk about?', 2, NULL),
('help', 'I am here to help. What do you need?', 3, NULL),
('thank you', 'Youre welcome! Im happy to help.', 2, NULL),
('how are you', 'Im just a bot, but Im functioning well. How about you?', 1, NULL);

-- Insert sample user (anonymous)
INSERT INTO users (user_id, session_token, sarcasm_level)
VALUES ('a1b2c3d4-e5f6-7890-g1h2-i3j4k5l6m7n8', 'abc123def456ghi789', 'high');

-- Insert sample mood entry
INSERT INTO mood_entries (user_id, mood_type, intensity, user_text, ai_response, color_hex)
VALUES ('a1b2c3d4-e5f6-7890-g1h2-i3j4k5l6m7n8', 'anxious', 7, 'I have a big presentation tomorrow', 'Prescription: Imagine audience in underwear. Wait no—that might make it worse.', '#FF6EC7');

-- Insert sample color therapy session
INSERT INTO color_therapy_sessions (user_id, bubbles_popped, time_spent_seconds, session_mood)
VALUES ('a1b2c3d4-e5f6-7890-g1h2-i3j4k5l6m7n8', 42, 180, 'before');

-- Add indexes for better performance
CREATE INDEX idx_mood_entries_user ON mood_entries(user_id);
CREATE INDEX idx_mood_entries_date ON mood_entries(created_at);
CREATE INDEX idx_mood_entries_type ON mood_entries(mood_type);
CREATE INDEX idx_helplines_country ON emergency_helplines(country);

-- Procedure to get a user's mood history
DELIMITER //
CREATE PROCEDURE GetUserMoodHistory(IN p_user_id VARCHAR(36))
BEGIN
    SELECT 
        DATE(created_at) AS day,
        mood_type,
        AVG(intensity) AS avg_intensity,
        COUNT(*) AS entries_count
    FROM mood_entries
    WHERE user_id = p_user_id
    GROUP BY DATE(created_at), mood_type
    ORDER BY day DESC;
END //
DELIMITER ;

-- Procedure to toggle serious mode
DELIMITER //
CREATE PROCEDURE ToggleSeriousMode(IN p_user_id VARCHAR(36))
BEGIN
    DECLARE current_level VARCHAR(10);
    
    SELECT sarcasm_level INTO current_level FROM users WHERE user_id = p_user_id;
    
    IF current_level = 'high' THEN
        UPDATE users SET sarcasm_level = 'off' WHERE user_id = p_user_id;
    ELSE
        UPDATE users SET sarcasm_level = 'high' WHERE user_id = p_user_id;
    END IF;
END //
DELIMITER ;