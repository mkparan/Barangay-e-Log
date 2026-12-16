<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/functions.php';
$brandColor = '#0033A0'; // GOV BLUE

// Detect current page for active nav highlighting
$currentPage = basename($_SERVER['PHP_SELF']);
$currentPath = $_SERVER['PHP_SELF'];
$isHome = ($currentPage === 'index.php' && strpos($currentPath, '/public/') !== false);
$isRegister = ($currentPage === 'register.php' && strpos($currentPath, '/public/') !== false);
$isLogin = ($currentPage === 'login.php' && strpos($currentPath, '/public/') !== false);
$isDashboard = ($currentPage === 'dashboard.php' && strpos($currentPath, '/public/') !== false);
$isAdminLogin = ($currentPage === 'login.php' && strpos($currentPath, '/admin/') !== false);
$isAdminDashboard = ($currentPage === 'index.php' && strpos($currentPath, '/admin/') !== false);
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
<meta charset="utf-8">
<title><?= $page_title ?? 'e-Log Barangay' ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- Favicon -->
<link rel="icon" type="image/png" sizes="32x32" href="<?= esc(public_url('favicon.php?size=32')) ?>">
<link rel="icon" type="image/png" sizes="16x16" href="<?= esc(public_url('favicon.php?size=16')) ?>">
<link rel="icon" type="image/png" sizes="48x48" href="<?= esc(public_url('favicon.php?size=48')) ?>">
<link rel="apple-touch-icon" sizes="180x180" href="<?= esc(public_url('favicon.php?size=180')) ?>">
<!-- Bootstrap 5 Local -->
<link href="<?= esc(public_url('assets/css/bootstrap.min.css')) ?>" rel="stylesheet">
<!-- Bootstrap Icons - CDN (for offline support, download bootstrap-icons font files and host locally) -->
<!-- To make Bootstrap Icons work offline, download from https://icons.getbootstrap.com/ and place font files in public/assets/fonts/bootstrap-icons/ -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<!-- Main Custom Stylesheet -->
<link href="<?= esc(public_url('assets/css/main.css')) ?>" rel="stylesheet">
<!-- CSS Variable (Dynamic from PHP) -->
<style>
  :root {
    --gov-blue: <?= $brandColor ?>;
  }
</style>
</head>
<body>

<?php if ($isHome): ?>
<!-- Splash Screen -->
<div id="splashScreen">
  <img src="<?= esc(public_url('assets/images/logo.png')) ?>" alt="Barangay Duangan Logo" class="splash-logo">
