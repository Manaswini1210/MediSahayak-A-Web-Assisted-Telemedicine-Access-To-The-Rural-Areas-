<?php
if (isset($_POST['language'])) {
    $language = $_POST['language'];
    // Save the selected language in a session or database
    $_SESSION['language'] = $language;
    echo "<p>Language changed to: $language</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Language</title>
</head>
<body>
    <h2>Select Language</h2>
    <form method="POST">
        <label>Select Language: </label>    
        <select name="language" required>
            <option value="English">English</option>
            <option value="Hindi">Hindi</option>
            <option value="Marathi">Marathi</option>
            <!-- Add more languages here -->
        </select><br>
        <button type="submit">Change Language</button>
    </form>
</body>
</html>
