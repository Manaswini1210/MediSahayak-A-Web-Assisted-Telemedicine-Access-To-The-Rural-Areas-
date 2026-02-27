<?php 
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vacsn";
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Ensure the database connection is established
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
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
        .container { margin-top: 50px; }
    </style>
</head>
<body>
<?php //include 'navbr.php'; ?>

<div class="container">
    <h1 class="text-primary mb-4">Nearby Doctors and Asha Workers</h1>
    <p class="text-muted mb-4">Select a category to view records.</p>

    <!-- Buttons to filter records -->
    <div class="mb-4">
        <button class="btn btn-primary" onclick="filterRecords('Dr')">Dr</button>
        <button class="btn btn-success" onclick="filterRecords('Asha')">Asha</button>
    </div>

    <!-- Container for displaying records -->
    <div id="recordsContainer">
        <?php
        // Fetch all records from `drmst` table
        $query = "SELECT * FROM `drmst`";
        $result = mysqli_query($conn, $query);

        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="record-card" data-type="<?php echo htmlspecialchars($row['type']); ?>" style="display: none;">
                <div class="doctor-card">
                    <h5><?php echo htmlspecialchars($row['dr_name']); ?></h5>
                    <p>Address: <?php echo htmlspecialchars($row['add1']); ?></p>
                    <p>Location: <?php echo htmlspecialchars($row['city']); ?></p>
                    <p>Contact: <?php echo htmlspecialchars($row['mob_no']); ?></p>
                    <p>Type: <?php echo htmlspecialchars($row['type']); ?></p>
                    <!-- Buttons for Booking and Video Call -->
                    <div class="mt-3">
                        <button class="btn btn-info btn-sm appointment-btn" onclick="bookAppointment('<?php echo htmlspecialchars($row['dr_name']); ?>', '<?php echo htmlspecialchars($row['add1']); ?>', '<?php echo htmlspecialchars($row['mob_no']); ?>')">Book Appointment</button>
                        <button class="btn btn-warning btn-sm video-call-btn" onclick="startVideoCall('<?php echo htmlspecialchars($row['vlink']); ?>')">Start Emergency Video Call</button>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</div>

<script>
    // Function to filter records based on type
    function filterRecords(type) {
        // Hide all records
        const records = document.querySelectorAll('.record-card');
        records.forEach(record => {
            record.style.display = 'none';
        });

        // Show records matching the selected type
        const filteredRecords = document.querySelectorAll(`.record-card[data-type="${type}"]`);
        filteredRecords.forEach(record => {
            record.style.display = 'block';
        });
    }

    // Function to handle Book Appointment button click
    function bookAppointment(doctorName, address, contact) {
        alert(`Booking appointment with Dr. ${doctorName}\nAddress: ${address}\nContact: ${contact}`);
        // Add logic to handle appointment booking
    }

    // Function to handle Start Emergency Video Call button click
    function startVideoCall(videoLink) {
        alert(`Starting emergency video call: ${videoLink}`);
        // Add logic to initiate a video call
        window.open(videoLink, '_blank');
    }
</script>

<?php include("footer.php"); ?>

<!-- ✅ Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function logout() {
        // Redirect to index.php
        window.location.href = "index.php";
    }
</script>
</body>
</html>