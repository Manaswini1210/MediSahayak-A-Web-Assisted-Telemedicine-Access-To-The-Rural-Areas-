<?php
session_start();
include("config.php");

function encrypt($message, $encryption_key){
    $key = hex2bin($encryption_key);
    $nonceSize = openssl_cipher_iv_length('aes-256-ctr');
    $nonce = openssl_random_pseudo_bytes($nonceSize);
    $ciphertext = openssl_encrypt(
      $message, 
      'aes-256-ctr', 
      $key,
      OPENSSL_RAW_DATA,
      $nonce
    );
    return base64_encode($nonce.$ciphertext);
}

function decrypt($message,$encryption_key){
    $key = hex2bin($encryption_key);
    $message = base64_decode($message);
    $nonceSize = openssl_cipher_iv_length('aes-256-ctr');
    $nonce = mb_substr($message, 0, $nonceSize, '8bit');
    $ciphertext = mb_substr($message, $nonceSize, null, '8bit');
    $plaintext= openssl_decrypt(
      $ciphertext, 
      'aes-256-ctr', 
      $key,
      OPENSSL_RAW_DATA,
      $nonce
    );
    return $plaintext;
}

$pk="1a851867be761f7725cacf7467a184d3";

if(isset($_POST ['signupbt'])) {
  $custname=$_POST['custname'];
  $pass=$_POST['password'];
  $type=$_POST['type'];
  $address=$_POST['address'];
  $city=$_POST['city'];
  $pincode=$_POST['pincode'];
  $state=$_POST['state'];
  $phone=$_POST['phoneno'];

  $insertquery = "INSERT INTO `babmst`(`user_name`, `pass`, `type`, `add1`, `city`, `zip_code`, `state`, `mob_no`) 
  VALUES ('$custname','$pass','$type','$address','$city','$pincode','$state','$phone');";
  $result = mysqli_query($mysqli, $insertquery);
  if($result) {
    echo "<script>alert('Successful Add')</script>";
  }
}
?>

<!DOCTYPE HTML>
<html lang="en">
<head>
    <script src="../js/RCustomer.js"></script>
    <title>Registration</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" rel="stylesheet">

    <style>
        body {
            background: url('assets/img/register5.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .card {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: scale(1.02);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
        }

        .btn {
            background-color: #AA9A6E;
        }

        .btn:hover {
            background-color: #8d845c;
        }
    </style>
</head>

<body>
<?php include 'navbr.php'; ?>

<div class="container mb-5 mt-5">
    <center>
    <div class="card-deck" style="width:600px">
        <div class="card-body text-center">
            <form onsubmit="return newcustomer()" method="POST" class="text-center border border-light p-5" action="userreg.php">
                <p class="h4 mb-4">Patient - Sign Up</p>

                <!-- Full Name -->
                <div class="form-row mb-4">
                    <div class="col">
                        <input type="text" id="CustName" class="form-control" placeholder="Full Name" name="custname" required>
                    </div>
                </div>

                <!-- Password -->
                <input type="password" id="password" class="form-control" placeholder="Password" name="password" required onkeyup='check();'>
                <small id="PasswordHelpBlock" class="form-text text-muted mb-4">
                    Password should be between 8 to 20 characters.
                </small>

                <!-- Confirm Password -->
                <input type="password" id="confirm_pass" class="form-control mb-4" placeholder="Confirm Password" name="confirm_pass" required onkeyup='check();'>

                <!-- User Type -->
                <select id="type" class="form-control mb-4" name="type">
                    <option value="User">Patient</option>
                    <option value="Doctor">Doctor</option>
                    <option value="Admin">Admin</option>
                </select>

                <!-- Address -->
                <input type="text" id="Address" class="form-control mb-2" placeholder="Street Address" name="address" required>
                <input type="text" id="City" class="form-control mb-2" placeholder="City" name="city" required>
                <input type="number" id="PinCode" class="form-control mb-2" placeholder="Postal Code" name="pincode" required>
                <input type="text" id="State" class="form-control mb-3" placeholder="State" name="state" required>

                <!-- Phone Number -->
                <input type="text" id="defaultRegisterPhonePassword" class="form-control mb-4" placeholder="Phone Number" name="phoneno" required>

                <!-- Submit Button -->
                <button class="btn btn-success my-4 btn-block btn " style="background-color:#17a2b8!important;"type="submit" name="signupbt" value="signupbt">Sign up</button>

                <!-- Space -->
                <div class="my-3"></div>

                <!-- Google Translate -->
                <hr>
                <div id="google_translate_element" class="mb-3"></div>
            </form>
        </div>
    </div>
</div>

<!-- Google Translate Script -->
<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({
    pageLanguage: 'en',
    includedLanguages: 'bn,en,gu,hi,kn,mr,ta,te'
  }, 'google_translate_element');
}
</script>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<!-- Bootstrap Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.4/umd/popper.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.8.10/js/mdb.min.js"></script>
</body>
</html>
