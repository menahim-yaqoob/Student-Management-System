<?php
function registerUser($username, $email, $password) {
    global $db;
    
    // Check if user already exists
    $check_sql = "SELECT id FROM users WHERE email = ? OR username = ?";
    $check_result = $db->query($check_sql, [$email, $username]);
    
    if ($check_result && $check_result->num_rows > 0) {
        return false;
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new user
    $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
    $result = $db->query($sql, [$username, $email, $hashed_password]);
    
    return $result ? true : false;
}

function loginUser($email, $password) {
    global $db;
    
    $sql = "SELECT * FROM users WHERE email = ? OR username = ?";
    $result = $db->query($sql, [$email, $email]);
    
    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            return $user;
        }
    }
    
    return false;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: auth.php');
        exit();
    }
}

function logout() {
    session_destroy();
    header('Location: auth.php');
    exit();
}
?>