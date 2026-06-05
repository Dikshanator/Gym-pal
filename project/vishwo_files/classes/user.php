<?php
class User {
    private $conn;
    private $table = 'users';

    public $id;
    public $fullname;
    public $email;
    public $username;
    public $password;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Register new user
    public function register() {
        $query = "INSERT INTO " . $this->table . " 
                  SET fullname=:fullname, email=:email, username=:username, password=:password";
        
        try {
            $stmt = $this->conn->prepare($query);
            
            // Clean data
            $this->fullname = htmlspecialchars(strip_tags($this->fullname));
            $this->email = htmlspecialchars(strip_tags($this->email));
            $this->username = htmlspecialchars(strip_tags($this->username));
            $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);
            
            // Bind data
            $stmt->bindParam(":fullname", $this->fullname);
            $stmt->bindParam(":email", $this->email);
            $stmt->bindParam(":username", $this->username);
            $stmt->bindParam(":password", $hashed_password);
            
            // Execute query
            if($stmt->execute()) {
                return true;
            } else {
                return false;
            }
            
        } catch(PDOException $e) {
            error_log("Registration error: " . $e->getMessage());
            return false;
        }
    }

    // Login user
    public function login() {
        $query = "SELECT id, fullname, email, username, password FROM " . $this->table . " 
                  WHERE username = :username LIMIT 1";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":username", $this->username);
            $stmt->execute();
            
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if($row && password_verify($this->password, $row['password'])) {
                $this->id = $row['id'];
                $this->fullname = $row['fullname'];
                $this->email = $row['email'];
                return true;
            }
            return false;
            
        } catch(PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            return false;
        }
    }

    // Check if email exists
    public function emailExists() {
        $query = "SELECT id FROM " . $this->table . " WHERE email = :email LIMIT 1";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":email", $this->email);
            $stmt->execute();
            return $stmt->rowCount() > 0;
        } catch(PDOException $e) {
            error_log("Email check error: " . $e->getMessage());
            return false;
        }
    }

    // Check if username exists
    public function usernameExists() {
        $query = "SELECT id FROM " . $this->table . " WHERE username = :username LIMIT 1";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":username", $this->username);
            $stmt->execute();
            return $stmt->rowCount() > 0;
        } catch(PDOException $e) {
            error_log("Username check error: " . $e->getMessage());
            return false;
        }
    }
}
?>