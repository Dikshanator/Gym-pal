<?php
session_start();
include 'db.php';



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $message = '';
    if (empty($username) || empty($password)) {
        $message = "All fields are required.";
    } elseif (!$username) {
        $message = "Invalid username.";
    } elseif (!$password) {
        $message = "Invalid password.";
    } else {
        
        $stmt = $conn->prepare("SELECT username, password FROM users WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username,$password);
        $stmt->execute();
        $result = $stmt->get_result();
        header("Location: home.html"); 
        exit();
               

    }
    $stmt->close();
    
}
   