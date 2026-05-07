<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

require 'Database.php';
require 'Crud.php';

$user_id = $_SESSION['user_id'];

$db = new Database();
$crud = new Crud($db);

// Collect and sanitize inputs
$full_name = trim($_POST['full_name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$course = trim($_POST['course']);

// Validate required fields
if (empty($full_name) || empty($email)) {
    die("Full Name and Email are required.");
}

// Initialize profile_photo to NULL
$profile_photo_filename = null;

// Handle file upload if a file was submitted
if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
    $tmp_file = $_FILES['profile_photo']['tmp_name'];
    $original_name = basename($_FILES['profile_photo']['name']);
    $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($extension, $allowed_extensions)) {
        die("Invalid file type. Only JPG, PNG, and GIF allowed.");
    }

    // Generate unique file name
    $new_filename = uniqid('profile_', true) . '.' . $extension;

    // Create uploads directory if it doesn't exist
    if (!is_dir('../uploads')) {
        mkdir('../uploads', 0755, true);
    }

    // Move file
    if (!move_uploaded_file($tmp_file, '../uploads/' . $new_filename)) {
        die("Failed to upload file.");
    }

    // Set filename for DB
    $profile_photo_filename = $new_filename;
}

// Build query and params
if ($profile_photo_filename) {
    // Update WITH photo
    $query = "UPDATE students SET full_name = ?, email = ?, phone = ?, course = ?, profile_photo = ? WHERE id = ?";
    $params = [$full_name, $email, $phone, $course, $profile_photo_filename, $user_id];
} else {
    // Update WITHOUT photo
    $query = "UPDATE students SET full_name = ?, email = ?, phone = ?, course = ? WHERE id = ?";
    $params = [$full_name, $email, $phone, $course, $user_id];
}

// Execute update
if ($crud->Update($query, $params)) {
    header("Location: ../dashboard/dashboard.php");
    exit();
} else {
    die("Error updating profile.");
}
?>
