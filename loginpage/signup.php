
<?php
session_start();
include('connecttodb.php');

if(isset($_POST['submit2'])){
  $firstname =htmlspecialchars(trim(strip_tags( addslashes($_POST['firstname2'])))) ;
  $lastname =htmlspecialchars(trim(strip_tags( addslashes( $_POST['lastname2'])))) ;
  $email =htmlspecialchars(trim(strip_tags( addslashes( $_POST["email2"]))))     ;
  $phone =htmlspecialchars(trim(strip_tags( addslashes( $_POST['phone'])))) ;
  $password =sha1($_POST['password2']) ;
  // $hashed_password = password_hash($password, PASSWORD_DEFAULT);
  $_SESSION['name']=$firstname;
  $con1=" SELECT * FROM signup where email = '$email' limit 1 ";
  $coo=mysqli_query($connect,$con1);
  $row=mysqli_fetch_array($coo) ;
  if($row == null ){
    $query="INSERT INTO signup(firstname,lastname,email,phone,password) VALUES ('$firstname','$lastname' ,'$email' ,'$phone'  ,'$password')";
    mysqli_query($connect , $query);
    $resultsignup = " Registered successfully ";
    header('location:../front/index.php');
  }else{
         $resultsignup=" Erreur d'inscription, cet email existe déjà. ";
  }
};



?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <title>SignUp</title>
</head>
<body>
    <style>
        *{
            font-family: "Montserrat", sans-serif;
        }
        body{
          background-image: url(colombian-national-soccer-team-concept-still-life.jpg);
          background-size: cover;
        }
        input:hover{
          cursor: pointer;
        }
        .login-box {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 400px;
            padding: 40px;
            transform: translate(-50%, -50%);
            background: rgba(24, 20, 20, 0.987);
            box-sizing: border-box;
            box-shadow: 0 15px 25px rgba(0,0,0,.6);
            border-radius: 10px;
          }
          
          .login-box .user-box {
            position: relative;
          }
          
          .login-box .user-box input {
            width: 100%;
            padding: 10px 0;
            font-size: 16px;
            color: #fff;
            margin-bottom: 30px;
            border: none;
            border-bottom: 1px solid #fff;
            outline: none;
            background: transparent;
          }
          
          .login-box .user-box label {
            position: absolute;
            top: 0;
            left: 0;
            padding: 10px 0;
            font-size: 16px;
            color: #fff;
            pointer-events: none;
            transition: .5s;
          }
          
          .login-box .user-box input:focus ~ label,
          .login-box .user-box input:valid ~ label {
            top: -20px;
            left: 0;
            color: #bdb8b8;
            font-size: 12px;
          }
          
          .login-box form #sub {
            position: relative;
            display: inline-block;
            padding: 10px 20px;
            color: #ffffff;
            background-color: black;
            border: black;
            border-radius: 9px;
            box-shadow:0 0 5px #272727,
            0 0 25px #272727,
            0 0 50px #272727,
            0 0 100px #272727; ;
            font-size: 16px;
            text-decoration: none;
            text-transform: uppercase;
            overflow: hidden;
            transition: .5s;
            margin-top: 40px;
            letter-spacing: 4px
          }
          
          .login-box #sub:hover {
            background: #ff8000;
            color: #fff;
            border-radius: 5px;
          }
          
          .login-box #sub span {
            position: absolute;
            display: block;
          }
          
          @keyframes btn-anim1 {
            0% {
              left: -100%;
            }
          
            50%,100% {
              left: 100%;
            }
          }
          
          .login-box #sub span:nth-child(1) {
            bottom: 2px;
            left: -100%;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #ff8000);
            animation: btn-anim1 2s linear infinite;
          }
          #result{
            color : red ;
          }


          #btnlogin, #btnsignup{
            position: absolute;
            top: 10px;
            right: 10px;
            display: inline-block;
            padding: 10px 20px;
            color: #ffffff;
            background-color: black;
            border: black;
            border-radius: 9px;
            font-size: 16px;
            text-decoration: none;
            text-transform: uppercase;
            overflow: hidden;
            transition: .4s;
            letter-spacing: 4px;
           
          }
          #btnlogin a,
          #btnsignup a{
            color: white;
            text-decoration: none;
            display: inline-block;
            width: 100%;
          }
          #btnsignup{
            position: absolute;
            top: 10px;
            right:170px;
          }
          #btnsignup:hover , #btnlogin:hover{
            background: #ff8000;
            color: #fff;
            border-radius: 5px;
          }
    </style>
    <div class="login-box">
        <form action="signup.php" method="post">
          <div class="user-box">
            <input type="text" name="firstname2" required="">
            <label>First Name</label>
          </div>

          <div class="user-box">
            <input type="text" name="lastname2" required>
            <label>Last Name</label>
          </div>
          
          <div class="user-box">
            <input type="email" name="email2" required>
            <label>Email</label>
          </div>
          
          
          <div class="user-box">
            <input type="phone" name="phone" required>
            <label>Phone</label>
          </div>
          
          <div class="user-box">
            <input type="password" name="password2" required>
            <label>Password</label>
          </div><center>
            <p id="result"><?php if(isset($_POST['submit2'])){ echo $resultsignup;}  ?> </p>
          <input type="submit" value="Submit" id="sub" name="submit2"><span></span></a>      
        </center>
        </form>
      </div>
      <div>
        <button type="button" id="btnlogin"> <a href="login.php"> Log In   </a> </button>
        <button type="button" id="btnsignup"> <a href="signup.php"> Sign Up  </a></button>
      </div>
</body>
</html>