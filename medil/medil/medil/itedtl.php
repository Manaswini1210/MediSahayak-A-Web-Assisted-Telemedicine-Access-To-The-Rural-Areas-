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

if (!isset($_SESSION['farmer_login_user'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submitFeedback'])) {
    $doctor_name = mysqli_real_escape_string($conn, $_POST['doctor_name']);
    $doctor_email = mysqli_real_escape_string($conn, $_POST['doctor_email']);
    $user_name = mysqli_real_escape_string($conn, $_POST['user_name']);
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);

    $insertQuery = "INSERT INTO doctor_feedback (doctor_name, doctor_email, user_name, feedback) 
                    VALUES ('$doctor_name', '$doctor_email', '$user_name', '$feedback')";
    if (mysqli_query($conn, $insertQuery)) {
        echo "<script>alert('Feedback submitted successfully');</script>";
    } else {
        echo "<script>alert('Error submitting feedback');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nearby Doctor Appointment & Emergency Call</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    header {
      height: 100px;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: white;
    }
    header .logo {
      font-size: 24px;
      font-weight: bold;
      color: #2d3e50;
    }
    body {
      padding-top: 70px;
      background-image: url('assets/img/register5.jpg');
      background-size: cover;
      background-position: center;
      font-family: Arial, sans-serif;
      color: #ffffff;
    }
    .profile-section {
      margin-bottom: 20px;
      text-align: left;
      color: #4CAF50;
    }
    .doctor-card {
      border: 1px solid #dee2e6;
      border-radius: 8px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      padding: 15px;
      margin-bottom: 20px;
      background-color: rgba(255, 255, 255, 0.8);
    }
    .doctor-card h5 {
      color: #343a40;
      font-size: 1.5rem;
    }
    .doctor-card p {
      color: #6c757d;
    }
    .navbar {
      background-color: #ffffff;
    }
    .navbar-brand, .navbar-nav .nav-link {
      color: #000000;
      font-size: 1.2rem;
    }
    .navbar-nav .nav-link:hover {
      color: #007bff;
    }
    h1 {
      font-size: 2.5rem;
      color: #fff;
    }
    .modal-header {
      background-color: #007bff;
      color: white;
    }
    .dropdown-menu a {
      color: black;
    }
    .dropdown-menu a:hover {
      background-color: #f0f0f0;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<header id="header" class="fixed-top shadow-sm">
  <div class="container d-flex align-items-center justify-content-between">
    <h1 class="logo me-auto">Medisahayak</h1>
    <nav class="navbar navbar-expand">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item"><a class="nav-link" href="/medil/medil/index.php">Home</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-user-circle fa-lg"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
            <li><a class="dropdown-item" href="/medil/medil/profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
            <li><a class="dropdown-item" href="/medil/medil/change_password.php"><i class="fas fa-key me-2"></i>Change Password</a></li>
            <li><a class="dropdown-item" href="/medil/medil/health_record.php"><i class="fas fa-notes-medical me-2"></i>Health Record</a></li>
            <li><a class="dropdown-item" href="/medil/medil/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
          </ul>
        </li>
      </ul>
    </nav>
  </div>
</header>

<div class="container mt-5">
  <div class="profile-section">
    <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['farmer_login_user']); ?></strong></p>
  </div>

  <h1 class="text-primary mb-4">Nearby Doctors and Asha Workers</h1>
  <p class="text-muted mb-4">Select a category to view records.</p>

  <div class="mb-4">
    <button class="btn btn-primary" onclick="filterRecords('Dr')">Available doctors list</button>
    <button class="btn btn-success" onclick="filterRecords('Asha')">Available Asha workers list</button>
  </div>

  <div id="recordsContainer">
    <?php
    $query = "SELECT * FROM drmst";
    $result = mysqli_query($conn, $query);

    while ($row = mysqli_fetch_assoc($result)) {
    ?>
      <div class="doctor-card p-3" data-type="<?php echo htmlspecialchars($row['type']); ?>">
        <h5><?php echo htmlspecialchars($row['dr_name']); ?></h5>
        <p>Address: <?php echo htmlspecialchars($row['add1']); ?></p>
        <p>Location: <?php echo htmlspecialchars($row['city']); ?></p>
        <p>Contact: <?php echo htmlspecialchars($row['mob_no']); ?></p>
        <p>Email: <?php echo htmlspecialchars($row['email']); ?></p>
        <p>Type: <?php echo htmlspecialchars($row['type']); ?></p>
        <div class="mt-3">
          <button class="btn btn-info btn-sm" onclick="bookAppointment('<?php echo htmlspecialchars($row['dr_name']); ?>', '<?php echo htmlspecialchars($row['avl_st']); ?>', '<?php echo htmlspecialchars($row['bok_no']); ?>')">Book Appointment</button>
          <button class="btn btn-warning btn-sm" onclick="startVideoCall('<?php echo htmlspecialchars($row['vlink']); ?>')">Emergency Video Call</button>
          <button class="btn btn-secondary btn-sm" onclick="openFeedbackForm('<?php echo htmlspecialchars($row['dr_name']); ?>', '<?php echo htmlspecialchars($row['email']); ?>')">Feedback</button>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

<!-- Feedback Modal -->
<div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="feedbackModalLabel">Feedback Form</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="doctor_name" id="doctorNameInput">
          <input type="hidden" name="doctor_email" id="doctorEmailInput">
          <input type="hidden" name="user_name" value="<?php echo htmlspecialchars($_SESSION['farmer_login_user']); ?>">
          <div class="mb-3">
            <label for="feedbackText" class="form-label">Your Feedback</label>
            <textarea class="form-control" id="feedbackText" name="feedback" rows="4" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" name="submitFeedback">Submit Feedback</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
  function filterRecords(type) {
    document.querySelectorAll('.doctor-card').forEach(el => {
      el.style.display = (el.dataset.type === type) ? 'block' : 'none';
    });
  }

  function bookAppointment(doctorName, docAvailability, bokno) {
    window.location.href = `appointment.php?doctor=${encodeURIComponent(doctorName)}&availability=${encodeURIComponent(docAvailability)}`;
  }

  function startVideoCall(vlink) {
    if (vlink) window.open(vlink, '_blank');
    else alert('No video call link available for this doctor.');
  }

  function openFeedbackForm(doctorName, doctorEmail) {
    document.getElementById('doctorNameInput').value = doctorName;
    document.getElementById('doctorEmailInput').value = doctorEmail;
    new bootstrap.Modal(document.getElementById('feedbackModal')).show();
  }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
