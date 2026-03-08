<?php
// Load local environment variables when available.
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $env = parse_ini_file($envFile, false, INI_SCANNER_RAW);
    if (is_array($env)) {
        foreach ($env as $key => $value) {
            $_ENV[$key] = $value;
            putenv($key . '=' . $value);
        }
    }
}

// Database connection configuration
class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        // Load environment variables
        $host = getenv('DB_HOST') ?: 'localhost';
        $dbname = getenv('DB_NAME') ?: 'bandaid_db';
        $username = getenv('DB_USER') ?: 'root';
        $password = getenv('DB_PASS') ?: '';
        
        try {
            $this->connection = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            throw new Exception("Database connection error. Please try again later.");
        }
    }
    
    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance->connection;
    }
    
    // Check if connection is active
    public function isConnected() {
        try {
            $this->connection->query('SELECT 1');
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }
    
    // Prevent cloning and serialization
    private function __clone() {}
    public function __wakeup() {
        throw new Exception("Cannot unserialize a singleton.");
    }
}

// Helper functions for common database operations
function getUserBySessionToken($token) {
    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT * FROM users WHERE session_token = ?");
    $stmt->execute([$token]);
    return $stmt->fetch();
}

function createNewUser($userId, $sessionToken) {
    $db = Database::getInstance();
    $stmt = $db->prepare("INSERT INTO users (user_id, session_token) VALUES (?, ?)");
    return $stmt->execute([$userId, $sessionToken]);
}

function logMoodEntry($userId, $moodType, $intensity, $userText, $isSerious = false) {
    $db = Database::getInstance();
    
    // Get AI response based on mood and sarcasm level
    $user = getUserById($userId);
    $sarcasmLevel = $user['sarcasm_level'] ?? 'high';
    
    // Get appropriate AI response template
    $stmt = $db->prepare("SELECT * FROM ai_response_templates WHERE mood_type = ?");
    $stmt->execute([$moodType]);
    $template = $stmt->fetch();
    
    $aiResponse = $sarcasmLevel === 'off' || $isSerious ? 
        $template['serious_response'] : $template['sarcastic_response'];
    
    // Update template usage count
    $db->prepare("UPDATE ai_response_templates SET usage_count = usage_count + 1 WHERE template_id = ?")
       ->execute([$template['template_id']]);
    
    // Generate a color if in vibrant mode
    $colorHex = $user['is_vibrant_mode'] ? generateVibrantColor() : null;
    
    // Insert mood entry
    $stmt = $db->prepare("
        INSERT INTO mood_entries 
        (user_id, mood_type, intensity, user_text, ai_response, color_hex, is_serious) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    
    return $stmt->execute([
        $userId, 
        $moodType, 
        $intensity, 
        $userText, 
        $aiResponse, 
        $colorHex,
        $isSerious
    ]);
}

function getAIResponse($moodType, $isSerious = false) {
    $db = Database::getInstance();
    
    $column = $isSerious ? 'serious_response' : 'sarcastic_response';
    $stmt = $db->prepare("SELECT $column FROM ai_response_templates WHERE mood_type = ?");
    $stmt->execute([$moodType]);
    
    return $stmt->fetchColumn() ?? "I'm here to listen. Would you like to talk more about this?";
}

function getUserById($userId) {
    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

function generateVibrantColor() {
    $hue = rand(0, 360);
    $saturation = 80 + rand(0, 20); // 80-100%
    $lightness = 50 + rand(0, 10); // 50-60%
    return "hsl($hue, $saturation%, $lightness%)";
}

function getEmergencyHelplines($country = null) {
    $db = Database::getInstance();
    
    if ($country) {
        $stmt = $db->prepare("SELECT * FROM emergency_helplines WHERE country = ? ORDER BY region");
        $stmt->execute([$country]);
    } else {
        $stmt = $db->prepare("SELECT * FROM emergency_helplines ORDER BY country, region");
        $stmt->execute();
    }
    
    return $stmt->fetchAll();
}

function logColorTherapySession($userId, $bubblesPopped, $timeSpent, $sessionMood) {
    $db = Database::getInstance();
    $stmt = $db->prepare("
        INSERT INTO color_therapy_sessions 
        (user_id, bubbles_popped, time_spent_seconds, session_mood) 
        VALUES (?, ?, ?, ?)
    ");
    return $stmt->execute([$userId, $bubblesPopped, $timeSpent, $sessionMood]);
}

function getUserPreferences($userId) {
    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT * FROM user_preferences WHERE user_id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

function updateUserPreferences($userId, $preferences) {
    $db = Database::getInstance();
    
    // Check if preferences exist
    $existing = getUserPreferences($userId);
    
    if ($existing) {
        // Update existing
        $stmt = $db->prepare("
            UPDATE user_preferences SET 
            preferred_name = ?,
            enable_dark_mode = ?,
            enable_sound_effects = ?,
            emergency_contact = ?
            WHERE user_id = ?
        ");
        return $stmt->execute([
            $preferences['preferred_name'],
            $preferences['enable_dark_mode'],
            $preferences['enable_sound_effects'],
            $preferences['emergency_contact'],
            $userId
        ]);
    } else {
        // Insert new
        $stmt = $db->prepare("
            INSERT INTO user_preferences 
            (user_id, preferred_name, enable_dark_mode, enable_sound_effects, emergency_contact) 
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $userId,
            $preferences['preferred_name'],
            $preferences['enable_dark_mode'],
            $preferences['enable_sound_effects'],
            $preferences['emergency_contact']
        ]);
    }
}

// Helper function to check database status
function checkDatabaseConnection() {
    try {
        $db = Database::getInstance();
        return $db->query('SELECT 1') !== false;
    } catch (Exception $e) {
        error_log("Database check failed: " . $e->getMessage());
        return false;
    }
}
?>ENV[$key] = $value;
            putenv($key . '=' . $value);
        }
    }
}
// Database connection configuration
class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        // Load environment variables
        $host = getenv('DB_HOST') ?: 'localhost';
        $dbname = getenv('DB_NAME') ?: 'bandaid_db';
        $username = getenv('DB_USER') ?: 'root';
        $password = getenv('DB_PASS') ?: '';
        
        try {
            $this->connection = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            throw new Exception("Database connection error. Please try again later.");
        }
    }
    
    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance->connection;
    }
    
    // Check if connection is active
    public function isConnected() {
        try {
            $this->connection->query('SELECT 1');
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }
    
    // Prevent cloning and serialization
    private function __clone() {}
    public function __wakeup() {
        throw new Exception("Cannot unserialize a singleton.");
    }
}

