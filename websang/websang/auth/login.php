<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

$page_title = "Login";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once '../crud/Database.php';
    require_once '../crud/crud.php';
    $email = $_POST['email'];
    $password = $_POST['password'];

    $db = new Database();
    $crud = new Crud($db);

    $sql = "SELECT * FROM students WHERE email = ? AND password = ?";
    $hashed_password = sha1(md5($password));

    $result = $crud->Get($sql, [$email, $hashed_password]);
    if (!empty($result) && count($result) === 1) {
        $user = $result[0];
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: ../index.php");
        exit();
    } else {
        $_SESSION['error'] = "Invalid Credentials.";
    }
}

require_once '../partial/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0 animate-fade-in-up">
                <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);">
                    <div class="mb-3">
                        <i class="bi bi-mortarboard-fill display-4"></i>
                    </div>
                    <h3 class="mb-0 fw-bold">Welcome Back</h3>
                    <p class="mb-0 mt-2 opacity-90">Sign in to your account</p>
                </div>
                <div class="card-body p-4">
                    <form action="<?= $_SERVER['PHP_SELF']; ?>" method="POST">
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
                                   placeholder="Enter your password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 mb-4">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                        </button>
                    </form>
                    
                    <div class="text-center">
                        <p class="mb-0 text-muted">
                            Don't have an account? 
                            <a href="register.php" class="text-decoration-none fw-bold text-primary">Register here</a>
                        </p>
                    </div>
                </div>
            </div>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show mt-3 animate-fade-in-up" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?= $_SESSION['error']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
            
            <?php if (isset($_GET['message']) && $_GET['message'] === 'profile_deleted'): ?>
                <div class="alert alert-info alert-dismissible fade show mt-3 animate-fade-in-up" role="alert">
                    <i class="bi bi-info-circle me-2"></i>
                    Your profile has been successfully deleted.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['message']) && $_GET['message'] === 'registration_success'): ?>
                <div class="alert alert-success alert-dismissible fade show mt-3 animate-fade-in-up" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    Registration successful! Please login with your credentials.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../partial/footer.php'; ?>


