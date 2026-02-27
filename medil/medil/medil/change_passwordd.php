<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vacsn";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$message = "";
$user_type = "";
$user_email = "";

// Identify logged-in user
if (isset($_SESSION['farmer_login_user'])) {
    $user_type = "farmer";
    $user_email = $_SESSION['farmer_login_user'];
    $table = "babmst";
    $id_field = "user_name";
    $password_field = "pass";
} elseif (isset($_SESSION['customer_login_user'])) {
    $user_type = "doctor";
    $user_email = $_SESSION['customer_login_user'];
    $table = "drmst";
    $id_field = "email";
    $password_field = "password";
} elseif (isset($_SESSION['asha_login_user'])) {
    $user_type = "asha";
    $user_email = $_SESSION['asha_login_user'];
    $table = "drmst";
    $id_field = "email";
    $password_field = "password";
} else {
    header("Location: index.php");
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current_password = $_POST["current_password"];
    $new_password = $_POST["new_password"];
    $confirm_password = $_POST["confirm_password"];

    if ($new_password !== $confirm_password) {
        $message = "New passwords do not match.";
    } else {
        $sql = "SELECT $password_field FROM $table WHERE $id_field = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $user_email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $stored_password = $row[$password_field];

            if ($current_password === $stored_password) {
                $update_sql = "UPDATE $table SET $password_field = ? WHERE $id_field = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("ss", $new_password, $user_email);

                if ($update_stmt->execute()) {
                    $message = "Password changed successfully.";
                    header("Location: itedtl.php");
                    exit;
                } else {
                    $message = "Error updating password.";
                }
            } else {
                $message = "Current password is incorrect.";
            }
        } else {
            $message = "User not found.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('/medil/medil/assets/img/reg1.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
        }
        .form-container {
            max-width: 400px;
            margin: 120px auto;
            padding: 30px;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }
        .message {
            text-align: center;
            color: red;
            margin-top: 15px;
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
                        <li><a class="dropdown-item" href="/medil/medil/profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="/medil/medil/change_password.php"><i class="fas fa-key me-2"></i>Change Password</a></li>
                        <li><a class="dropdown-item" href="/medil/medil/feedback_form.php"><i class="fas fa-comment-dots me-2"></i>Feedback</a></li>
                        <li><a class="dropdown-item" href="/medil/medil/doctor_appointments.php"><i class="fas fa-calendar-check me-2"></i>Appointment</a></li>
                        <li><a class="dropdown-item" href="/medil/medil/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Change Password Form -->
<div class="form-container">
    <h2 class="text-center">Change Password</h2>
    <form method="POST">
        <input type="password" name="current_password" class="form-control mb-3" placeholder="Current Password" required>
        <input type="password" name="new_password" class="form-control mb-3" placeholder="New Password" required>
        <input type="password" name="confirm_password" class="form-control mb-3" placeholder="Confirm New Password" required>
        <button type="submit" class="btn btn-success w-100 mb-2">Change Password</button>
        <a href="/medil/medil/process.php" class="btn btn-danger w-100">Exit</a>
    </form>
    <?php if (!empty($message)): ?>
        <p class="message"><?php echo $message; ?></p>
    <?php endif; ?>
</div>

</body>
</html>
