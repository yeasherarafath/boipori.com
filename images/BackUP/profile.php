<?php session_start();
?>
	<?php 
	    		if(isset($_SESSION['status'])){
	        		if($_SESSION['status'] == "on"){
	        			$email = $_SESSION['email'];
	        						$db = mysqli_connect("localhost", "id11408099_filmactionbd","filmactionbd@gmail.com", "id11408099_users");
	    $sql = "SELECT * FROM `student_info` WHERE email = '$email'";
	    $result = mysqli_query($db, $sql);
	    $ok = mysqli_fetch_array($result);

	        		}
	    		}?>
<!DOCTYPE html>
<html>
<head>
	<title>Profile</title>
	<link rel="stylesheet" type="text/css" href="style.css" />
</head>
<body>
    <body>

	    <div id = "header">
	    	<a href="index.php"><img src="images/logo/logo1.png" height="70" width="70" style = "float: left;"/></a>
	    	<div id = "search_box">
          <form action="search_result.php" method = "GET">
            
<input type="ala" name="oka" placeholder="Search" placeholder="Search" Value="search">
            <input type="submit" name="submit"   style = "background-color: white;">


	    	<?php 
	    		if(!isset($_SESSION['status']) or $_SESSION['status'] == 'off'){
	        			echo "
	    				<span style = 'float: right; padding: 5px; border: 1px solid #e7e2e2;margin: 5px;'>

	    				<a href = 'registration.php' style = 'text-decoration: none; color: white;'>Registration</a>
	    			</span>
	        			 <span style='float: right; padding: 5px; border: 1px solid #e7e2e2; margin: 5px;'>
	    				<a href = 'login.php' style = 'text-decoration: none; color: white;'>LogIn</a>
	    			</span>";
	    			
	    		}
	    		else{
	    			$email = $_SESSION['email'];
	    			echo "</span>
	        			 <span style='float: right; padding: 5px; border: 1px solid #e7e2e2; margin: 5px;'>
	    				<a href = 'log_out.php' style = 'text-decoration: none; color: white;'>LogOut ($email)</a>
	    			</span>";
	    		}
	    	?>


	    			<br />

	    			<span id = "ran_qac" style = "font-size: 13px; font-family: Segoe Script"></span>
	    		</form>
	    	</div>	<font color="#968A8A" face="Quantico">

	    	<?php 
	    		if(isset($_SESSION['status'])){
	        		if($_SESSION['status'] == "on"){
	        			$email = $_SESSION['email'];
	        			$img= 'images/users_images/'.$ok['image_name'];
	        			echo "<img src = '$img' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/> <ul style = 'text-align: center;'><li><a href = 'index.php' style = 'color: white; text-decoration: none;'>Home</a></li><li><a href = 'profile.php' style = 'color: white; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: white; text-decoration: none;'>Contact</a></li></ul>";
	    			}
	    		}
	    	?>
	    </div>

	    	<div id = "h1" style = "margin: 5px 0px 5px 0px;">
				<div id = "h1" style = "margin:100px; margin-left: 23%; text-align: center; width: 50%;">
					<div id ="mindiv">
	<a class="add-to-cart-btn" href="edit_profile.php">Edit Profile</a>
	<a class="add-to-cart-btn" href="delete_profile.php">Delete Profile</a>
</div>
					<?php
		$key = array("first_name", "last_name", "email", "department", "roll", "phone_number", "address", "gender", "date_of_birth");
	    $email = $_SESSION['email'];
		$db = mysqli_connect("localhost", "id11408099_filmactionbd","filmactionbd@gmail.com", "id11408099_users");
	    $sql = "SELECT id FROM `student_info` WHERE email = '$email'";
	    $result = mysqli_query($db, $sql);
	    $ok = mysqli_fetch_array($result);
		echo '<div id = "title"><b>Profile</div>';
		echo ' ID----> <font face=consolas> #User</b>'.$ok['id'].'</font>';
		?>
					
	<?php
		$key = array("first_name", "last_name", "email", "department", "roll", "phone_number", "address", "gender", "date_of_birth");
		$list = array("First Name", "Last Name", "Email", "Department", "Roll", "Phone Number", "Address", "Gender", "Date of birth");
		implode( $list);
	    $email = $_SESSION['email'];
	    $sql = "SELECT * FROM student_info WHERE email ='$email'";
		$db = mysqli_connect("localhost", "id11408099_filmactionbd","filmactionbd@gmail.com", "id11408099_users");
		$x =mysqli_query($db, $sql);
		$profile = mysqli_fetch_array($x);
		$c = 1;
		$img = 'images/users_images/'.$profile['image_name'];
		echo "<div id = 'r1'><img src = $img  width = 150 height = 150></div>";
		foreach($key as $value){
			if($c%2 == 0){
				$r = "r1";
			}
			else{
				$r = "r2";
			}
			echo "<div id = '".$r."'>";
			echo $list[$c-1];
			echo " : ".$profile[$value]."</div>";
			$c += 1;
		}	
	?>
				</div>
			</div>

</font>
</body></body></html>
<div id ="payment-icon">
	<font face="Arial">We accept payment via</font>
	<img style="width: 30px" src="images/payment/cod.webp">
	<img style="width: 55px" src="images/payment/bkash.webp">
	<img style="width: 60px" src="images/payment/visa.webp">
	<img style="width: 40px" src="images/payment/master-card.webp">
	<img style="width: 50px" src="images/payment/rocket.webp">
	</div>
	  <div id = "footer">
	
	<font color="white" face="arial">
	    	<strong><a href="contact.php">Contact</a></strong>
	    	<strong><a href="terms.php#tos">Terms of Service</a></strong>
	    	<strong><a href="terms.php#Returns">Return Policies</a></strong>
	    	<strong><a href="terms.php#refund">Refund Policy</a></strong>
	    	<br /></font>
	    	<strong>Dhaka Polytechnic Institute</strong>
	    	<br />
	    	<strong>All Rights Reserves (<?php echo "2017 - ".date("Y"); 
	    	
	    	?>)</strong>
	    </div>


<?php if (!isset($_SESSION['status'])) header("location: index.php") ?>
</body>
</html>