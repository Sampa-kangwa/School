<?php
require_once "config.php";

if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $school_id = isset($_POST['school_id']) ? $_POST['school_id'] : null;
    
    $database = new Database();
    $db = $database->getConnection();
    
    // Check for superadmin
    if ($username == 'superadmin' && $password == '232700') {
        $_SESSION['user'] = [
            'id' => 0,
            'username' => 'superadmin',
            'role' => 'superadmin',
            'email' => 'superadmin@education.gov.zm'
        ];
        header("Location: index.php");
        exit;
    }
    
    // Check for regular users
    if ($school_id) {
        $stmt = $db->prepare("SELECT u.*, s.name as school_name, s.location as school_location FROM users u LEFT JOIN schools s ON u.school_id = s.id WHERE u.username = ? AND u.password = ? AND u.school_id = ?");
        $stmt->execute([$username, $password, $school_id]);
    } else {
        $stmt = $db->prepare("SELECT u.*, s.name as school_name, s.location as school_location FROM users u LEFT JOIN schools s ON u.school_id = s.id WHERE u.username = ? AND u.password = ?");
        $stmt->execute([$username, $password]);
    }
    
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        $_SESSION['user'] = $user;
        $_SESSION['school'] = [
            'id' => $user['school_id'],
            'name' => $user['school_name'],
            'location' => $user['school_location']
        ];
        header("Location: index.php");
    } else {
        $_SESSION['error'] = "Invalid username, password, or school";
        header("Location: index.php");
    }
}
?>
