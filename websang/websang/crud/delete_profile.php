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

// First, get the current profile photo to delete the file
$result = $crud->Get(
    "SELECT profile_photo FROM students WHERE id = ?",
    [$user_id]
);

if (count($result) > 0) {
    $profile_photo = $result[0]['profile_photo'];
    
    // Delete the profile photo file if it exists
    if ($profile_photo && file_exists('../uploads/' . $profile_photo)) {
        unlink('../uploads/' . $profile_photo);
    }
}

// Delete the student record
$delete_query = "DELETE FROM students WHERE id = ?";
if ($crud->Delete($delete_query, [$user_id])) {
    // Destroy session and redirect to login
    session_destroy();
    header("Location: ../auth/login.php?message=profile_deleted");
    exit();
} else {
    die("Error deleting profile.");
}
?> 