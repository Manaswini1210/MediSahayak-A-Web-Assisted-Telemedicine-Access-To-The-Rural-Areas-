<?php
session_start();
// $servername="localhost";
// $username="root";
// $password="";
// $dbname="agriculture_portal";
// $conn = mysqli_connect($servername, $username, $password, $dbname);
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

//echo("connection");
if(isset($_POST ['signupbt'])) {
  $custname=$_POST['custname'];
  $custname=$custname;
  $pass=$_POST['password'];
  $pass=$pass;
  $email=$_POST['email'];
//   $email=encrypt($email,$pk);
//   $email=decrypt($email,$pk);
  $address=$_POST['address'];
//   $address=encrypt($address,$pk);
  $city=$_POST['city'];
//   $city=encrypt($city,$pk);
  $pincode=$_POST['pincode'];
//   $pincode=encrypt($pincode,$pk);
  $state=$_POST['state'];
//   $state=encrypt($state,$pk);
  $phone=$_POST['phoneno'];
//   $phone=encrypt($phone,$pk);
 
  $insertquery = "INSERT INTO `drmst`(`dr_name`, `password`, `email`,`add1`,`city`,`zip_code`,`state`,`mob_no`,`type`) 
  VALUES ('$custname','$pass','$email','$address','$city','$pincode','$state','$phone','Asha');";
  $result = mysqli_query($mysqli, $insertquery);
  if($result)
  {
    echo "<script>alert('Successful Add')</script>";
  }
}
?>

<!DOCTYPE HTML>
<HTML lang="en">

<head>

    <script src="../js/RCustomer.js"></script>

    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Dr Registration</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css">
    <!-- Bootstrap core CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <!-- Material Design Bootstrap 
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.8.10/css/mdb.min.css" rel="stylesheet">-->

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

        .form-control {
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        
        .card-deck {
            width: 600px;
        }

        .my-4 {
            margin-top: 2rem !important;
            margin-bottom: 2rem !important;
        }
    </style>

</head>

<body>
<?php include 'navbr.php'; ?>

    <!-- Default form register -->
    <br><br>
    <div class="container mb-5 mt-5">
        <center>
            <div class="card-deck">
                <form onsubmit="return newcustomer()" method="POST" class="text-center border border-light p-5" action="ashaw.php">

                    <p class="h4 mb-4">Asha Worker- Sign up</p>

                    <div class="form-row mb-4">
                        <div class="col">
                            <!-- Name -->
                            <input type="text" id="CustName" class="form-control"
                                placeholder="Name" name="custname">
                        </div>
                    </div>

                    <!-- Password -->
                    <input type="password" id="password" class="form-control mb-4" placeholder="Password"
                        aria-describedby="PasswordHelpBlock" name="password" onkeyup='check();'>
                    <small id="PasswordHelpBlock" class="form-text text-muted mb-4">
                    Password Length should be minimum 8 characters and maximum 20 characters.
                    </small>

                    <!-- Confirm Password -->
                    <input type="password" id="confirm_pass" class="form-control mb-4" placeholder="Confirm Password"
                        aria-describedby="PasswordHelpBlock" name="confirm_pass" onkeyup='check();' >

                    <!-- E-mail -->
                    <input type="email" id="Email" class="form-control mb-4" name="email" placeholder="E-mail">

                    <input type="text" id="Address" class="form-control mb-4" placeholder="Address"
                        aria-describedby="PhoneHelpBlock" name="address">

                    <input type="text" id="City" class="form-control mb-4" placeholder="City"
                        aria-describedby="PhoneHelpBlock" name="city">

                    <input type="number" id="PinCode" class="form-control mb-4" placeholder="Pin Code"
                        aria-describedby="PhoneHelpBlock" name="pincode">

                    <input type="text" id="State" class="form-control mb-4" placeholder="State"
                        aria-describedby="PhoneHelpBlock" name="state">

                    <!-- Phone number -->
                    <input type="text" id="defaultRegisterPhonePassword" class="form-control mb-4" placeholder="Phone number"
                        aria-describedby="PhoneHelpBlock" name="phoneno">

                    <!-- Sign up button -->
                    <button class="btn btn-success my-4 btn-block btn " style="background-color:#17a2b8!important;"type="submit" name="signupbt" value="signupbt">Sign up</button>

                    <hr>

                    <!-- Google Translate -->
                    <div id="google_translate_element"></div>
                    <script type="text/javascript">
                        function googleTranslateElementInit() {
                            new google.translate.TranslateElement({
                                pageLanguage: 'en',
                                includedLanguages: 'bn,en,gu,hi,kn,mr,ta,te'
                            }, 'google_translate_element');
                        }
                    </script>

                    <script type="text/javascript">
                        var gtScript = document.createElement('script');
                        gtScript.src = "https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit";
                        document.body.appendChild(gtScript);
                    </script>

                </form>
            </div>
        </center>
    </div>
    <!-- Default form register -->

</body>
</HTML>
