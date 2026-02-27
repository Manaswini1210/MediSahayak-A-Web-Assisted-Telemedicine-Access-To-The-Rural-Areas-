<?php
session_start();
include("config.php");

if (!isset($_SESSION['asha_login_user'])) {
    header("Location: login.php");
    exit();
}

$userEmail = $_SESSION['asha_login_user'];
$query = "SELECT * FROM drmst WHERE email = ?";
$stmt = mysqli_prepare($mysqli, $query);
mysqli_stmt_bind_param($stmt, "s", $userEmail);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$userData = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Asha Worker Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: url('assets/img/register5.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .profile-card {
            max-width: 600px;
            margin: 120px auto;
            padding: 30px;
            border-radius: 15px;
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .avatar-circle {
            width: 80px;
            height: 80px;
            background-color: #0d6efd;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 10px;
        }
        .info-label {
            font-weight: bold;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">Medisahayak</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="/medil/medil/index.php">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle fa-lg"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/medil/medil/profilea.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="/medil/medil/change_passworda.php"><i class="fas fa-key me-2"></i>Change Password</a></li>
                        <li><a class="dropdown-item" href="/medil/medil/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Profile Card -->
<div class="profile-card text-center mt-5 pt-5">
    <div class="avatar-circle">
        <?php echo strtoupper(substr($userData['dr_name'] ?? 'A', 0, 1)); ?>
    </div>
    <h4 class="mb-0 fw-bold">
        <?php echo htmlspecialchars($userData['dr_name']); ?>
    </h4>
    <p class="text-muted small"><?php echo htmlspecialchars($userData['email']); ?></p>

    <hr>

    <div class="text-start">
        <p><span class="info-label">Type:</span> <?php echo htmlspecialchars($userData['type']); ?></p>
        <p><span class="info-label">Address:</span> <?php echo htmlspecialchars($userData['add1']); ?></p>
        <p><span class="info-label">City:</span> <?php echo htmlspecialchars($userData['city']); ?></p>
        <p><span class="info-label">Pincode:</span> <?php echo htmlspecialchars($userData['zip_code']); ?></p>
        <p><span class="info-label">State:</span> <?php echo htmlspecialchars($userData['state']); ?></p>
        <p><span class="info-label">Phone:</span> <?php echo htmlspecialchars($userData['mob_no']); ?></p>
    </div>

    <div class="mt-4">
        <a href="/medil/medil/asha_availability.php" class="btn btn-danger">Exit</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
