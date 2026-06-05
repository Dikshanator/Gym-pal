<?php
include 'config.php';

header('Content-Type: application/json');

// Handle different HTTP methods
$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'POST') {
    // Add new food
    $food_name = $_POST['food_name'];
    $portion_size = $_POST['portion_size'];
    $calories = intval($_POST['calories']);
    $user_id = 1; // Default user

    $stmt = $conn->prepare("INSERT INTO foods (user_id, food_name, portion_size, calories) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("issi", $user_id, $food_name, $portion_size, $calories);
    
    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Food added successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error adding food: " . $stmt->error]);
    }
    
    $stmt->close();
} elseif ($method == 'DELETE') {
    // Delete food
    parse_str(file_get_contents("php://input"), $delete_vars);
    $food_id = intval($delete_vars['food_id']);
    
    $stmt = $conn->prepare("DELETE FROM foods WHERE id = ?");
    $stmt->bind_param("i", $food_id);
    
    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Food deleted successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error deleting food: " . $stmt->error]);
    }
    
    $stmt->close();
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
}

$conn->close();
?>