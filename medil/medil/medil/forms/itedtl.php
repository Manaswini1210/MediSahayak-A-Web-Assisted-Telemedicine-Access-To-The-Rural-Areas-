<?php 
session_start();
$servername="localhost";
$username="root";
$password="";
$dbname="vacsn";
$conn = mysqli_connect($servername, $username, $password, $dbname);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nearby Doctor Appointment & Emergency Call</title>
    
    <!-- ✅ Bootstrap 5 for modal support -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
    <!-- ✅ FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background-color: #f8f9fa; font-family: Arial, sans-serif; }
        .profile-button { position: absolute; top: 20px; right: 20px; background: none; border: none; font-size: 18px; cursor: pointer; }
        .doctor-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 15px;
            margin-bottom: 20px;
            background-color: #ffffff;
        }
        .doctor-card h5 { color: #343a40; }
        .doctor-card p { color: #6c757d; }
        .action-btn { padding: 10px 15px; border-radius: 5px; cursor: pointer; color: #fff; border: none; }
        .appointment-btn { background-color: #007bff; }
        .appointment-btn:hover { background-color: #0056b3; }
        .video-call-btn { background-color: #dc3545; }
        .video-call-btn:hover { background-color: #b52a35; }
        .container { margin-top: 50px; }
    </style>
</head>
<body>

<?php
// ✅ Ensure the user is logged in before fetching profile data
if (isset($_SESSION['farmer_login_user'])) {
    $farmer_email1 = $_SESSION['farmer_login_user'];
    $farmerquery = "SELECT * FROM `babmst` WHERE user_name='$farmer_email1'";
    $result = mysqli_query($conn, $farmerquery);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
?>

<!-- ✅ Profile Button (Only shown for logged-in users) -->
<button class="profile-button" data-bs-toggle="modal" data-bs-target="#profileModal">
    <i class="fas fa-user"></i> User Profile
</button>

<!-- ✅ User Profile Modal -->
<div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="profileModalLabel">User Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <img src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-chat/ava3.webp" 
                         alt="avatar" class="rounded-circle img-fluid" style="width: 100px;">
                    <h5 class="my-3"><?php echo htmlspecialchars($row['user_name']); ?></h5>
                    <p class="text-muted mb-1"><?php echo htmlspecialchars($row['bab_name']); ?></p>
                    <p class="text-muted mb-4"><?php echo htmlspecialchars($row['city']); ?></p>
                </div>
                <hr>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($row['user_name']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($row['mob_no']); ?></p>
                <p><strong>Address:</strong> <?php echo htmlspecialchars($row['add1']); ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php
    } 
}
?>
<?php
// ✅ Ensure the user is logged in before fetching profile data
if (isset($_SESSION['farmer_login_user'])) {
    $farmer_email1 = $_SESSION['farmer_login_user'];
    $farmerquery = "SELECT * FROM `drmst` ";
    $result1 = mysqli_query($conn, $farmerquery);

    while($row=mysqli_fetch_array($result1))
          {
?>



<div class="container">
    <h1 class="text-primary mb-4">Nearby Doctors</h1>
    <p class="text-muted mb-4">Book an appointment or start an emergency video call with a doctor near you.</p>

    <!-- Doctor 1 -->
    <div class="doctor-card">
        <h5>Dr. Amit Sharma</h5>
        <p>Specialty: General Physician</p>
        <p>Location: Clinic A, City Center</p>
        <p>Contact: +91 9876543210</p>
        <button class="action-btn appointment-btn" onclick="bookAppointment('Dr. Amit Sharma')">Book Appointment</button>
        <button class="openVideoChat action-btn video-call-btn" onclick="startVideoCall('Dr. Amit Sharma')">Start Emergency Video Call</button>
    </div>

    <!-- Doctor 2 -->
    <div class="doctor-card">
        <h5>Dr. Neha Patil</h5>
        <p>Specialty: Pediatrician</p>
        <p>Location: Clinic B, Downtown</p>
        <p>Contact: +91 9876543222</p>
        <button class="action-btn appointment-btn" onclick="bookAppointment('Dr. Neha Patil')">Book Appointment</button>
        <button class="openVideoChat action-btn video-call-btn" onclick="startVideoCall('Dr. Neha Patil')">Start Emergency Video Call</button>
    </div>

    <!-- Doctor 3 -->
    <div class="doctor-card">
        <h5>Dr. Rahul Desai</h5>
        <p>Specialty: Cardiologist</p>
        <p>Location: Clinic C, Suburbs</p>
        <p>Contact: +91 9876543233</p>
        <button class="action-btn appointment-btn" onclick="bookAppointment('Dr. Rahul Desai')">Book Appointment</button>
        <button class="openVideoChat action-btn video-call-btn" onclick="startVideoCall('Dr. Rahul Desai')">Start Emergency Video Call</button>
    </div>
</div>


<?php
    } 
} 
?>
<a id="videoChatLink" class="nav-link" href="/medical/videochat2.html" style="display: none;">Video Calling</a>
<script>
    function bookAppointment(doctorName) {
        alert('Redirecting to appointment booking for ' + doctorName + '.');
        window.location.href = "appointment.php?doctor=" + encodeURIComponent(doctorName);
    }

    function startVideoCall(doctorName) {
        alert('Starting emergency video call with ' + doctorName + '.');
    }

    const buttons = document.querySelectorAll('.openVideoChat');
    buttons.forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('videoChatLink').click();
        });
    });
</script>

<?php include("footer.php");?>

<!-- ✅ Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
