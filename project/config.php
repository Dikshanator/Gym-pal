<?php
// Database configuration
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'your_username');
define('DB_PASSWORD', 'your_password');
define('DB_NAME', 'calorie_tracker');

// Create connection
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");

// Create tables if they don't exist
$sqlUserTable = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL,
    calorie_goal INT(6) DEFAULT 2000,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

$sqlFoodTable = "CREATE TABLE IF NOT EXISTS foods (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(6) UNSIGNED DEFAULT 1,
    food_name VARCHAR(50) NOT NULL,
    portion_size VARCHAR(50),
    calories INT(6),
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";

$sqlHistoryTable = "CREATE TABLE IF NOT EXISTS daily_history (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(6) UNSIGNED DEFAULT 1,
    date DATE NOT NULL,
    total_calories INT(6) DEFAULT 0,
    goal INT(6) DEFAULT 2000,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";

if ($conn->query($sqlUserTable) === FALSE || 
    $conn->query($sqlFoodTable) === FALSE ||
    $conn->query($sqlHistoryTable) === FALSE) {
    // Handle error if needed
}

// Create default user if not exists
$result = $conn->query("SELECT id FROM users WHERE id = 1");
if ($result->num_rows == 0) {
    $conn->query("INSERT INTO users (username) VALUES ('default_user')");
}

// Close connection (will be reopened in other files)
$conn->close();
?>