</div>
<?php endif; ?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary-custom mb-4">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="<?= esc(public_url('index.php')) ?>">
      <img src="<?= esc(public_url('assets/images/logo.png')) ?>" alt="Barangay Duangan Logo" class="me-2 navbar-logo">
      Barangay e-Log
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link <?= $isHome ? 'active fw-bold' : '' ?>" href="<?= esc(public_url('index.php')) ?>">Home</a></li>
        <li class="nav-item"><a class="nav-link <?= ($currentPage === 'about.php' && strpos($currentPath, '/public/') !== false) ? 'active fw-bold' : '' ?>" href="<?= esc(public_url('about.php')) ?>">About</a></li>
        <?php if (!empty($_SESSION['citizen'])): 
          // Get profile picture
          $citizenPic = null;
          if (!empty($_SESSION['citizen']['citizen_id'])) {
            if (!function_exists('db_connect')) {
              require_once __DIR__ . '/db.php';
            }
            $db = db_connect();
            $picStmt = $db->prepare("SELECT profile_picture FROM citizens WHERE citizen_id = ?");
            $picStmt->bind_param('i', $_SESSION['citizen']['citizen_id']);
            $picStmt->execute();
            $picResult = $picStmt->get_result();
            if ($picRow = $picResult->fetch_assoc()) {
              $citizenPic = $picRow['profile_picture'];
            }
          }
          $defaultPic = 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32"><circle cx="16" cy="16" r="16" fill="#dee2e6"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" font-size="18" fill="#6c757d">' . strtoupper(substr($_SESSION['citizen']['name'] ?? 'U', 0, 1)) . '</text></svg>');
        ?>
          <li class="nav-item"><a class="nav-link <?= $isDashboard ? 'active fw-bold' : '' ?>" href="<?= esc(public_url('dashboard.php')) ?>">Dashboard</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="citizenMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <img src="<?= $citizenPic ? esc(public_url($citizenPic)) : $defaultPic ?>" 
                   alt="Profile" 
                   class="rounded-circle me-2 profile-picture-nav">
              <span><?= esc($_SESSION['citizen']['name']) ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="citizenMenu">
              <li><a class="dropdown-item" href="<?= esc(public_url('create_appointment.php')) ?>"><i class="bi bi-calendar-plus me-2"></i>Create Appointment</a></li>
              <li><a class="dropdown-item" href="<?= esc(public_url('history.php')) ?>"><i class="bi bi-clock-history me-2"></i>History</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= esc(public_url('profile.php')) ?>"><i class="bi bi-person-circle me-2"></i>Profile</a></li>
              <li><a class="dropdown-item" href="<?= esc(public_url('logout.php')) ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
            </ul>
          </li>
        <?php elseif (!empty($_SESSION['user'])): 
          // Get profile picture
          $adminPic = null;
          if (!empty($_SESSION['user']['user_id'])) {
            if (!function_exists('db_connect')) {
              require_once __DIR__ . '/db.php';
            }
            $db = db_connect();
            $picStmt = $db->prepare("SELECT profile_picture FROM users WHERE user_id = ?");
            $picStmt->bind_param('i', $_SESSION['user']['user_id']);
            $picStmt->execute();
            $picResult = $picStmt->get_result();
            if ($picRow = $picResult->fetch_assoc()) {
              $adminPic = $picRow['profile_picture'];
            }
          }
          $defaultPic = 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32"><circle cx="16" cy="16" r="16" fill="#dee2e6"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" font-size="18" fill="#6c757d">' . strtoupper(substr($_SESSION['user']['full_name'] ?? 'U', 0, 1)) . '</text></svg>');
        ?>
          <li class="nav-item"><a class="nav-link <?= $isAdminDashboard ? 'active fw-bold' : '' ?>" href="<?= esc(admin_url('index.php')) ?>">Dashboard</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="adminMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <img src="<?= $adminPic ? esc(public_url($adminPic)) : $defaultPic ?>" 
                   alt="Profile" 
                   class="rounded-circle me-2 profile-picture-nav">
              <span><?= esc($_SESSION['user']['full_name']) ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminMenu">
              <li><a class="dropdown-item" href="<?= esc(admin_url('appointments.php')) ?>"><i class="bi bi-calendar-check me-2"></i>Manage Appointments</a></li>
              <li><a class="dropdown-item" href="<?= esc(admin_url('appointment_availability.php')) ?>"><i class="bi bi-calendar-event me-2"></i>Appointment Availability</a></li>
              <li><a class="dropdown-item" href="<?= esc(admin_url('announcements.php')) ?>"><i class="bi bi-megaphone me-2"></i>Citizen Announcements</a></li>
              <li><a class="dropdown-item" href="<?= esc(admin_url('citizens.php')) ?>"><i class="bi bi-people-fill me-2"></i>Manage Citizens</a></li>
              <?php if (!empty($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
              <li><a class="dropdown-item" href="<?= esc(admin_url('officials.php')) ?>"><i class="bi bi-people me-2"></i>Manage Officials</a></li>
              <?php endif; ?>
              <li><a class="dropdown-item" href="<?= esc(admin_url('check_in.php')) ?>"><i class="bi bi-clock-history me-2"></i>Official Check-In</a></li>
              <li><a class="dropdown-item" href="<?= esc(admin_url('history.php')) ?>"><i class="bi bi-journal-text me-2"></i>Appointment History</a></li>
              <li><a class="dropdown-item" href="<?= esc(admin_url('audit_logs.php')) ?>"><i class="bi bi-shield-lock me-2"></i>Audit Logs</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= esc(admin_url('profile.php')) ?>"><i class="bi bi-person-circle me-2"></i>Profile</a></li>
              <li><a class="dropdown-item" href="<?= esc(admin_url('logout.php')) ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link <?= $isRegister ? 'active fw-bold' : '' ?>" href="<?= esc(public_url('register.php')) ?>">Register</a></li>
          <li class="nav-item"><a class="nav-link <?= $isLogin ? 'active fw-bold' : '' ?>" href="<?= esc(public_url('login.php')) ?>">Login</a></li>
          <li class="nav-item"><a class="nav-link <?= $isAdminLogin ? 'active fw-bold' : '' ?>" href="<?= esc(admin_url('login.php')) ?>">Official / Admin Login</a></li>
        <?php endif; ?>
        <li class="nav-item ms-2">
          <button class="btn btn-sm btn-outline-light" type="button" id="themeToggle" title="Toggle dark mode">
            <i id="themeIcon" class="bi bi-moon-fill"></i>
          </button>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mb-5">
