<?php
if(isset($_POST['change_p']))
{
	if($_POST['pass']==$_POST['cpass'])
	{
		$updt = "UPDATE student_info SET verification_code='$v_c' WHERE email='$email'";
		if(mysqli_query($db, $updt))
		{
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