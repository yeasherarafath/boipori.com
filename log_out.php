<!DOCTYPE html>
<html>
<head>
	<title>Log Out</title>
</head>
<body>
<?php session_start();
unset($_SESSION['status']);
unset($_SESSION['email']);
header("location:index.php");
?>
</body>
</html>
