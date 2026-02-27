<?php
session_start();
include('config.php');

if (!isset($_SESSION['customer_login_user'])) {
    header("Location: index.php");
    exit;
}

$dr_name = htmlspecialchars($_SESSION['customer_login_user']);
$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['save'])) {
    $num_booking = $_POST['num_booking'];
    $ulink = $_POST['ulink'];
    $availability = isset($_POST['availability']) ? implode(", ", $_POST['availability']) : "Not Available";

    $sql = "UPDATE `drmst` SET `avl_st`='$availability', `bok_no`='$num_booking', `vlink`='$ulink' WHERE `email`='$dr_name'";
    $result1 = mysqli_query($mysqli, $sql);

    if ($result1) {
        $message = "Update Successful";
    } else {
        $message = "Update Failed: " . mysqli_error($mysqli);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Availability Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            background-image: url('assets/img/register5.jpg');
            background-size: cover;
            background-position: center;
        }

        .form-container {
            max-width: 700px;
            margin: 120px auto;
            padding: 40px;
            border-radius: 15px;
            background-color: rgba(255, 255, 255, 0.8);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .form-label {
            color: #000;
        }

        .btn-custom {
            width: 140px;
        }

        .message {
            text-align: center;
            color: green;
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

<!-- Availability Form -->
<div class="form-container mt-5 pt-5">
    <h2 class="text-center mb-4">Doctor Availability Form</h2>

    <?php if (!empty($message)): ?>
        <p class="message"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label for="dr_name" class="form-label"><strong>Doctor Email</strong></label>
            <input type="text" class="form-control" id="dr_name" name="dr_name" value="<?php echo $dr_name; ?>" readonly>
        </div>

        <div class="mb-3">
            <label for="num_booking" class="form-label"><strong>No. of Booking</strong></label>
            <input type="number" class="form-control" id="num_booking" name="num_booking" required>
        </div>

        <div class="mb-3">
            <label class="form-label"><strong>Weekly Availability</strong></label>
            <div class="d-flex flex-wrap gap-3">
                <?php
                $days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"];
                foreach ($days as $day): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="availability[]" value="<?php echo $day; ?>">
                        <label class="form-check-label"><?php echo substr($day, 0, 3); ?></label>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="mb-3">
            <label for="ulink" class="form-label"><strong>Video Call URL</strong></label>
            <input type="url" class="form-control" id="ulink" name="ulink" required>
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary btn-custom" name="save">Submit</button>
            <a href="index.php" class="btn btn-danger btn-custom">Exit</a>
        </div>
    </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
