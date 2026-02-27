<?php
session_start();
include('config.php');

if (!isset($_SESSION['customer_login_user'])) {
    header("Location: index.php");
    exit;
}

$doctorEmail = $_SESSION['customer_login_user'];
$message = "";

// Fetch feedback by doctor_email column instead of doctor_name
$sql = "SELECT * FROM doctor_feedback WHERE doctor_email = '$doctorEmail' ORDER BY submitted_at DESC";
$result = mysqli_query($mysqli, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Doctor Feedback</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Bootstrap CSS & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f0f2f5;
        }
        .container {
            margin-top: 100px;
        }
        .feedback-card {
            border-left: 5px solid #007bff;
            background: #fff;
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .feedback-card h5 {
            margin: 0;
            font-size: 18px;
        }
        .feedback-card p {
            margin-bottom: 5px;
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
                <li class="nav-item"><a class="nav-link" href="/medil/medil/index.php">Home</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle fa-lg"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/medil/medil/profiled.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="/medil/medil/change_passwordd.php"><i class="fas fa-key me-2"></i>Change Password</a></li>
                        <li><a class="dropdown-item" href="/medil/medil/feedback_form.php"><i class="fas fa-comment-dots me-2"></i>Feedback</a></li>
                        <li><a class="dropdown-item" href="/medil/medil/doctor_appointments.php"><i class="fas fa-calendar-check me-2"></i>Appointment</a></li>
                        <li><a class="dropdown-item" href="/medil/medil/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Feedback Display -->
<div class="container">
    <h2 class="mb-4 text-center">Patient Feedback</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="feedback-card">
                <h5>From: <?php echo htmlspecialchars($row['user_name']); ?></h5>
                <p><?php echo nl2br(htmlspecialchars($row['feedback'])); ?></p>
                <small class="text-muted">Submitted on <?php echo htmlspecialchars($row['submitted_at']); ?></small>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info text-center">No feedback available yet.</div>
    <?php endif; ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>