<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css?family=Lora:400,700,400italic,700italic" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800" rel="stylesheet" type="text/css" />
  </head>
  <body>
    <?php //include("navbr.php")?>
  <form class="row g-3 mx-auto" method='post' action='infof.php'>
  <div class="col-md-4 mr-2" >
    <label for="inputEmail4" class="form-label">Email</label>
    <input type="email" class="form-control" name="email">
  </div>
  <div class="col-md-6">
    <label for="inputPassword4" class="form-label">Password</label>
    <input type="password" class="form-control" name="passw">
  </div>
  <div class="col-12">
    <label for="inputAddress" class="form-label">Address</label>
    <input type="text" class="form-control" name="add" placeholder="1234 Main St">
  </div>
  <div class="col-12">
    <label for="inputAddress2" class="form-label">Address 2</label>
    <input type="text" class="form-control" name="add" placeholder="Apartment, studio, or floor">
  </div>
  <div class="col-md-4">
    <label for="inputCity" class="form-label">City</label>
    <input type="text" class="form-control" name="city">
  </div>
  <div class="col-md-4">
    <label for="inputState" class="form-label">State</label>
    <select name="state" class="form-select" >
      <option selected>Maharashtra</option>
      <option>UP</option>
    </select>
  </div>
  <div class="col-md-2">
    <label for="inputZip" class="form-label">Zip</label>
    <input type="text" class="form-control" name="zip">
  </div>

  <div class="col-md-2">
    <label for="inputZip" class="form-label">Mobile No</label>
    <input type="text" class="form-control" name="mob_no">
  </div>

  <div class="col-md-5">
    <label for="inputCity" class="form-label">Baby Name</label>
    <input type="text" class="form-control" name="babname">
  </div>
  <div class="col-md-3">
    <label for="inputState" class="form-label">DOB</label>
  <input placeholder="Select date" type="Date" name="dob" class="form-control">
</div>
<div class="col-md-2">
    <label for="inputZip" class="form-label">Weight</label>
    <input type="text" class="form-control" name="wet">
  </div>
  <div class="col-md-2">
    <label for="inputZip" class="form-label">Hight</label>
    <input type="text" class="form-control" name="het">
  </div>

  </div>
  <div class="col-md-2">
    <label for="inputZip" class="form-label">If Any disease</label>
    <input type="text" class="form-control" name="desi">
  </div>

  <div class="col-md-2">
    <label for="inputZip" class="form-label">Gender</label>
    <select name="gen" class="form-select">
      <option selected>Male</option>
      <option>Female</option>
    </select>
  </div>

  <div class="col-md-2">
    <label for="inputZip" class="form-label">Type</label>
    <select name="type" class="form-select">
      <option selected>asha</option>
      <option>user</option>
    </select>
  </div>

  <div class="col-12">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" id="gridCheck">
      <label class="form-check-label" for="gridCheck">
        Check me out
      </label>
    </div>
  </div>
  <div class="col-12">
    <button type="submit" name="fvt" class="btn btn-primary">Sign in</button>
  </div>
  <?php
  include("config.php");
  //include("sms_gate.php");
  if (isset($_POST['fvt'])){
        $email= ($_POST['email']);
        $pass= ($_POST['passw']);
        $add1= ($_POST['add']);
        $stat= ($_POST['state']);
        $zip= ($_POST['zip']);
        $babn= ($_POST['babname']);
        $babg= ($_POST['gen']);
        $dobb= ($_POST['dob']);
        $city= ($_POST['city']);
        $mobno=$_POST['mob_no'];
        $type=$_POST['type'];
        sms_gaten($mobno);
        // $age = (date('Y') - date('Y',strtotime($dobb)));
       $age=calculateAgeInWeeks($dobb);
       
       $itmnew = mysqli_query($mysqli, "INSERT INTO babmst (user_name, pass, add1,state, zip_code, bab_name, bab_bod, bab_gen, bab_age, city,type) VALUES ('$email', '$pass', '$add1', '$stat', '$zip', '$babn', '$dobb', '$babg', '$age', '$city','$type')");

       if ($itmnew) {
           // If the insertion was successful, retrieve the last inserted registration number
           $itmadd = mysqli_query($mysqli, "SELECT * FROM babmst ORDER BY reg_no DESC LIMIT 1");
           
           if ($itmadd && mysqli_num_rows($itmadd) > 0) {
               $itmrow = mysqli_fetch_assoc($itmadd);
               $lastval = $itmrow['reg_no'];
               echo "<script>alert('Successful Add in Favorites. Last registration number: $lastval')</script>";
           } else {
               echo "<script>alert('Error retrieving last registration number.')</script>";
           }
       } else {
           echo "<script>alert('Error inserting data.')</script>";
       }
    }
    
      function calculateAgeInWeeks($dob) {
            // Convert date of birth to a DateTime object
            $birthDate = new DateTime($dob);
            
            // Get today's date
            $today = new DateTime();
            
            // Calculate the difference between the two dates
            $diff = $today->diff($birthDate);
            
            // Convert years to weeks (1 year = 52 weeks)
            $ageInWeeks = $diff->y * 52;
            
            // Add remaining weeks
            $ageInWeeks += $diff->m * 4 + round($diff->d / 7);
            
            return $ageInWeeks;
        }
        

?>


</form>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

    <script>
        // Data Picker Initialization
$('.datepicker').datepicker({
  inline: true
});
     </script>   
  </body>
</html>