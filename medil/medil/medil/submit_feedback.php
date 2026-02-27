<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vacsn";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit_feedback'])) {
    $doctor_email = $_POST['doctor_email'];
    $feedback_text = $_POST['feedback_text'];
    $patient_email = $_SESSION['farmer_login_user'];

    $stmt = $conn->prepare("INSERT INTO feedback (doctor_email, patient_email, feedback_text) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $doctor_email, $patient_email, $feedback_text);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Feedback submitted successfully!'); window.location.href='feedback_form.php';</script>";
}
?>
