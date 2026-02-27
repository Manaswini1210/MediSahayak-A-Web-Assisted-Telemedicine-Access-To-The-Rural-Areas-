<?php
session_start();
include("config.php"); // DB connection assumed here

// Redirect if not logged in
if (!isset($_SESSION['customer_login_user'])) {
    header("Location: login.php");
    exit();
}

// Get logged in user email
$email = $_SESSION['customer_login_user'];

// Fetch doctor info
$query = "SELECT * FROM drmst WHERE email = ?";
$stmt = mysqli_prepare($mysqli, $query);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$userData = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: url('assets/img/reg1.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .profile-card {
            max-width: 600px;
            margin: 100px auto;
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

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">Medisahayak</a>
        <div class="collapse navbar-collapse justify-content-end">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#"><i class="fas fa-user-circle fa-lg"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="change_passwordd.php"><i class="fas fa-key me-2"></i>Change Password</a></li>
                       <li><a class="dropdown-item" href="/medil/medil/feedback_form.php"><i class="fas fa-comment-dots me-2"></i>Feedback</a></li>
                        <li><a class="dropdown-item" href="/medil/medil/doctor_appointments.php"><i class="fas fa-calendar-check me-2"></i>Appointment</a></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="profile-card text-center">
    <div class="avatar-circle">
        <?php echo strtoupper(substr($userData['dr_name'], 0, 1)); ?>
    </div>
    <h4 class="mb-0 fw-bold"><?php echo htmlspecialchars($userData['dr_name']); ?></h4>
    <p class="text-muted small"><?php echo htmlspecialchars($userData['email']); ?></p>
    <hr>
    <div class="text-start">
        <p><span class="info-label">Phone:</span> <?php echo htmlspecialchars($userData['mob_no']); ?></p>
        <p><span class="info-label">Address:</span> <?php echo htmlspecialchars($userData['add1']); ?></p>
        <p><span class="info-label">City:</span> <?php echo htmlspecialchars($userData['city']); ?></p>
        <p><span class="info-label">Pincode:</span> <?php echo htmlspecialchars($userData['zip_code']); ?></p>
        <p><span class="info-label">State:</span> <?php echo htmlspecialchars($userData['state']); ?></p>
        <p><span class="info-label">Type:</span> <?php echo htmlspecialchars($userData['type']); ?></p>
    </div>
    <div class="mt-4">
        <a href="/medil/medil/process.php" class="btn btn-danger">Exit</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
