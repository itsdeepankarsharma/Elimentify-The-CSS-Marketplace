<?php
    $login=false;
    $showerror=false;
if($_SERVER["REQUEST_METHOD"]=="POST"){
	include 'partials/db_connect.php';
	if(isset( $_POST['usermail'])){
	$username = $_POST["username"];
    $password = $_POST["password"];
    $emailaddress = $_POST["usermail"];

    // Store the entered email address in case of error
    $emailInput = $emailaddress;

    // Check if email address is empty
    if (empty($emailaddress)||empty($password)||empty($username)) {
        $showerror = "Please provide your full details.";
    } else {
        // Validate email format
        if (!filter_var($emailaddress, FILTER_VALIDATE_EMAIL)) {
            $showerror = "Invalid email address format.";
        } else {
            $existSql = "SELECT * FROM `users` WHERE username='$username'";
            $result = mysqli_query($conn, $existSql);
            $numExistRows = mysqli_num_rows($result);

            if ($numExistRows > 0) {
                $showerror = "Username Already Exists";
            } else {
                $existSQL1 = "SELECT * FROM `users` WHERE emailaddress='$emailaddress'";
                $result1 = mysqli_query($conn, $existSQL1);
                $numExistRows1 = mysqli_num_rows($result1);

                if ($numExistRows1 > 0) {
                    $showerror = "Email address already exists in the database";
                } 
                else {
                    $sql = "INSERT INTO `users` (`username`, `password`, `emailaddress`, `dt`) VALUES ('$username', '$password', '$emailaddress', current_timestamp());";
                    $result = mysqli_query($conn, $sql);

                    if ($result) {
                        $showalert = true;
                    }
                }
            }
        }
    }
	}
	else{
    	$username=$_POST["username"];
    	$password=$_POST["password"];
        $sql="SELECT * FROM users WHERE username='$username' AND password='$password'";
        $result=mysqli_query($conn,$sql);
        $num=mysqli_num_rows($result);
        if($num==1){
            $login=true;
            session_start();
            $_SESSION['loggedin']=true;
            $_SESSION['username']=$username;
            header("location:index.php");
        }
		else{
		$showerror="Invalid Credentials SignIn to Access";
		}
	}
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="login.css">
  <title>Document</title>
</head>
<body>
  <h2>Sign in/up Form</h2>
<div class="container" id="container">
	<div class="form-container sign-up-container">
		<form action="login.php" method="POST">
			<h1>Create Account</h1>
			<span>or use your email for registration</span>
			<input type="text" placeholder="Name" id="username" name="username"/>
			<input type="email" placeholder="Email" id="usermail"  name="usermail"/>
			<input type="password" placeholder="Password" id="password" name="password" />
			<button>Sign Up</button>
		</form>
	</div>
	<div class="form-container sign-in-container">
		<form action="login.php" method="POST">
			<h1>Log in</h1>
			<span>or use your account</span>
			<input type="text" placeholder="Name" id="username"  name="username" />
			<input type="password" placeholder="Password" id="password" name="password" />
			<a href="#">Forgot your password?</a>
			<button>Sign In</button>
		</form>
	</div>
	<div class="overlay-container">
		<div class="overlay">
			<div class="overlay-panel overlay-left">
				<h1>Welcome Back!</h1>
				<p>To keep connected with us please login with your personal info</p>
				<button class="ghost" id="signIn">Sign In</button>
			</div>
			<div class="overlay-panel overlay-right">
				<h1>Hello, Friend!</h1>
				<p>Enter your personal details and start journey with us</p>
				<button class="ghost" id="signUp">Sign Up</button>
			</div>
		</div>
	</div>
</div>
<script src="login.js"></script>
</body>
</html>