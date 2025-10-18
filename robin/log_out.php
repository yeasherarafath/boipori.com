<!DOCTYPE html>
<html>
<head>
	<title>Log Out</title>
</head>
<body>
<?php session_start();
$email = $_SESSION['email'];
$sql = "SELECT * FROM `student_info` WHERE email = '$email'";
			$db = mysqli_connect("sql204.epizy.com", "epiz_33827072","robin123", "epiz_33827072_users");
			$result = mysqli_query($db, $sql);
	    $ok = mysqli_fetch_array($result);
	    $profile = $ok;
	    $name =$profile["first_name"]." ".$profile["last_name"] ;
	    $date = date("d-m-Y");
	    $day = date("l");
	    $time  =date("h:i:sa");
	$myfile = fopen("log.php", "a");
fwrite($myfile,$html."<tr><td> ".$name."</td><td> Log Out</td><td> ".$day." </td><td> ".$date." </td><td> ".$time."</td><br>".PHP_EOL);
unset($_SESSION['status']);
unset($_SESSION['email']);
header("location:index.php");
?>
</body>
</html>
