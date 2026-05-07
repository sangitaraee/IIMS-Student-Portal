<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$page_title = "Dashboard";

require '../crud/Database.php';
require '../crud/Crud.php';

$user_id = $_SESSION['user_id'];

$db = new Database();
$crud = new Crud($db);

// Fetch student data
$result = $crud->Get(
    "SELECT full_name, email, phone, course, profile_photo FROM students WHERE id = ?",
    [$user_id]
);

if (count($result) > 0) {
    $student = $result[0];
    $full_name = $student['full_name'];
    $email = $student['email'];
    $phone = $student['phone'];
    $course = $student['course'];
    $profile_photo = $student['profile_photo'];
} else {
    die("User not found.");
}

require_once '../partial/header.php';
?>

<!-- Page Header -->
<div class="bg-light py-4 animate-fade-in-up">
    <div class="container">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="h3 mb-0 fw-bold">
                    <i class="bi bi-speedometer2 me-2 text-primary"></i>Student Dashboard
                </h1>
                <p class="text-muted mb-0">Manage your profile and academic information</p>
            </div>
            <div class="col-auto">
                <a href="../index.php" class="btn btn-outline-primary">
                    <i class="bi bi-house-door me-1"></i>Back to Home
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="container my-5">
    <div class="row g-4">
          <!-- Details Card -->
          <div class="col-lg-8">
            <!-- Student Details View (Default) -->
            <div id="details-view" class="card border-0 shadow-sm animate-fade-in-up" style="animation-delay: 0.2s;">
                <div class="card-header text-white py-3" style="background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-info-circle me-2"></i>Student Information
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-4 bg-light rounded-3 border-start border-4 border-primary">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, var(--primary-light) 0%, #c7d2fe 100%);">
                                    <i class="bi bi-person-fill text-primary fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block fw-medium">Full Name</small>
                                    <strong class="fs-6"><?php echo htmlspecialchars($full_name); ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-4 bg-light rounded-3 border-start border-4 border-success">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);">
                                    <i class="bi bi-envelope-fill text-success fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block fw-medium">Email Address</small>
                                    <strong class="fs-6"><?php echo htmlspecialchars($email); ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-4 bg-light rounded-3 border-start border-4 border-warning">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);">
                                    <i class="bi bi-telephone-fill text-warning fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block fw-medium">Phone Number</small>
                                    <strong class="fs-6"><?php echo htmlspecialchars($phone) ?: 'Not provided'; ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-4 bg-light rounded-3 border-start border-4 border-info">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #cffafe 0%, #a5f3fc 100%);">
                                    <i class="bi bi-book-fill text-info fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block fw-medium">Course</small>
                                    <strong class="fs-6"><?php echo htmlspecialchars($course) ?: 'Not provided'; ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Update Form (Hidden by default) -->
            <div id="update-form" class="card border-0 shadow-sm animate-fade-in-up" style="display: none;">
                <div class="card-header text-dark py-3" style="background: linear-gradient(135deg, var(--warning-color) 0%, #d97706 100%);">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-pencil-square me-2"></i>Update Profile
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="../crud/update_profile.php" method="POST" enctype="multipart/form-data">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    <i class="bi bi-person me-1 text-primary"></i>Full Name
                                </label>
                                <input type="text" name="full_name" class="form-control form-control-lg" 
                                       value="<?php echo htmlspecialchars($full_name); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    <i class="bi bi-envelope me-1 text-primary"></i>Email Address
                                </label>
                                <input type="email" name="email" class="form-control form-control-lg" 
                                       value="<?php echo htmlspecialchars($email); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    <i class="bi bi-telephone me-1 text-primary"></i>Phone Number
                                </label>
                                <input type="text" name="phone" class="form-control form-control-lg" 
                                       value="<?php echo htmlspecialchars($phone); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">
                                    <i class="bi bi-book me-1 text-primary"></i>Course
                                </label>
                                <input type="text" name="course" class="form-control form-control-lg" 
                                       value="<?php echo htmlspecialchars($course); ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium">
                                    <i class="bi bi-camera me-1 text-primary"></i>Update Profile Photo
                                </label>
                                <input type="file" name="profile_photo" class="form-control form-control-lg" accept="image/*">
                                <small class="text-muted">Accepted formats: JPG, PNG, GIF (Max 5MB)</small>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-3 mt-4">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-save me-2"></i>Save Changes
                            </button>
                            <button type="button" class="btn btn-secondary btn-lg" onclick="showDetails()">
                                <i class="bi bi-x me-2"></i>Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Profile Card -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100 animate-fade-in-up" style="animation-delay: 0.1s;">
                <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-person-circle me-2"></i>Profile Information
                    </h5>
                </div>
                <div class="card-body text-center p-4">
                    <div class="mb-4">
                        <div class="position-relative d-inline-block">
                            <img src="<?php echo $profile_photo ? '../uploads/' . htmlspecialchars($profile_photo) : 'https://via.placeholder.com/200x200?text=No+Photo'; ?>"
                                 class="rounded-circle img-fluid mb-3 shadow-sm" style="width: 150px; height: 150px; object-fit: cover;" 
                                 alt="Profile Photo">
                            <div class="position-absolute bottom-0 end-0 bg-success rounded-circle p-2 border border-white">
                                <i class="bi bi-check-circle-fill text-white"></i>
                            </div>
                        </div>
                        <h4 class="mb-1 fw-bold"><?php echo htmlspecialchars($full_name); ?></h4>
                        <p class="text-muted mb-0"><?php echo htmlspecialchars($email); ?></p>
                    </div>
                    
                    <div class="d-grid gap-3">
                        <button type="button" class="btn btn-primary" onclick="showUpdateForm()">
                            <i class="bi bi-pencil me-2"></i>Update Profile
                        </button>
                        <button type="button" class="btn btn-outline-danger" onclick="deleteProfile()">
                            <i class="bi bi-trash me-2"></i>Delete Profile
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    function showUpdateForm() {
        document.getElementById('details-view').style.display = 'none';
        document.getElementById('update-form').style.display = 'block';
        document.getElementById('update-form').classList.add('animate-fade-in-up');
    }

    function showDetails() {
        document.getElementById('update-form').style.display = 'none';
        document.getElementById('details-view').style.display = 'block';
        document.getElementById('details-view').classList.add('animate-fade-in-up');
    }

    function deleteProfile() {
        if (confirm('Are you sure you want to delete your profile? This action cannot be undone.')) {
            window.location.href = '../crud/delete_profile.php';
        }
    }
</script>

<?php require_once '../partial/footer.php'; ?>