 <?php
include 'config.php';

header('Content-Type: application/json');

// Check if we're getting the goal instead of foods
if (isset($_GET['action']) && $_GET['action'] == 'get_goal') {
    $user_id = 1; // Default user
    $result = $conn->query("SELECT calorie_goal FROM users WHERE id = $user_id");
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode(["success" => true, "goal" => $row['calorie_goal']]);
    } else {
        echo json_encode(["success" => false, "message" => "User not found"]);
    }
    
    $conn->close();
    exit();
}

// Get today's foods
$user_id = 1; // Default user
$today = date("Y-m-d");

$result = $conn->query("
    SELECT id, food_name, portion_size, calories, date_added 
    FROM foods 
    WHERE user_id = $user_id AND DATE(date_added) = '$today' 
    ORDER BY date_added DESC
");

if ($result) {
    $foods = [];
    while ($row = $result->fetch_assoc()) {
        $foods[] = $row;
    }
    
    echo json_encode(["success" => true, "foods" => $foods]);
} else {
    echo json_encode(["success" => false, "message" => "Error retrieving foods: " . $conn->error]);
}

$conn->close();
?>