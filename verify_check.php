
<!DOCTYPE html>
<html>
<head>
	<title>Verify check</title>
	    <link rel="stylesheet" type="text/css" href="style.css" />

</head>
<body>
<?php session_start(); ?>

<?php
$db = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");

if(isset($_POST['V_check']))
			{
				
				$email = $_POST['email'];
				$vc = $_POST['vvcc'];
				$sql = "SELECT verification_code FROM `student_info` WHERE email = '$email'";
			$db = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");
			$result = mysqli_query($db, $sql);
			$ok = mysqli_fetch_array($result);
			if($ok['verification_code']==$vc)
			{
				echo "string ".$ok['verification_code']." ".$vc." email ".$email;
				echo "<form action='verify_check.php' method='POST'>
						<div id = 'l1'>Email<input type='email' name='email' value=$email></div>

					<div id = 'l1'>Password<input type='Password' name='pass'/></div>
					<div id = 'l1'>Confirm Password<input type='Password' name='cpass'/></div>
												<div id = 'l1'><input type='submit' name='change_p' value='Change Password'/></div>


	
	
	
</form>";

			
			}
			
			}
			
if(isset($_POST['change_p']))
{
	if($_POST['pass']==$_POST['cpass'])
	{
		$email = $_POST['email'];
		$pass  =($_POST['pass']);
		$updt = "UPDATE student_info SET password='$pass' WHERE email='$email'";
		if(mysqli_query($db, $updt))
		{
			$_SESSION['status'] = "on";
        $_SESSION['email'] = $_POST['email'];
			echo "Password Updated";
			header('Location:index.php');
		}

	}
	else
	{
		echo "Password Not matched";
	}
}

?>
</body>
</html>
