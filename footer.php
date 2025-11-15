<?php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION['loggedin']!=true){
header("location:login.php");
exit;
}
$servername = "localhost";
$username = "root";
$password = "";
$database = "users";

// Create a connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Die if connection was not successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> FOOTER </title>
    <!-- EXTERNAL LINKS -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Lato&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/footer.css">
</head>

<body>
    <footer>
        <section>    
            <div id="containerFooter">
                
                <div id="webFooter">
                    <h3> online store </h3>
                    <p> Buttons </p>
                    <p> Nav bar </p>
                    <p> Headers </p>
                    <p> Login-page </p>
                </div>
                <div id="webFooter">
                    <h3> helpful link </h3>
                    <p> home </p>
                    <p> about </p>
                    <p> contact </p>
                </div>
                <div id="webFooter">
                    <h3> Designers </h3>
                    <p> </p>
                    <p> Deepankar Sharma </p>
                    <p> Yash Yadav </p>
                    <p> Aaditya Arora </p>
                    <p> + many more </p>
                </div>
                <div id="webFooter">
                    <h3> address </h3>
                    <p> Derrabassi </p>
                    <p> tiet </p>
                    <p> cl 2 </p>
                    <p> baad main dekhte hai </p>
                </div>
            </div>
            <div id="credit"><a href="https://www.linkedin.com/in/deepankar-sharma-055967239/"> © Deepankar Sharma</a>  &nbsp&nbsp&nbsp |  &nbsp&nbsp&nbsp | &nbsp&nbsp&nbsp <a href="" target="_blank"> Elimentify </a></div>
        </section>

    </footer>

</body>
</html>