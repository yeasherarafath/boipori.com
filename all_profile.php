<?php session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<title>login</title>
		<link rel="stylesheet" type="text/css" href="style.css" />

</head>
<body><center>
	<div id="okaaa">
	<?php
		$key = array("id", "first_name", "last_name", "email", "department", "roll", "phone_number", "address", "gender", "date_of_birth");
		$db = mysqli_connect("databases.000webhost.com
", "id11408099_filmactionbd ","filmactionbd@gmail.com", "id11408099_users");
		$sql = "SELECT * FROM `student_info`";
		$c = 1;
		$result = mysqli_query($db, $sql);
		while($row = mysqli_fetch_array($result)){
			echo "<img src = 'images/users_images/".$row['email'].".jpg' height = '150' width = 150/><br />";
			foreach($key as $value){
				if($c%2 == 0){
				$r = "r1";
			}
			else{
				$r = "r2";
			}
			echo "<div id = '".$r."'>$value : $row[$value]</div>";
			$c += 1;
			}
			echo "<br />";
		}


	?>

	</div></center>
</body>
</html>