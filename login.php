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

if(isset($_POST["login"])){
    $email = $_POST["email"];
    $password = $_POST["password"];
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql); 
    $row = mysqli_fetch_assoc($result);

    if (mysqli_num_rows($result) == 1) {
        if ($password == $row["password"]) {
            $_SESSION["user_id"] = $row["id"];
            header("location: index.php");
        }
        else {
            $message = 'Wrong password';
        }
    }
    else {
        echo  '<script>
                    alert("User is not registered");
                    window.location.href = "sign_up.php";
                </script>';
    }

}
?>

<style>
  body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }

  .login-container {
      margin: auto;
      width: 380px;
      min-height: auto;
      padding: 50px 40px;
  }

  h2 {
      text-align: center;
      margin-bottom: 20px;
  }

  label {
      margin-top: 10px;
      display: block;
      font-weight: bold;
  }

  input {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border-radius: 5px;
      border: 1px solid #ccc;
  }

  .btn-login {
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

      .btn-login:hover {
          background-color: #D7E8FF;
          color: black;
          /* opacity: 0.8; */
          transition: background-color 0.3s ease, color 0.3s ease;
      }

  .login-container img {
      display: block;
      margin: 0 auto;
      margin-bottom: 10px;
      
  }

  .message {
      text-align: center;
      margin-top: 15px;
      color: green;
  }

  .error {
      text-align: center;
      margin-top: 15px;
      color: red;
  }

  .links {
      text-align: center;
      margin-top: 15px;
  }


  .links a {
      text-decoration: none;
      font-weight: 600;
      color: black;
  }

  .links p a {
      color: #007bff;
  }
</style>

<body>
    <?php include 'header.php'; ?>
    <div class="login-container">
        <img src="images/log-in.svg" alt="Login" width="40" height="40">

        <h2>Login</h2>

        <form action="" method="POST">
            <label for="email">Email</label>
            <input id="email" name="email" type="text" required>

            <label for="password">Password</label>
            <input id="password" name="password" type="password" required>

            <button class="btn-login" type="submit" name="login">Login</button>

            <div class="error">
                <!-- Display login error message here -->
            </div>

            <div class="message">
                <!-- Display success message here -->
            </div>

            <div class="links" style="text-align: center;">
                <a href="forgot-password.php">Forgot Password?</a>

                <br><br><br>

                <p>Don't have an account?
                    <a href="signup.php">Sign up</a>
                </p>
            </div>
        </form>
    </div>
    <?php include 'footer.php'; ?>

</body>