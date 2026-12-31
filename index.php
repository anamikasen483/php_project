<?php 
$insert = false;
$error = "";
if(isset($_POST["firstname"])){
$server = "localhost";
$username = "root";
$password ="";
$database ="yourself";

$con = mysqli_connect($server ,$username, $password, $database);

if(!$con){
  die("connected to database is failed" . mysqli_connect_error());
} 
 
 
$first_name = $_POST['firstname'];
$last_name = $_POST['lastname'];
$email = $_POST['email'];
 $describes = $_POST['describes'];
 $dob = $_POST['dob'];
 $interests = $_POST['interests'];
 $bio = $_POST['bio'];

 $check = $con->query("SELECT * FROM you WHERE email = '$email'");

if($check-> num_rows > 0){
  $error = "You are already registered";
}
else{
 $sql = "INSERT INTO `you` (`first_name`, `last_name`, `email`,
  `describes`, `dob`, `interests`, `bio`) VALUES ('$first_name', '$last_name', 
  '$email', '$describes', '$dob', '$interests', '$bio')";

  if($con->query($sql) == true){
   $insert = true;
  header("location: success.php");
  exit();
  } else{
    echo "Error: $sql <br> $con->error";
  }
}
}
?>                             
<!DOCTYPE html>                
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Yourself</title>
  <link rel="stylesheet" href="style.css">
<script src="index.js"> </script>
</head>
<body>

  <main class="container">
    <form class="about-form" action="index.php" method="POST">
      <header class="form-header">
        <h1>Tell Us About Yourself</h1>
        <?php if($error != ""){ ?>
  <p style="color: red; text-align: center;"><?php echo $error; ?></p>
<?php } ?>
        <p>Fill out the details below so we can get to know you better.</p>
      </header>

      <div class="form-row">
        <div class="form-group">
          <label for="firstname">First Name</label>
          <input type="text" id="firstname" name="firstname" placeholder=" " required>
        </div>

        <div class="form-group">
          <label for="lastname">Last Name</label>
          <input type="text" id="lastname" name="lastname" placeholder=" " required>
        </div>
      </div>

      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder=" " required>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="dob">Date of Birth</label>
          <input type="date" id="dob" name="dob">
        </div>

        <div class="form-group">
          <label for="role">What best describes you?</label>
          <select id="role" name="describes">
            <option value="" disabled selected>Select an option</option>
            <option value="student">Student</option>
            <option value="developer">Developer / Designer</option>
            <option value="professional">Working Professional</option>
            <option value="other">Other</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label>Interests</label>
        <div class="checkbox-group">
          <label class="checkbox-label">
            <input type="checkbox" name="interests" value="coding"> Coding
          </label>
          <label class="checkbox-label">
            <input type="checkbox" name="interests" value="design"> Design
          </label>
          <label class="checkbox-label">
            <input type="checkbox" name="interests" value="music"> Music
          </label>
          <label class="checkbox-label">
            <input type="checkbox" name="interests" value="travel"> Travel
          </label>
        </div>
      </div>

      <div class="form-group">
        <label for="bio">Short Bio</label>
        <textarea id="bio" name="bio" rows="4" placeholder="Write a few lines about yourself, your goals, or hobbies..."></textarea>
      </div>

      <button type="submit" class="submit-btn">Save Profile</button>
    </form>
  </main>

</body>
</html>
