
<?php
session_start();

include("../loginpage/connecttodb.php");

if(isset($_POST['loginadmin']) && isset($_POST['email']) && isset($_POST['pass']))
{
$email=htmlspecialchars(trim(strip_tags( addslashes( $_POST['email']))));
$password= $_POST['pass'];

$sql = "SELECT * FROM admins WHERE email ='$email' AND password ='$password' ";
$exec_sql = mysqli_query($connect , $sql);
$row_sql = mysqli_fetch_array($exec_sql);

if($row_sql == null){
	$result="nom ou Le mot de passe que vous avez saisi est incorrect";
}else{
	$name = $row_sql['firstname'];
	$_SESSION['admin_name'] = $name;
	header("location:../admin/admin.php");
}
	
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
	<title>Admin page</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">

</head>
<body>
	
	<div class="limiter">
		<div class="container-login100" style="background-image: url('images/bg-01.jpg');">
			<div class="wrap-login100 p-t-30 p-b-50">
				<span class="login100-form-title p-b-41">
					Admin Login
				</span>
				<form class="login100-form validate-form p-b-33 p-t-5" method="post"> 

					<div class="wrap-input100 validate-input" data-validate = "Enter username">
						<input class="input100" type="text" name="email" placeholder=" Email ">
						<span class="focus-input100" data-placeholder="&#xe82a;"></span>
					</div>

					<div class="wrap-input100 validate-input" data-validate="Enter password">
						<input class="input100" type="password" name="pass" placeholder="Password">
						<span class="focus-input100" data-placeholder="&#xe80f;"></span>
					</div>
					<br>
					<center><div><?php   if(isset($_POST['loginadmin'])){echo $result ;}    ?></div></center>
					<div class="container-login100-form-btn m-t-32"> 
						<button class="login100-form-btn" type="submit" name="loginadmin">
							Login
						</button>
					</div>

				</form>
			</div>
		</div>
	</div>
	

	<div id="dropDownSelect1"></div>
	

	<script src="js/main.js"></script>

</body>
</html>