// Helper functions for common database operations
function getUserBySessionToken($token) {
    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT * FROM users WHERE session_token = ?");
    $stmt->execute([$token]);
    return $stmt->fetch();
}

function createNewUser($userId, $sessionToken) {
    $db = Database::getInstance();
    $stmt = $db->prepare("INSERT INTO users (user_id, session_token) VALUES (?, ?)");
    return $stmt->execute([$userId, $sessionToken]);
}

function logMoodEntry($userId, $moodType, $intensity, $userText, $isSerious = false) {
    $db = Database::getInstance();
    
    // Get AI response based on mood and sarcasm level
    $user = getUserById($userId);
    $sarcasmLevel = $user['sarcasm_level'] ?? 'high';
    
    // Get appropriate AI response template
    $stmt = $db->prepare("SELECT * FROM ai_response_templates WHERE mood_type = ?");
    $stmt->execute([$moodType]);
    $template = $stmt->fetch();
    
    $aiResponse = $sarcasmLevel === 'off' || $isSerious ? 
        $template['serious_response'] : $template['sarcastic_response'];
    
    // Update template usage count
    $db->prepare("UPDATE ai_response_templates SET usage_count = usage_count + 1 WHERE template_id = ?")
       ->execute([$template['template_id']]);
    
    // Generate a color if in vibrant mode
    $colorHex = $user['is_vibrant_mode'] ? generateVibrantColor() : null;
    
    // Insert mood entry
    $stmt = $db->prepare("
        INSERT INTO mood_entries 
        (user_id, mood_type, intensity, user_text, ai_response, color_hex, is_serious) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    
    return $stmt->execute([
        $userId, 
        $moodType, 
        $intensity, 
        $userText, 
        $aiResponse, 
        $colorHex,
        $isSerious
    ]);
}

function getAIResponse($moodType, $isSerious = false) {
    $db = Database::getInstance();
    
    $column = $isSerious ? 'serious_response' : 'sarcastic_response';
    $stmt = $db->prepare("SELECT $column FROM ai_response_templates WHERE mood_type = ?");
    $stmt->execute([$moodType]);
    
    return $stmt->fetchColumn() ?? "I'm here to listen. Would you like to talk more about this?";
}

function getUserById($userId) {
    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

function generateVibrantColor() {
    $hue = rand(0, 360);
    $saturation = 80 + rand(0, 20); // 80-100%
    $lightness = 50 + rand(0, 10); // 50-60%
    return "hsl($hue, $saturation%, $lightness%)";
}

function getEmergencyHelplines($country = null) {
    $db = Database::getInstance();
    
    if ($country) {
        $stmt = $db->prepare("SELECT * FROM emergency_helplines WHERE country = ? ORDER BY region");
        $stmt->execute([$country]);
    } else {
        $stmt = $db->prepare("SELECT * FROM emergency_helplines ORDER BY country, region");
        $stmt->execute();
    }
    
    return $stmt->fetchAll();
}

function logColorTherapySession($userId, $bubblesPopped, $timeSpent, $sessionMood) {
    $db = Database::getInstance();
    $stmt = $db->prepare("
        INSERT INTO color_therapy_sessions 
        (user_id, bubbles_popped, time_spent_seconds, session_mood) 
        VALUES (?, ?, ?, ?)
    ");
    return $stmt->execute([$userId, $bubblesPopped, $timeSpent, $sessionMood]);
}

function getUserPreferences($userId) {
    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT * FROM user_preferences WHERE user_id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

function updateUserPreferences($userId, $preferences) {
    $db = Database::getInstance();
    
    // Check if preferences exist
    $existing = getUserPreferences($userId);
    
    if ($existing) {
        // Update existing
        $stmt = $db->prepare("
            UPDATE user_preferences SET 
            preferred_name = ?,
            enable_dark_mode = ?,
            enable_sound_effects = ?,
            emergency_contact = ?
            WHERE user_id = ?
        ");
        return $stmt->execute([
            $preferences['preferred_name'],
            $preferences['enable_dark_mode'],
            $preferences['enable_sound_effects'],
            $preferences['emergency_contact'],
            $userId
        ]);
    } else {
        // Insert new
        $stmt = $db->prepare("
            INSERT INTO user_preferences 
            (user_id, preferred_name, enable_dark_mode, enable_sound_effects, emergency_contact) 
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $userId,
            $preferences['preferred_name'],
            $preferences['enable_dark_mode'],
            $preferences['enable_sound_effects'],
            $preferences['emergency_contact']
        ]);
    }
}

// Helper function to check database status
function checkDatabaseConnection() {
    try {
        $db = Database::getInstance();
        return $db->query('SELECT 1') !== false;
    } catch (Exception $e) {
        error_log("Database check failed: " . $e->getMessage());
        return false;
    }
}
?>
