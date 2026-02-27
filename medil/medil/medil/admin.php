<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vacsn";
$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Add Doctor
if (isset($_POST['add_doctor'])) {
    $dr_name = $_POST['dr_name'];
    $specialty = $_POST['specialty'];
    $add1 = $_POST['add1'];
    $city = $_POST['city'];
    $mob_no = $_POST['mob_no'];
    $avl_st = $_POST['avl_st'];
    $bok_no = $_POST['bok_no'];

    $sql = "INSERT INTO drmst (dr_name, specialty, add1, city, mob_no, avl_st, bok_no) 
            VALUES ('$dr_name', '$specialty', '$add1', '$city', '$mob_no', '$avl_st', '$bok_no')";
    echo mysqli_query($conn, $sql)
        ? "<script>alert('Doctor added successfully');</script>"
        : "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
}

// Add Patient
if (isset($_POST['add_patient'])) {
    $user_name = $_POST['user_name'];
    $bab_name = $_POST['bab_name'];
    $add1 = $_POST['add1'];
    $city = $_POST['city'];
    $mob_no = $_POST['mob_no'];

    $sql = "INSERT INTO babmst (user_name, bab_name, add1, city, mob_no) 
            VALUES ('$user_name', '$bab_name', '$add1', '$city', '$mob_no')";
    echo mysqli_query($conn, $sql)
        ? "<script>alert('Patient added successfully');</script>"
        : "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Medilab</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom Styles -->
    <style>
        body {
            background-image: url('assets/img/register5.jpg');
            background-size: cover;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background-color: rgba(255, 255, 255, 0.8);
            z-index: 0;
        }

        .container {
            position: relative;
            z-index: 1;
        }

        .card {
            background-color: rgba(255, 255, 255, 0.9);
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            border-radius: 15px;
            margin-bottom: 2rem;
        }

        h2, h3 {
            font-weight: 600;
            color: #005c99;
        }

        .form-container, .report-container, .feedback-container {
            display: none;
        }

        .btn-primary {
            background-color: #17a2b8;
            border: none;
        }

        .btn-primary:hover {
            background-color: #138496;
        }

        /* For table overflow on small screens */
        .table-responsive {
            max-height: 400px;
            overflow-y: auto;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Medilab Admin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="showSection('doctorForm')">Add Doctor</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="showSection('patientForm')">Add Patient</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="showSection('reportSection')">Report</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="showSection('feedbackSection')">Feedback</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h2 class="text-center mb-4">Admin Control Panel</h2>

    <!-- Doctor Form -->
    <div id="doctorForm" class="form-container card p-4">
        <h3 class="mb-3">Add Doctor</h3>
        <form method="POST">
            <input type="text" class="form-control mb-2" name="dr_name" placeholder="Doctor Name" required>
            <input type="text" class="form-control mb-2" name="specialty" placeholder="Specialty" required>
            <input type="text" class="form-control mb-2" name="add1" placeholder="Address" required>
            <input type="text" class="form-control mb-2" name="city" placeholder="City" required>
            <input type="text" class="form-control mb-2" name="mob_no" placeholder="Mobile Number" required>
            <input type="text" class="form-control mb-2" name="avl_st" placeholder="Availability Status" required>
            <input type="number" class="form-control mb-3" name="bok_no" placeholder="Booking Number" required>
            <button type="submit" class="btn btn-primary w-100" name="add_doctor">Submit</button>
        </form>
    </div>

    <!-- Patient Form -->
    <div id="patientForm" class="form-container card p-4">
        <h3 class="mb-3">Add Patient</h3>
        <form method="POST">
            <input type="text" class="form-control mb-2" name="user_name" placeholder="User Name" required>
            <input type="text" class="form-control mb-2" name="bab_name" placeholder="Patient Name" required>
            <input type="text" class="form-control mb-2" name="add1" placeholder="Address" required>
            <input type="text" class="form-control mb-2" name="city" placeholder="City" required>
            <input type="text" class="form-control mb-3" name="mob_no" placeholder="Mobile Number" required>
            <button type="submit" class="btn btn-primary w-100" name="add_patient">Submit</button>
        </form>
    </div>

    <!-- Report Section -->
    <div id="reportSection" class="report-container card p-4">
        <h3 class="mb-3">Appointments Report</h3>
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-primary">
                    <tr>
                        <th>Doctor Name</th>
                        <th>Scheduled Date</th>
                        <th>Scheduled Time</th>
                        <th>User Name</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $reportQuery = "SELECT * FROM schdbk";
                    $reportResult = mysqli_query($conn, $reportQuery);
                    while ($row = mysqli_fetch_assoc($reportResult)) {
                        echo "<tr>
                            <td>" . htmlspecialchars($row['dr_name']) . "</td>
                            <td>" . htmlspecialchars($row['schd_date']) . "</td>
                            <td>" . htmlspecialchars($row['schd_time']) . "</td>
                            <td>" . htmlspecialchars($row['usr_name']) . "</td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Feedback Section -->
    <div id="feedbackSection" class="feedback-container card p-4">
        <h3 class="mb-3">Doctor Feedback</h3>
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-primary">
                    <tr>
                        <th>Doctor Name</th>
                        <th>Doctor Email</th>
                        <th>User Name</th>
                        <th>Feedback</th>
                        <th>Submitted At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $feedbackQuery = "SELECT * FROM doctor_feedback ORDER BY submitted_at DESC";
                    $feedbackResult = mysqli_query($conn, $feedbackQuery);
                    if ($feedbackResult && mysqli_num_rows($feedbackResult) > 0) {
                        while ($fb = mysqli_fetch_assoc($feedbackResult)) {
                            echo "<tr>
                                <td>" . htmlspecialchars($fb['doctor_name']) . "</td>
                                <td>" . htmlspecialchars($fb['doctor_email']) . "</td>
                                <td>" . htmlspecialchars($fb['user_name']) . "</td>
                                <td>" . nl2br(htmlspecialchars($fb['feedback'])) . "</td>
                                <td>" . htmlspecialchars($fb['submitted_at']) . "</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center'>No feedback found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function showSection(sectionId) {
        const sections = ['doctorForm', 'patientForm', 'reportSection', 'feedbackSection'];
        sections.forEach(id => {
            document.getElementById(id).style.display = (id === sectionId) ? 'block' : 'none';
        });
    }

    // On page load: hide all sections - show none by default
    document.addEventListener('DOMContentLoaded', function () {
        const sections = ['doctorForm', 'patientForm', 'reportSection', 'feedbackSection'];
        sections.forEach(id => document.getElementById(id).style.display = 'none');
    });
</script>
</body>
</html>