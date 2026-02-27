<?php
session_start();
if (!isset($_SESSION['customer_login_user'])) {
    header("Location: login.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vacsn";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$customer_user = htmlspecialchars($_SESSION['customer_login_user']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Patient Health Record</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    
    <!-- Bootstrap 5 CSS & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

    <style>
        body {
            background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 70px;
        }
        .card {
            max-width: 600px;
            margin: 2rem auto;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        h2 {
            font-weight: 700;
            color: #0d6efd;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .label-title {
            font-weight: 600;
            color: #444;
        }
        .value {
            font-size: 1.1rem;
            color: #222;
        }
        .no-record {
            color: #dc3545;
            font-weight: 600;
            text-align: center;
            margin: 3rem 0;
        }
        .btn-back {
            display: block;
            max-width: 200px;
            margin: 1rem auto 2rem;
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
            <ul class="navbar-nav align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="/medil/medil/index.php">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle fa-lg"></i> <?php echo $customer_user; ?>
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

<div class="container">
    <div class="card p-4">
        <?php
        if (isset($_GET['patient'])) {
            $patient_user = mysqli_real_escape_string($conn, $_GET['patient']);

            $query = "SELECT * FROM health_records WHERE user_name='$patient_user'";
            $result = mysqli_query($conn, $query);

            if ($row = mysqli_fetch_assoc($result)) {
                echo "<h2><i class='fas fa-notes-medical me-2'></i>Health Record for <span class='text-primary'>" . htmlspecialchars($patient_user) . "</span></h2>";
                echo "<p><span class='label-title'>Previous Diseases:</span><br><span class='value'>" . htmlspecialchars($row['disease']) . "</span></p>";
                echo "<p><span class='label-title'>Blood Pressure:</span><br><span class='value'>" . htmlspecialchars($row['bp']) . "</span></p>";
                echo "<p><span class='label-title'>Sugar Level:</span><br><span class='value'>" . htmlspecialchars($row['sugar']) . "</span></p>";
                echo "<p><span class='label-title'>Other Details:</span><br><span class='value'>" . nl2br(htmlspecialchars($row['other_details'])) . "</span></p>";
            } else {
                echo "<p class='no-record'><i class='fas fa-exclamation-triangle me-1'></i>No health record found for <strong>" . htmlspecialchars($patient_user) . "</strong>.</p>";
            }
        } else {
            echo "<p class='no-record'><i class='fas fa-info-circle me-1'></i>No patient selected.</p>";
        }
        ?>
        <a href="/medil/medil/process.php" class="btn btn-outline-primary btn-back">
            <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
