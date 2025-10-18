<?php session_start();
?>
	<?php 
	    		if(isset($_SESSION['status'])){
	        		if($_SESSION['status'] == "on"){
	        			$email = $_SESSION['email'];
	        						$db = mysqli_connect("localhost", "id11408099_filmactionbd","filmactionbd@gmail.com", "id11408099_users");
	    $sql = "SELECT * FROM student_info WHERE email = '$email'";
	    $result = mysqli_query($db, $sql);
	    $ok = mysqli_fetch_array($result);
	        		}
	    		}?>
<!DOCTYPE html>
<html>
<head>
	<title>Return & Refund Policy</title>
	        <link rel="icon" type="image/png" sizes="64*64"  href="/images/logo/favicon.png">

	<link rel="stylesheet" type="text/css" href="style.css">
	<style>
		#rrs,
		{
			font-size: 20px;
		}

#tst
{
	display: inline;
	padding: 5px;

}
		#policies
		{
			padding-left: 120px;
			padding-right: 120px;

		}
		body
		{
			background-color: white;
		}
		h1
		{
			font-family: Verdana
		}
	</style>
</head>
<body>

	   <div id = "header">
	    	<a href="index.php"><img src="images/logo/logo1two.png" height="70" width="70" style = "float: left;"/></a>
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
	    	</div>	
<font color="#968A8A" face="Quantico">

	    	<?php 
	    		if(isset($_SESSION['status'])){
	        		if($_SESSION['status'] == "on"){
	        			$email = $_SESSION['email'];
	        			$admin = 'admin@boipori.com';
	        			if($email!=$admin)
	        			{
	        			    $img= 'images/users_images/'.$ok['image_name'] ;
	        				echo "<a href = 'profile.php'><img src = '$img' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <ul style = 'text-align: center;'><li><a href = 'index.php' style = 'color: white; text-decoration: none;'>Home</a></li><li><a href = 'profile.php' style = 'color: white; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: white; text-decoration: none;'>Contact</a></li></ul>";
	        			}
	        			else
	        			{
	        				echo "<a href = 'profile.php'><img src = 'images/users_images/$email.jpg' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <ul style = 'text-align: center;'><a href = 'index.php' style = 'color: white; text-decoration: none;'>Home</a></li><li><a href = 'profile.php' style = 'color: white; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: white; text-decoration: none;'>Contact</a></li><li><a href = 'db_manage.php' style = 'color: white; text-decoration: none;'>DB Manageme</a></li></ul>";
	        			}
	    			}
	    		}
	    	?></font>
	    </div>
<div id="policies">
<p>Thanks for shopping at yaadpi <br><p>

<font color="red" face="Bahnschrift">If you are not entirely satisfied with your purchase, we're here to help.</font>
<center>
<div id="tst"><a href="#tos" class="add-to-cart-btn">Terms</a></div>
<div id="tst"><a href="#Returns" class="add-to-cart-btn">Return</a></div>
<div id="tst"><a href="#refund" class="add-to-cart-btn">Refund</a></div>
<div id="tst"><a href="#shipping" class="add-to-cart-btn">Shipping</a></div>
<div id="tst"><a href="#contact" class="add-to-cart-btn">Contact</a></div>
</center>


	<div id="rrs">
<h1 id="tos">Terms of Service</h1>
<hr>
<font color="#968A8A" face="Quantico">
	<li>
Last modified: November 01, 2019
Welcome to Boipori. Boipori.com provides website features and other products and services to you when you visit or shop at Boipori.com.
By using Boipori Services, you agree to these conditions. Please read them carefully.
By subscribing to or using any of our services you agree that you have read, understood and are bound by the Terms, regardless of how you subscribe to or use the services.
In these Terms, references to "you", "User" shall mean the user end, "Service Providers" mean independent third party service providers, and "we", "us" and "our" shall mean Boipori Web Services Limited, its franchisor, affiliates and partners.
<br></font>
</div>
<div id="rrs">
<h1 id="Returns">Return</h1>
<hr>
<font color="#968A8A" face="Quantico">
<li>You have 3 calendar days to return an item from the date you received it.</li><br>

<li>To be eligible for a return, your item must be unused and in the same condition that you received it.</li><br>

<li>Your item must be in the original packaging.</li><br>

<li>Your item needs to have the receipt or proof of purchase.</li><br></font>
</div>
<div id="rrs">
<h1 id="refund">Refunds</h1>
<hr>
<font color="#968A8A" face="Quantico">

<li>Once we receive your item, we will inspect it and notify you that we have received your returned item.</li><br>

<li> We will immediately notify you on the status of your refund after inspecting the item.</li><br>

<li>If your return is approved, we will initiate a refund to your credit card (or original method of payment). </li><br>

<li>You will receive the credit within a certain amount of days, depending on your card issuer's policies.</li><br>
</font>
</div>
<div id="rrs">
<h1 id="shipping">Shipping</h1>
<hr>
<font color="#968A8A" face="Quantico">

<li>You will responsible for paying your own shipping costs for returning your item. Shipping

costs are nonrefundable.</li><br>

<li>If you receive a refund, the cost of return shipping will be deducted from your refund.</li><br>
</div></font>
<h1 id="contact">Contact Us</h1>
<hr><div id="rrs">
	<font color="#968A8A" face="Quantico">

	If you have any questions on how to return your item to us, <a href="contact.php">contact us</a>.</font>
</div>
</li> </div></div></div></p></div></body>
</html>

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