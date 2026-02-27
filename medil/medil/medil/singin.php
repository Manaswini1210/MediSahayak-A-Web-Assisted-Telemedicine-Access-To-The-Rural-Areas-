<!DOCTYPE html>
<html lang="en">
<head>
    <title>Medisahayak</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            height: 100vh;
            background-color: transparent; /* Make the whole body transparent */
        }

        .left-panel {
            background: url('assets/img/reg2.jpg') no-repeat center center;
            background-size: cover;
            height: 100%;
        }

        .card {
            border-radius: 16px;
            padding: 2rem;
            width: 100%;
            max-width: 500px;
            background-color: rgba(255, 255, 255, 0.5); /* Semi-transparent background for the card */
            box-shadow: none; /* Remove the shadow */
            backdrop-filter: blur(10px); /* Optional: Apply blur for better readability */
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card .form-control, .card button {
            background-color: rgba(255, 255, 255, 0.7); /* Semi-transparent background for inputs and button */
            border: 1px solid rgba(0, 0, 0, 0.1); /* Slight border for inputs and button for clarity */
        }

        .card:hover {
            transform: scale(1.02);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
        }

        .nav-pills .nav-link {
            border-radius: 20px;
            padding: 0.75rem 1.5rem;
            color: #333;
        }

        .nav-pills .nav-link.active {
            background-color: #0d6efd;
            color: white;
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
        }

        .form-control {
            border-radius: 12px;
            padding: 0.75rem;
            font-size: 1rem;
        }

        .text-primary {
            color: #0d6efd !important;
        }

        .welcome-section h4 {
            font-weight: bold;
        }

        .welcome-section p {
            font-size: 0.9rem;
            color: #6c757d;
        }

        .translate-form {
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>
<body>

<?php include 'navbr.php'; ?>
<?php session_start(); ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" rel="stylesheet">

<div class="d-flex vh-100">
    <!-- Left Panel -->
    <div class="col-md-6 d-none d-md-flex align-items-center justify-content-center left-panel"></div>

    <!-- Right Panel with Login Forms -->
    <div class="col-md-6 d-flex align-items-center justify-content-center bg-light">
        <div class="card">

            <div class="text-center welcome-section mb-4">
                <h4 class="mt-2 text-primary">Welcome!</h4>
                <p>Your one-stop solution for healthcare access</p>
            </div>

            <ul class="nav nav-pills justify-content-center mb-4" id="pills-tab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="pills-farmer-tab" data-bs-toggle="pill" href="#pills-farmer" role="tab">Patient</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="pills-customer-tab" data-bs-toggle="pill" href="#pills-customer" role="tab">Doctor</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="pills-government-tab" data-bs-toggle="pill" href="#pills-government" role="tab">AshaWorker</a>
                </li>
            </ul>

            <div class="tab-content" id="pills-tabContent">
                <!-- Patient Login -->
                <div class="tab-pane fade show active" id="pills-farmer" role="tabpanel">
                    <form onsubmit="return validateFarmer()" method="POST" action="login.php">
                        <h5 class="text-center mb-4">Patient Sign In</h5>
                        <input type="text" name="farmer_email" class="form-control mb-3" placeholder="Email ID" required>
                        <input type="password" name="farmer_password" class="form-control mb-3" placeholder="Password" required>
                        <button class="btn btn-primary w-100 mb-3" type="submit" name="farmerlogin">Sign In</button>
                        <p class="text-center">Not a member? <a href="userreg.php" class="text-decoration-none text-primary">Register</a></p>
                        <div class="translate-form" id="translate-patient"></div>
                    </form>
                </div>

                <!-- Doctor Login -->
                <div class="tab-pane fade" id="pills-customer" role="tabpanel">
                    <form onsubmit="return validateCustomer()" method="POST" action="login.php">
                        <h5 class="text-center mb-4">Doctor Sign In</h5>
                        <input type="text" name="cust_email" class="form-control mb-3" placeholder="Email ID" required>
                        <input type="password" name="cust_password" class="form-control mb-3" placeholder="Password" required>
                        <button class="btn btn-primary w-100 mb-3" type="submit" name="customerlogin">Sign In</button>
                        <p class="text-center">Not a member? <a href="user_register.php" class="text-decoration-none text-primary">Register</a></p>
                        <div class="translate-form" id="translate-doctor"></div>
                    </form>
                </div>

                <!-- Asha Worker Login -->
                <div class="tab-pane fade" id="pills-government" role="tabpanel">
                    <form method="POST" action="login.php">
                        <h5 class="text-center mb-4">Asha Worker Sign In</h5>
                        <input type="text" name="gov_username" class="form-control mb-3" placeholder="Username" required>
                        <input type="password" name="gov_password" class="form-control mb-3" placeholder="Password" required>
                        <button class="btn btn-primary w-100 mb-3" name="Govlogin" type="submit">Sign In</button>
                        <p class="text-center">Not a member? <a href="ashaw.php" class="text-decoration-none text-primary">Register</a></p>
                        <div class="translate-form" id="translate-asha"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Google Translate -->
<script type="text/javascript">
    function googleTranslateElementInit() {
        const options = {
            pageLanguage: 'en',
            includedLanguages: 'bn,en,gu,hi,kn,mr,ta,te',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE
        };
        new google.translate.TranslateElement(options, 'translate-patient');
        new google.translate.TranslateElement(options, 'translate-doctor');
        new google.translate.TranslateElement(options, 'translate-asha');
    }
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<!-- Scripts -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Bootstrap Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.4/umd/popper.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.8.10/js/mdb.min.js"></script>
<!-- Optional JS validation -->
<script>
function validateFarmer() {
    return true;
}
function validateCustomer() {
    return true;
}
</script>

</body>
</html>
