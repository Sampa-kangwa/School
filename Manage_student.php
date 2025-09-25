<?php
require_once "config.php";

if ($_POST) {
    // Handle student registration
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $grade = $_POST['grade'];
    $parent_name = $_POST['parent_name'];
    $parent_phone = $_POST['parent_phone'];
    $parent_email = $_POST['parent_email'];
    
    // Generate student ID
    $year = date('Y');
    $random_num = rand(1000, 9999);
    $student_id = "SCH-{$year}-{$random_num}";
    
    // Handle file upload
    $photo_data = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $photo_data = base64_encode(file_get_contents($_FILES['photo']['tmp_name']));
    }
    
    $database = new Database();
    $db = $database->getConnection();
    
    $stmt = $db->prepare("INSERT INTO students (student_id, name, dob, grade, parent_name, parent_phone, parent_email, photo, school_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$student_id, $name, $dob, $grade, $parent_name, $parent_phone, $parent_email, $photo_data, $_SESSION['school']['id']]);
    
    $_SESSION['student_id'] = $student_id;
    $_SESSION['student_name'] = $name;
    $_SESSION['student_grade'] = $grade;
    
    header("Location: index.php#student-section");
    exit;
}

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $database = new Database();
    $db = $database->getConnection();
    
    $stmt = $db->prepare("DELETE FROM students WHERE id = ? AND school_id = ?");
    $stmt->execute([$_GET['id'], $_SESSION['school']['id']]);
    
    echo json_encode(['success' => true]);
    exit;
}
?>
