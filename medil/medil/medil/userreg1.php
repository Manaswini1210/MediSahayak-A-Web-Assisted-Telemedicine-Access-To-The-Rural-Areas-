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
  if($result)
  {
    echo "<script>alert('Successful Add')</script>";
  }
}
?>

<!DOCTYPE HTML>
<html lang="en">

<head>
    <title>Customer Registration</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: url('assets/img/signup.jpg') no-repeat center center fixed;
            background-size: cover;
            margin-top: 55px;
        }

        .card {
            background-color: rgba(255, 255, 255, 0.85); /* Adds a semi-transparent background to cards */
            border-radius: 10px;
        }

        .btn {
            background-color: #17a2b8;
            border: none;
        }

        .btn:hover {
            background-color: #138496;
        }

        .login-image {
            width: 100px;
            height: 100px;
            margin-bottom: 20px;
        }

        /* Ensure the layout of columns is as desired */
        .col-image {
            padding: 20px;
        }

        .col-registration {
            padding: 20px;
        }
    </style>
</head>

<body>
<?php include 'navbr.php'; ?>
<?php session_start(); ?>
    <div class="container mb-5 mt-5">
        <div class="row">
            <!-- First Column for Image -->
            <div class="col-md-4 col-image">
                <img src="assets/img/image1.jpg" alt="Image 1" class="img-fluid">
            </div>
            
            <!-- Second Column for Registration Form -->
            <div class="col-md-4 col-registration">
                <div class="card shadow-lg p-3 mb-5 bg-white rounded">
                    <div class="card-body text-center">
                        <img src="assets/img/register.png" alt="Register" class="login-image">
                        <form onsubmit="return newcustomer()" method="POST" class="text-center border border-light p-5" action="userreg.php">
                            <p class="h4 mb-4">Sign up</p>
                            <div class="form-row mb-4">
                                <div class="col">
                                    <input type="text" id="CustName" class="form-control" placeholder="Name" name="custname">
                                </div>
                            </div>
                            <input type="password" id="password" class="form-control" placeholder="Password" aria-describedby="PasswordHelpBlock" name="password" onkeyup='check();'>
                            <small id="PasswordHelpBlock" class="form-text text-muted mb-4">
                                Password Length should be minimum 8 characters and maximum 20 characters.
                            </small>
                            <input type="password" id="confirm_pass" class="form-control mb-4" placeholder="Confirm Password" aria-describedby="PasswordHelpBlock" name="confirm_pass" onkeyup='check();'>
                            <select id="type" class="form-control mb-4" name="type">
                                <option value="User">User</option>
                            </select>
                            <input type="text" id="Address" class="form-control" placeholder="Address" aria-describedby="PhoneHelpBlock" name="address">
                            <input type="text" id="City" class="form-control" placeholder="City" aria-describedby="PhoneHelpBlock" name="city">
                            <input type="number" id="PinCode" class="form-control" placeholder="Pin Code" aria-describedby="PhoneHelpBlock" name="pincode">
                            <input type="text" id="State" class="form-control" placeholder="State" aria-describedby="PhoneHelpBlock" name="state">
                            <input type="text" id="defaultRegisterPhonePassword" class="form-control" placeholder="Phone number" aria-describedby="PhoneHelpBlock" name="phoneno">
                            <button class="btn btn-success my-4 btn-block btn" style="background-color:#AA9A6E!important;" type="submit" name="signupbt" value="signupbt">Sign up</button>
                            <hr>
                            <div id="google_translate_element"></div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Third Column for Another Image -->
            <div class="col-md-4 col-image">
                <img src="assets/img/image2.jpg" alt="Image 2" class="img-fluid">
            </div>
        </div>
    </div>

<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en', includedLanguages: 'bn,en,gu,hi,kn,mr,ta,te'}, 'google_translate_element');
}
</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
</body>
</html>
