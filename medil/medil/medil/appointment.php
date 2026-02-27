<?php
session_start();
include("config.php");  
$confirmationMessage = ""; // Variable to hold the confirmation message

if (!isset($_SESSION['farmer_login_user'])) {
    header("Location: login.php"); // Redirect to login if session not set
    exit;
}

if (isset($_POST['schedule'])) {
    $doctor = $_POST['doctor'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $patient = $_SESSION['farmer_login_user'];

    $itmnew = mysqli_query($mysqli, "INSERT INTO schdbk (dr_name, schd_date, schd_time, usr_name) VALUES ('$doctor', '$date', '$time', '$patient')");

    $confirmationMessage = "
        <div style='position: fixed; bottom: 20px; left: 20px; background-color: rgba(255, 255, 255, 0.9); color: #000; padding: 15px 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.2); font-size: 1rem; z-index: 9999;'>
            <strong>Appointment Scheduled!</strong><br>
            Doctor: $doctor <br>
            Date: $date <br>
            Time: $time <br>
            Patient: $patient
        </div>
    ";

    $sql = "UPDATE `drmst` SET `bok_no`=bok_no-1 WHERE dr_name='$doctor'";
    mysqli_query($mysqli, $sql);
}

function bookAppointment($doctorName) {
    echo "<option value=\"$doctorName\">$doctorName</option>";
}

$selectedDoctor = isset($_GET['doctor']) ? $_GET['doctor'] : '';
$availability = isset($_GET['availability']) ? htmlspecialchars($_GET['availability']) : 'Not specified';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Appointment</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body {
            background-image: url('assets/img/register5.jpg'); 
            background-size: cover;
            background-position: center;
            font-family: Arial, sans-serif;
            color: #fff;
            min-height: 100vh;
            margin: 0;
        }

        .navbar {
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .container {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 8px;
            width: 100%;
            max-width: 500px;
            margin-top: 80px;
        }

        .form-group label {
            font-size: 1.1rem;
            font-weight: bold;
        }

        .form-control {
            font-size: 1rem;
            border-radius: 4px;
        }

        .btn-primary, .btn-danger {
            font-size: 1.1rem;
            padding: 10px 20px;
        }

        h2 {
            color: #000;
            text-align: center;
            margin-bottom: 20px;
        }

        .card-text {
            color: #000;
            font-size: 1rem;
            margin-top: 5px;
        }
    </style>
</head>
<body>


<!-- Main Container -->
<div class="d-flex justify-content-center align-items-center">
    <div class="container">
        <h2>Schedule Appointment</h2>
        <form method="POST">
            <div class="form-group">
                <label for="doctor">Select Doctor:</label>
                <select class="form-control" id="doctor" name="doctor" required>
                    <?php
                    if ($selectedDoctor) {
                        bookAppointment($selectedDoctor);
                    } else {
                        $doctorQuery = "SELECT dr_name FROM drmst";
                        $doctorResult = mysqli_query($mysqli, $doctorQuery);
                        while ($doctorRow = mysqli_fetch_assoc($doctorResult)) {
                            bookAppointment($doctorRow['dr_name']);
                        }
                    }
                    ?>
                </select>
                <p class="card-text">Availability: <?php echo $availability; ?></p>
            </div>
            <div class="form-group">
                <label for="date">Date:</label>
                <input type="date" class="form-control" id="date" name="date" required>
            </div>
            <div class="form-group">
                <label for="time">Time:</label>
                <input type="time" class="form-control" id="time" name="time" required>
            </div>
            <button type="submit" class="btn btn-primary" name="schedule">Schedule</button>
            <button type="button" class="btn btn-danger" onclick="window.location.href='itedtl.php'">Exit</button>
        </form>
    </div>
</div>

<!-- Profile Modal -->
<div class="modal fade" id="profileModal" tabindex="-1" role="dialog" aria-labelledby="profileModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 10px;">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="profileModalLabel">Profile</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center">
        <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center mx-auto" style="width: 60px; height: 60px; font-size: 1.5rem;">
          <?php echo strtoupper(substr($_SESSION['farmer_login_user'], 0, 1)); ?>
        </div>
        <h5 class="mt-3"><?php echo $_SESSION['farmer_login_user']; ?></h5>
        <p>Logged in as Farmer</p>
        <hr>
        <a href="change_password.php" class="btn btn-outline-primary btn-block">Change Password</a>
        <a href="logout.php" class="btn btn-outline-danger btn-block">Logout</a>
      </div>
    </div>
  </div>
</div>

<?php echo $confirmationMessage; ?>

<!-- Bootstrap & jQuery Scripts -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</body>
</html>
