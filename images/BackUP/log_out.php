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
unset($_SESSION['status']);
unset($_SESSION['email']);
echo "<script>
    window.location = 'index.php';
</script>";
?>
</body>
</html>
