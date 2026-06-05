<?php
include 'config.php';

header('Content-Type: application/json');

// Get weekly history
$user_id = 1; // Default user

// First, update today's history
$today = date("Y-m-d");
$result = $conn->query("
    SELECT SUM(calories) as total 
    FROM foods 
    WHERE user_id = $user_id AND DATE(date_added) = '$today'
");
$total_calories = $result->fetch_assoc()['total'] ?? 0;

$result = $conn->query("SELECT calorie_goal FROM users WHERE id = $user_id");
$goal = $result->fetch_assoc()['calorie_goal'] ?? 2000;

// Check if today's record already exists
$result = $conn->query("SELECT id FROM daily_history WHERE user_id = $user_id AND date = '$today'");
if ($result->num_rows > 0) {
    $conn->query("UPDATE daily_history SET total_calories = $total_calories, goal = $goal 
                  WHERE user_id = $user_id AND date = '$today'");
} else {
    $conn->query("INSERT INTO daily_history (user_id, date, total_calories, goal) 
                  VALUES ($user_id, '$today', $total_calories, $goal)");
}

// Get last 7 days of history
$result = $conn->query("
    SELECT date, total_calories, goal 
    FROM daily_history 
    WHERE user_id = $user_id 
    ORDER BY date DESC 
    LIMIT 7
");

if ($result) {
    $history = [];
    while ($row = $result->fetch_assoc()) {
        $history[] = $row;
    }
    
    echo json_encode(["success" => true, "history" => $history]);
} else {
    echo json_encode(["success" => false, "message" => "Error retrieving history: " . $conn->error]);
}

$conn->close();
?>