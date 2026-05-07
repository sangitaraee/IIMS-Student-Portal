    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    
    <?php
    // Get the current script path to determine the correct relative paths
    $current_script = $_SERVER['SCRIPT_NAME'];
    $base_path = '';
    
    // Determine the base path based on the current script location
    if (strpos($current_script, '/auth/') !== false) {
        $base_path = '../';
    } elseif (strpos($current_script, '/dashboard/') !== false) {
        $base_path = '../';
    } elseif (strpos($current_script, '/crud/') !== false) {
        $base_path = '../';
    } else {
        $base_path = './';
    }
    ?>
    
    <footer class="bg-dark text-light py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-mortarboard-fill text-primary fs-1 me-3"></i>
                        <div>
                            <h5 class="mb-1 fw-bold text-white">Student Portal</h5>
                            <p class="mb-0 text-light opacity-75">Empowering students with modern technology</p>
                        </div>
                    </div>
                    <p class="text-light opacity-75">A comprehensive platform designed to enhance the academic experience of students through innovative digital solutions.</p>
                </div>
                <div class="col-lg-4">
                    <h6 class="fw-bold mb-3 text-white">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="<?php echo $base_path; ?>index.php" class="text-light text-decoration-none opacity-75 hover-opacity-100">
                                <i class="bi bi-chevron-right me-2"></i>Home
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo $base_path; ?>dashboard/dashboard.php" class="text-light text-decoration-none opacity-75 hover-opacity-100">
                                <i class="bi bi-chevron-right me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo $base_path; ?>auth/login.php" class="text-light text-decoration-none opacity-75 hover-opacity-100">
                                <i class="bi bi-chevron-right me-2"></i>Login
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo $base_path; ?>auth/register.php" class="text-light text-decoration-none opacity-75 hover-opacity-100">
                                <i class="bi bi-chevron-right me-2"></i>Register
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="fw-bold mb-3 text-white">Contact Information</h6>
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-geo-alt-fill text-primary me-2"></i>
                        <span class="text-light opacity-75">Kathmandu, Nepal</span>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-envelope-fill text-primary me-2"></i>
                        <span class="text-light opacity-75">info@iims.edu.np</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-telephone-fill text-primary me-2"></i>
                        <span class="text-light opacity-75">+977-1-4XXXXXX</span>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-twitter"></i>
                        </a>
                        <a href="#" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-linkedin"></i>
                        </a>
                        <a href="#" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
            <hr class="my-4 border-secondary">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-light opacity-75">
                        <strong class="text-white">&copy; <?php echo date('Y'); ?> Sangita Rai</strong> - All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0 text-light opacity-75">
                        <small>Designed with <i class="bi bi-heart-fill text-danger"></i> for students</small>
                    </p>
                </div>
            </div>
        </div>
    </footer>

<style>
.hover-opacity-100:hover {
    opacity: 1 !important;
    transition: opacity 0.3s ease;
}
</style>
</body>
</html>