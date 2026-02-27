<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vacsn";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Patient (Farmer) Login
if (isset($_POST['farmerlogin'])) {
    $farmer_email = $_POST['farmer_email'];
    $farmer_password = $_POST['farmer_password'];

    $query = "SELECT * FROM `babmst` WHERE user_name='$farmer_email' AND pass='$farmer_password'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        $_SESSION['farmer_login_user'] = $row['user_name'];
        header("Location: ../medil/itedtl.php");
        exit;
    } else {
        echo "<script>alert('Username or Password is invalid');</script>";
    }
}

// Doctor Login
if (isset($_POST['customerlogin'])) {
    $customer_email = $_POST['cust_email'];
    $pass = $_POST['cust_password'];

    $query = "SELECT * FROM `drmst` WHERE email='$customer_email' AND password='$pass'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['customer_login_user'] = $customer_email;
        header("Location: ../medil/process.php");
        exit;
    } else {
        echo "<script>alert('Username or Password is invalid');</script>";
    }
}

// Asha Worker Login
if (isset($_POST['Govlogin'])) {
    $asha_email = $_POST['gov_username'];
    $asha_password = $_POST['gov_password'];

    $query = "SELECT * FROM `drmst` WHERE email='$asha_email' AND password='$asha_password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['asha_login_user'] = $asha_email;
        header("Location: ../medil/asha_availability.php"); // Redirects Asha Worker to their availability form
        exit;
    } else {
        echo "<script>alert('Username or Password is invalid');</script>";
    }
}
?>
