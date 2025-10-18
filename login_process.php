<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
	<title>logIn</title>
</head>
<body>
	<div id="Errchk">

	<?php
		if(isset($_POST['email']) and isset($_POST['password'])){
			$email = $_POST['email'];
			$password = $_POST['password'];
			#echo $password;
			$sql = "SELECT * FROM `student_info` WHERE email = '$email' AND password = '$password'";
			$db = mysqli_connect("databases.000webhost.com
", "id11408099_filmactionbd	","filmactionbd@gmail.com", "id11408099_users");
			$result = mysqli_query($db, $sql);
	    $ok = mysqli_fetch_array($result);
	    #echo $ok['password'];

			if($email == $ok['email'] && $password == $ok['password'] && $email!= NULL && $password != NULL)
			{

        $_SESSION['status'] = "on";
        $_SESSION['email'] = $_POST['email'];
      
				header('Refresh: 1.5;URL=index.php');
				echo "<div id='Errchk'><br><center> <img src=images/logo/success.gif > </center></div>";
			}
			else{
				header('Refresh: 5;URL=index.php');
				echo "<div id='Errchk'>Wrong Input<br> You Will Redirect Within <img src=images/logo/timer.gif width=2% height=2%> Sec</div>";

				
			}
		}
		else{
			echo "error!";
		}

		if(isset($_SESSION['status']) and $_SESSION['status'] == "on"){
			#header("location: index.php");
		}

	?>
</div>
</body>
</html>