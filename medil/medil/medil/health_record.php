<?php
session_start();
if (!isset($_SESSION['farmer_login_user'])) {
    header("Location: login.php");
    exit;
}

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "vacsn";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user    = $_SESSION['farmer_login_user'];
    $disease = mysqli_real_escape_string($conn, $_POST['disease']);
    $bp      = mysqli_real_escape_string($conn, $_POST['bp']);
    $sugar   = mysqli_real_escape_string($conn, $_POST['sugar']);
    $other   = mysqli_real_escape_string($conn, $_POST['other']);

    $check = mysqli_query($conn, "SELECT 1 FROM health_records WHERE user_name='$user'");
    if (mysqli_num_rows($check) > 0) {
        $query = "UPDATE health_records 
                  SET disease='$disease', bp='$bp', sugar='$sugar', other_details='$other' 
                  WHERE user_name='$user'";
    } else {
        $query = "INSERT INTO health_records (user_name, disease, bp, sugar, other_details) 
                  VALUES ('$user', '$disease', '$bp', '$sugar', '$other')";
    }

    if (mysqli_query($conn, $query)) {
        $msg = "Health record saved successfully!";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Health Record</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(130deg, rgba(79,172,254,0.7) 0%, rgba(0,242,254,0.7) 100%), 
                        url('/medil/medil/assets/img/register5.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: "Segoe UI", sans-serif;
            padding-top: 100px;
        }
        .card {
            max-width: 500px;
            margin: auto;
            border: none;
            border-radius: 1rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            background-color: rgba(255, 255, 255, 0.95);
        }
        .form-control, textarea {
            border-radius: .5rem;
        }
        header {
            background-color: white;
            height: 80px;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .navbar-brand, .nav-link {
            color: #000000 !important;
            font-size: 1.2rem;
        }
        .nav-link:hover {
            color: #007bff !important;
        }
        .dropdown-menu a:hover {
            background-color: #f0f0f0;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<header>
    <nav class="navbar navbar-expand-lg navbar-light bg-white px-4">
        <a class="navbar-brand fw-bold" href="#">Medisahayak</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarMenu">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="/medil/medil/index.php">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle fa-lg"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/medil/medil/profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="/medil/medil/change_password.php"><i class="fas fa-key me-2"></i>Change Password</a></li>
                        <li><a class="dropdown-item" href="/medil/medil/health_record.php"><i class="fas fa-notes-medical me-2"></i>Health Record</a></li>
                        <li><a class="dropdown-item" href="/medil/medil/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>

<!-- Main Content -->
<div class="container">
    <div class="card p-4">
        <h3 class="text-center mb-3"><i class="fas fa-notes-medical me-2"></i>Health Record</h3>

        <?php if (!empty($msg)): ?>
            <div class="alert alert-info py-2 text-center"><?php echo htmlspecialchars($msg); ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Previous Diseases</label>
                <input type="text" name="disease" class="form-control" placeholder="e.g., Diabetes, Asthma" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Blood Pressure</label>
                <input type="text" name="bp" class="form-control" placeholder="e.g., 120/80 mmHg" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Sugar Level</label>
                <input type="text" name="sugar" class="form-control" placeholder="e.g., 95 mg/dL" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Other Details</label>
                <textarea name="other" class="form-control" rows="3" placeholder="Any allergies, medications, etc."></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-2">
                <i class="fas fa-save me-1"></i>Save Record
            </button>

            <a href="/medil/medil/itedtl.php" class="btn btn-secondary w-100">
                <i class="fas fa-sign-out-alt me-1"></i>Exit
            </a>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
