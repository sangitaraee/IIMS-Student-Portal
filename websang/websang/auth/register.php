<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$page_title = "Register";

require_once "../crud/crud.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once '../crud/Database.php';

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $db = new Database();
        $crud = new Crud($db);
        $sql = "SELECT id FROM students WHERE email = ?";
        $count = $crud->countRows($sql, [$email]);
        if ($count > 0) {
            $error = "This email is already registered.";
        } else {
            $sql = "INSERT INTO students (full_name, email, password) VALUES (?, ?, ?)";
            $hashed_password = sha1(md5($password));
            $returnId = $crud->Create($sql, [$full_name, $email, $hashed_password]);
            if ($returnId) {
                header("Location: login.php?message=registration_success");
                exit();
            } else {
                $error = "Something went wrong. Please try again later.";
            }
        }
    }
}

require_once '../partial/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg border-0 animate-fade-in-up">
                <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);">
                    <div class="mb-3">
                        <i class="bi bi-person-plus display-4"></i>
                    </div>
                    <h3 class="mb-0 fw-bold">Create Account</h3>
                    <p class="mb-0 mt-2 opacity-90">Join our student community</p>
                </div>
                <div class="card-body p-4">
                    <form action="<?= $_SERVER['PHP_SELF']; ?>" method="POST">
                        <div class="mb-4">
                            <label for="full_name" class="form-label fw-medium">
                                <i class="bi bi-person me-1 text-primary"></i>Full Name
                            </label>
                            <input type="text" class="form-control form-control-lg" id="full_name" name="full_name" 
                                   placeholder="Enter your full name" autocomplete="off" required>
                        </div>
                        <div class="mb-4">
                            <label for="email" class="form-label fw-medium">
                                <i class="bi bi-envelope me-1 text-primary"></i>Email Address
                            </label>
                            <input type="email" class="form-control form-control-lg" id="email" name="email" 
                                   placeholder="Enter your email" required>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label fw-medium">
                                <i class="bi bi-lock me-1 text-primary"></i>Password
                            </label>
                            <input type="password" class="form-control form-control-lg" id="password" name="password" 
                                   placeholder="Create a password" required>
                        </div>
                        <div class="mb-4">
                            <label for="confirm_password" class="form-label fw-medium">
                                <i class="bi bi-shield-lock me-1 text-primary"></i>Confirm Password
                            </label>
                            <input type="password" class="form-control form-control-lg" id="confirm_password" name="confirm_password" 
                                   placeholder="Confirm your password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 mb-4">
                            <i class="bi bi-person-plus me-2"></i>Create Account
                        </button>
                    </form>
                    
                    <div class="text-center">
                        <p class="mb-0 text-muted">
                            Already have an account? 
                            <a href="login.php" class="text-decoration-none fw-bold text-primary">Login here</a>
                        </p>
                    </div>
                </div>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show mt-3 animate-fade-in-up" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?= $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../partial/footer.php'; ?>

