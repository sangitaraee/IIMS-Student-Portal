<?php
session_start();

$page_title = "Home";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/partial/header.php";
?>

<!-- Hero Section -->
<div class="hero-section position-relative overflow-hidden">
    <!-- Background Elements -->
    <div class="position-absolute top-0 start-0 w-100 h-100">
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);"></div>
        <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10">
            <div class="position-absolute" style="top: 10%; left: 10%; width: 200px; height: 200px; background: white; border-radius: 50%; transform: translate(-50%, -50%);"></div>
            <div class="position-absolute" style="top: 80%; right: 15%; width: 150px; height: 150px; background: white; border-radius: 50%; transform: translate(50%, 50%);"></div>
            <div class="position-absolute" style="top: 50%; right: 5%; width: 100px; height: 100px; background: white; border-radius: 50%; transform: translate(50%, -50%);"></div>
        </div>
    </div>
    
    <div class="container position-relative py-5">
        <div class="row align-items-center min-vh-75">
            <div class="col-lg-6">
                <div class="hero-content text-white animate-fade-in-up">
                    <div class="badge bg-white bg-opacity-20 text-white px-3 py-2 rounded-pill mb-3">
                        <i class="bi bi-star-fill me-1"></i>Welcome Back
                    </div>
                    <h1 class="display-3 fw-bold mb-4 lh-sm">
                        Your Academic Journey
                        <span class="d-block text-warning">Starts Here</span>
                    </h1>
                    <p class="lead mb-4 opacity-90 fs-5">
                        Experience a modern student portal designed to enhance your learning. 
                        Access courses, manage your profile, and stay connected with real-time updates.
                    </p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-visual text-center animate-fade-in-up" style="animation-delay: 0.3s;">
                    <div class="position-relative d-inline-block">
                        <!-- Main Icon with Glow Effect -->
                        <div class="position-relative">
                            <i class="bi bi-mortarboard-fill display-1 text-white opacity-90"></i>
                            <div class="position-absolute top-50 start-50 translate-middle w-100 h-100 bg-warning opacity-20 rounded-circle" style="transform: translate(-50%, -50%) scale(1.5); filter: blur(20px);"></div>
                        </div>
                        
                        <!-- Floating Elements -->
                        <div class="position-absolute top-0 start-0 w-100 h-100">
                            <div class="position-absolute bg-white bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center" style="top: 20%; right: 10%; width: 60px; height: 60px; animation: float 3s ease-in-out infinite;">
                                <i class="bi bi-book-fill text-white fs-4"></i>
                            </div>
                            <div class="position-absolute bg-white bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center" style="bottom: 30%; left: 5%; width: 50px; height: 50px; animation: float 3s ease-in-out infinite 1s;">
                                <i class="bi bi-person-fill text-white fs-5"></i>
                            </div>
                            <div class="position-absolute bg-white bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center" style="top: 60%; right: 5%; width: 40px; height: 40px; animation: float 3s ease-in-out infinite 2s;">
                                <i class="bi bi-award-fill text-white fs-6"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Wave Separator -->
    <div class="position-absolute bottom-0 start-0 w-100">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" class="w-100">
            <path fill="#f8fafc" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
</div>

<style>
.hero-section {
    min-height: 75vh;
    display: flex;
    align-items: center;
}

.min-vh-75 {
    min-height: 75vh;
}

@keyframes float {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-10px);
    }
}

.hero-content h1 {
    text-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.hero-visual {
    position: relative;
    z-index: 2;
}

.badge {
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}
</style>

<?php require_once(__DIR__ . "/partial/footer.php"); ?>