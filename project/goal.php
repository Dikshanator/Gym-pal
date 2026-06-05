<?php
include 'config.php';

header('Content-Type: application/json');

$user_id = 1; // Default user
$calorie_goal = intval($_POST['calorie_goal']);

$stmt = $conn->prepare("UPDATE users SET calorie_goal = ? WHERE id = ?");
$stmt->bind_param("ii", $calorie_goal, $user_id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Goal updated successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Error updating goal: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>