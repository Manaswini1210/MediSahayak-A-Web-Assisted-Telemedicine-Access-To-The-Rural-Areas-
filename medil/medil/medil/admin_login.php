<?php
session_start();

$error = ''; // Initialize the error variable to avoid undefined variable warnings

if (isset($_POST['login'])) {
    // Sanitize user input
    $username = htmlspecialchars(trim($_POST['username']));
    $password = htmlspecialchars(trim($_POST['password']));

    // Check if the username and password are correct
    if ($username === 'admin' && $password === 'Admin@123') {
        // Regenerate session ID for security
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin.php');
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <!-- Bootstrap + Icons -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        /* Apply background image to the entire page */
        body {
            background-image: url('assets/img/userregister.jpg'); /* Replace with your image URL */
            background-size: cover; /* Ensures the image covers the whole page */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents repeating */
            height: 100vh;
            display: flex; /* Added to center content */
            justify-content: center;
            align-items: center;
        }

        .card {
            background-color: rgba(255, 255, 255, 0.9); /* Semi-transparent white background */
            border-radius: 10px; /* Rounded corners */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Subtle shadow for depth */
            padding: 30px;
            width: 100%; /* Ensures the card takes up full width within its max-width */
            max-width: 400px; /* Card's max-width */
        }

        .btn-primary {
            background-color: #17a2b8; /* Set a custom color */
            border: none;
        }

        .btn-primary:hover {
            background-color: #138496; /* Darker shade for hover */
        }

        .form-label {
            font-weight: bold;
        }

        .alert-danger {
            font-size: 14px;
        }

        /* Transparent form fields */
        .form-control {
            background-color: rgba(255, 255, 255, 0.7); /* Transparent background */
            border: 1px solid rgba(0, 0, 0, 0.2); /* Slight border to make inputs visible */
            color: #333; /* Text color */
        }

        .form-control:focus {
            background-color: rgba(255, 255, 255, 1); /* Full opacity on focus */
            border-color: #17a2b8; /* Highlight border color */
            box-shadow: 0 0 5px rgba(23, 162, 184, 0.5); /* Highlight focus */
        }
    </style>
</head>
<body>
<?php include 'navbr.php'; ?>

    <div class="card">
        <h2 class="mb-4 text-center">Admin Login</h2>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100" name="login">Login</button>
        </form>
    </div>
    <!-- JS Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.4/umd/popper.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.8.10/js/mdb.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
