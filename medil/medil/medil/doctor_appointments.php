<?php
session_start();
include("config.php");

if (!isset($_SESSION['customer_login_user'])) {
    header("Location: login.php");
    exit;
}

$doctor_email = $_SESSION['customer_login_user'];

// Step 1: Get doctor's name from email
$query = "SELECT dr_name FROM drmst WHERE email = ?";
$stmt = $mysqli->prepare($query);
if (!$stmt) {
    die("Prepare failed (drmst): " . $mysqli->error);
}
$stmt->bind_param("s", $doctor_email);
$stmt->execute();
$result = $stmt->get_result();
$doctorData = $result->fetch_assoc();

if (!$doctorData) {
    echo "<h3>Doctor not found in database.</h3>";
    exit;
}

$doctor_name = $doctorData['dr_name'];

// Step 2: Fetch appointments
$query = "SELECT * FROM schdbk WHERE dr_name = ?";
$stmt = $mysqli->prepare($query);
if (!$stmt) {
    die("Prepare failed (schdbk): " . $mysqli->error);
}
$stmt->bind_param("s", $doctor_name);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Appointments</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: url('/medil/medil/assets/img/register5.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .appointment-container {
            margin-top: 100px;
            background-color: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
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

<!-- Appointment Table -->
<div class="container appointment-container">
    <h2 class="text-center mb-4">Appointments for Dr. <?php echo htmlspecialchars($doctor_name); ?></h2>
    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered bg-white shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>Patient Name</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Health Record</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['usr_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['schd_date']); ?></td>
                    <td><?php echo htmlspecialchars($row['schd_time']); ?></td>
                    <td>
                        <a href="view_health_record.php?patient=<?php echo urlencode($row['usr_name']); ?>" class="btn btn-info btn-sm">
                            <i class="fas fa-notes-medical me-1"></i>View Health Record
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Exit Button -->
        <div class="text-center mt-4">
            <a href="process.php" class="btn btn-danger">
                <i class="fas fa-sign-out-alt me-2"></i>Exit
            </a>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center">No appointments found.</div>
        <div class="text-center mt-4">
            <a href="process.php" class="btn btn-danger">
                <i class="fas fa-sign-out-alt me-2"></i>Exit
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
