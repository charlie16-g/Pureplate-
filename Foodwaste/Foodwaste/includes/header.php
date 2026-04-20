<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Waste Management System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/Foodwaste/assets/css/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/Foodwaste/index.php"><i class="fa-solid fa-leaf"></i> Pureplate</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="/Foodwaste/index.php"><i
                                class="fa-solid fa-house"></i> Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/Foodwaste/about.php"><i
                                class="fa-solid fa-circle-info"></i> About</a></li>
                    <li class="nav-item"><a class="nav-link" href="/Foodwaste/contact.php"><i
                                class="fa-solid fa-envelope"></i> Contact</a></li>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['user_role'] == 'admin'): ?>
                            <li class="nav-item"><a class="nav-link" href="/Foodwaste/admin/dashboard.php">Dashboard</a></li>
                        <?php elseif ($_SESSION['user_role'] == 'restaurant'): ?>
                            <li class="nav-item"><a class="nav-link" href="/Foodwaste/restaurant/dashboard.php">Dashboard</a>
                            </li>
                        <?php elseif ($_SESSION['user_role'] == 'ngo'): ?>
                            <li class="nav-item"><a class="nav-link" href="/Foodwaste/ngo/dashboard.php">Dashboard</a></li>
                        <?php endif; ?>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown">
                                <i class="fa-regular fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="/Foodwaste/logout.php"><i
                                            class="fa-solid fa-sign-out-alt"></i> Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="/Foodwaste/login.php"><i
                                    class="fa-solid fa-right-to-bracket"></i> Login</a></li>
                        <li class="nav-item"><a class="btn btn-primary-custom ms-2" href="/Foodwaste/register.php"><i
                                    class="fa-solid fa-user-plus"></i> Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <main>