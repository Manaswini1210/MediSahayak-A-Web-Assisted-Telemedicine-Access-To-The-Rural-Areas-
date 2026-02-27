<?php
session_start();
include("config.php");  
if (isset($_POST['schedule'])) {
    $doctor = $_POST['doctor'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $patient = $_SESSION['farmer_login_user'];
    $itmnew = mysqli_query($mysqli, "INSERT INTO schdbk (dr_name, schd_date, schd_time, usr_name) VALUES ('$doctor', '$date', '$time', '$patient')");

    // Store the appointment (this example just outputs the appointment details)
    echo "<h3>Appointment Scheduled!</h3>";
    echo "Doctor: $doctor <br> Date: $date <br> Time: $time <br> Patient: $patient";
    $sql = "UPDATE `drmst` SET `bok_no`=bok_no-1 where dr_name='$doctor'";
    $result1 = mysqli_query($mysqli, $sql);
}

function bookAppointment($doctorName) {
    echo "<option value=\"$doctorName\">$doctorName</option>";
}

// Get the doctor name from the query parameter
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
            background-image: url('assets/img/register5.jpg'); /* Replace with your background image */
            background-size: cover;
            background-position: center;
            font-family: Arial, sans-serif;
            color: #fff;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .container {
            background: rgba(255, 255, 255, 0.5); /* Semi-transparent background for form */
            padding: 30px;
            border-radius: 8px;
            width: 100%;
            max-width: 500px;
        }

        .form-group label {
            font-size: 1.1rem;
            font-weight: bold;
        }

        .form-control {
            font-size: 1rem;
            border-radius: 4px;
        }

        .btn-primary {
            font-size: 1.1rem;
            padding: 10px 20px;
        }

        .btn-danger {
            font-size: 1.1rem;
            padding: 10px 20px;
        }

        h2 {
    color: #000; /* Set color to black */
    text-align: center;
    margin-bottom: 20px;
}

.card-text {
    color: #000; /* Set color to black */
    font-size: 1rem;
    margin-top: 5px;
}

    </style>
</head>
<body>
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
                        // Fetch all doctors from the database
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
</body>
</html>
