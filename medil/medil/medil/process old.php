<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Availability Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            border: 2px solid black;
            border-radius: 10px;
            background-color: #f8f9fa;
        }
        .form-check-input {
            margin-right: 5px;
        }
        .btn-custom {
            width: 120px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        <form action="process.php" method="POST">
            <div class="mb-3">
                <label for="dr_name" class="form-label"><strong>Dr Name</strong></label>
                <input type="text" class="form-control" id="dr_name" name="dr_name" value="<?php echo htmlspecialchars($_SESSION['customer_login_user']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="num_booking" class="form-label"><strong>No. Of Booking</strong></label>
                <input type="number" class="form-control" id="num_booking" name="num_booking" required>
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>Weekly Available Status</strong></label>
                <div class="d-flex">
                    <div class="form-check me-3">
                        <input class="form-check-input" type="checkbox" name="availability[]" value="Monday">
                        <label class="form-check-label">Mon</label>
                    </div>
                    <div class="form-check me-3">
                        <input class="form-check-input" type="checkbox" name="availability[]" value="Tuesday">
                        <label class="form-check-label">Tue</label>
                    </div>
                    <div class="form-check me-3">
                        <input class="form-check-input" type="checkbox" name="availability[]" value="Wednesday">
                        <label class="form-check-label">Wed</label>
                    </div>
                    <div class="form-check me-3">
                        <input class="form-check-input" type="checkbox" name="availability[]" value="Thursday">
                        <label class="form-check-label">Thu</label>
                    </div>
                    <div class="form-check me-3">
                        <input class="form-check-input" type="checkbox" name="availability[]" value="Friday">
                        <label class="form-check-label">Fri</label>
                    </div>
                    <div class="form-check me-3">
                        <input class="form-check-input" type="checkbox" name="availability[]" value="Sunday">
                        <label class="form-check-label">Sun</label>
                    </div>
                </div>
            </div>

            <div class="mb-3 d-flex justify-content-between">
                <button type="submit" class="btn btn-primary btn-custom" name="save">Submit</button>
                <button type="button" class="btn btn-danger btn-custom" onclick="window.location.href='index.php'">Exit</button>
            </div>
        </form>
    </div>
</div>

<?php
include ('config.php');
if (isset($_POST ['save'])) {
    $dr_name = $_POST['dr_name'];
    $num_booking = $_POST['num_booking'];
    $availability = isset($_POST['availability']) ? implode(", ", $_POST['availability']) : "Not Available";
    $sql = "UPDATE `drmst` SET `avl_st`='$availability',`bok_no`='$num_booking' where email='$dr_name'";
    $result1 = mysqli_query($mysqli, $sql);
    if($result1){
                  
      // $res1 = mysqli_query($mysqli,"select sum(im_qty) as cartt from tempcart where mob_no='$mobno'");
      // $rows1=mysqli_fetch_array($res1);
      // $_SESSION['cart']=$rows1['cartt'];
      echo "<script>alert('Update')</script>";
    }
    echo "<div class='container mt-5'>";
    echo "<h2>Doctor Information Submitted</h2>";
    echo "<p><strong>Doctor Name:</strong> $dr_name</p>";
    echo "<p><strong>Number of Bookings:</strong> $num_booking</p>";
    echo "<p><strong>Availability:</strong> $availability</p>";
    echo "</div>";
} else {
    echo "<div class='container mt-5'><p>Invalid Request!</p></div>";
}
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>