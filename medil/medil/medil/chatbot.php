<?php
include("config.php");
if (isset($_POST['symptoms'])) {
    $symptoms = $_POST['symptoms'];

    // Basic symptom checking (you could use a more complex logic here)
    $checkquery = "SELECT * from `botrepl` where symptom='". $symptoms."'";
    $result = mysqli_query($mysqli, $checkquery);
    $rowcount = mysqli_num_rows($result);
    if ($rowcount > 0) {
        $row = mysqli_fetch_assoc($result);
        $response = $row['botrep'];
    } else {
        $response = "Please consult with a doctor for accurate diagnosis.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Symptom Checker</title>
</head>
<body>
    <!-- <h2>Chatbot - Symptom Checker</h2> -->
    <!-- <form method="POST">
        Symptoms: <input type="text" name="symptoms" required><br>
        <button type="submit">Check Symptoms</button>
    </form> -->
    <?php if (isset($response)) echo "<p>$response</p>"; ?>
</body>
</html>
