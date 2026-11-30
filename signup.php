<?php
require_once 'head.php';

session_start();
$servername = "localhost";
$user = "root";
$password = "";
$dbname = "uthm_merchhub";
$conn = mysqli_connect($servername, $user, $password, $dbname);
if($conn->connect_error){
    die("Connection failed".$conn->connect_error);
}

if(!empty($_SESSION["user_id"])){
    header("location: profile.php");
}

if(isset($_POST["signup"])){
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirmPassword"];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);
    
    if(mysqli_num_rows($result) == 1) {
        $message = 'Username or email has already taken';
    }
    else{
        $query = "INSERT INTO users (email, password) VALUES('$email', '$password')";
            mysqli_query($conn, $query);
            echo '<script> window.location.href = "login.php";
            alert ("Sign Up successful")</script>';
    }
}
?>

<style>
  body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }

  .signup-container {
      margin: auto;
      width: 380px;
      min-height: auto;
      padding: 50px 40px;
  }

  .signup-container img {
      display: block;
      margin: 0 auto 10px;
  }

  .signup-container h2 {
      text-align: center;
      margin-bottom: 20px;
  }

  .signup-container label {
      margin-top: 10px;
      font-weight: bold;
  }

  .btn-signup {
      font-weight: 600;
      margin-top: 20px;
      width: 100%;
      padding: 8px;
      background-color: #222;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
  }

  .btn-signup:hover {
      background-color: #D7E8FF;
      color: black;
      transition: background-color 0.3s ease, color 0.3s ease;
  }

  .links {
      text-align: center;
      margin-top: 15px;
  }

  .links a {
      text-decoration: none;
      font-weight: 600;
      color: #007bff;
  }

  input {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border-radius: 5px;
      border: 1px solid #ccc;
  }
</style>

<body>
    <?php include 'header.php'; ?>

    <div class="signup-container">
        <img src="images/user-pen.svg" alt="Sign Up" width="40" height="40">

        <h2>Sign Up</h2>

        <form action="" method="post">
          <label for="email" >Email</label>
          <input type="text" id="email" name="email" required>
      
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required>
          

          <label for="confirmPassword">Confirm Password</label>
          <input type="password" id="confirmPassword" name="confirmPassword" required>
          <div class="text-danger small" id="passwordError"></div>

          <button class="btn-signup" type="submit">Sign Up</button>
        </form>

        <div class="links">
            <p>Have an account? <a href="login.php">Log in</a></p>
        </div>
    </div>


    <!--  client-side validation -->
    <script>
        document.querySelector("form").addEventListener("submit", function (e) {
            const pw = document.getElementById("password").value;
            const confirm = document.getElementById("confirmPassword").value;
            const error = document.getElementById("passwordError");

            if (pw !== confirm) {
                e.preventDefault();
                error.textContent = "Passwords do not match.";
            } else {
                error.textContent = "";
            }
        });
    </script>
    <?php include 'footer.php'; ?>

</body>