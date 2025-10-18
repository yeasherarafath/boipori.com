<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<title>Log Out</title>
</head>
<body>
<?php
$email = $_SESSION['email'];
$sql = "SELECT * FROM `student_info` WHERE email = '$email'";
			$db = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");
			$result = mysqli_query($db, $sql);
	    $ok = mysqli_fetch_array($result);
	    $profile = $ok;
	    $name =$profile["first_name"]." ".$profile["last_name"] ;
	    $date = date("d-m-Y");
	    $day = date("l");
	    $time  =date("h:i:sa");
	$myfile = fopen("log.php", "a");
fwrite($myfile,"<tr><td> ".$name."</td><td> Logged Out</td><td> ".$day." </td><td> ".$date." </td><td> ".$time."</td><br>".PHP_EOL);unset($_SESSION['status']);
unset($_SESSION['email']);
echo "<script>
    window.location = 'index.php';
</script>";
?>
</body>
</html>
