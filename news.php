<?php session_start();
?>

<!DOCTYPE html>
<html>
<head>
	<title>News</title>
	        <link rel="icon" type="image/png" sizes="16*16"  href="/images/logo/favicon.png">
            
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
		#news
		{
			padding-left: 120px;
			padding-right: 120px;

		}
		body
		{
			background-color: #F8F9FA;
		}
		h1
		{
			font-family: Verdana
		}
		#block
		{
			border: 2px solid #838181;
			border-radius: 8px;
			width:1090px;
			padding-left: 2px;
			padding-right: 2px;
			background-color:white;
		}
	
	</style>
</head>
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
	    	</div>	

	    	<?php 
	    		if(isset($_SESSION['status'])){
	        		if($_SESSION['status'] == "on"){
	        			$email = $_SESSION['email'];
	        			$admin = 'admin@boipori.com';
	        			if($email!=$admin)
	        			{
	        				echo "<a href = 'profile.php'><img src = 'images/users_images/$email.jpg' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <ul style = 'text-align: center;'><li>Home</li><li><a href = 'profile.php' style = 'color: white; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: white; text-decoration: none;'>Contact</a></li></ul>";
	        			}
	        			else
	        			{
	        				echo "<a href = 'profile.php'><img src = 'images/users_images/$email.jpg' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <ul style = 'text-align: center;'><li>Home</li><li><a href = 'profile.php' style = 'color: white; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: white; text-decoration: none;'>Contact</a></li><li><a href = 'db_manage.php' style = 'color: white; text-decoration: none;'>DB Manageme</a></li></ul>";
	        			}
	    			}
	    		}
	    	?>
	    </div>
<div id="news">
<p>Thanks for shopping at yaadpi <br></p>

<center>
<div id="tst"><a href="#cf" class="add-to-cart-btn">Contact Form</a></div>
<div id="tst"><a href="#pi" class="add-to-cart-btn">Profile Image</a></div>
<div id="tst"><a href="#qr" class="add-to-cart-btn">QR Removed</a></div>
<div id="tst"><a href="#bs" class="add-to-cart-btn">Book Show</a></div>
</center>

<div id="block">
<center> <h1 id="qr">Upcomming Futures</center>
<font color="red" face="Bahnschrift">Last modified: November 08, 2019
</font>
<hr>

<font color="#968A8A" face="Quantico">
	<li1>
We are Going Add our New Email for users to Connect with us easily :)
<br></div></li></li1></font>
<div id="rrs"><div id="block">
<center> <h1 id="cf">Update: User Friendly Contact Form</center>
<font color="red" face="Bahnschrift">Last modified: November 05, 2019
</font>
<hr>


<font color="#968A8A" face="Quantico">
	<li1>
We Have Updated Contact Form For Users. Ex: For Logged In Users Contact forms <b>Full Name</b>,<b>E-mail</b>,<b>Phone Number</b> Field Will Be Filled Up Automatically</li>- <font color="red" face="Bahnschrift">Modified: November 01, 2019
</font>
<br>

If User Get 0 Result From Search Result Page and Click "<b>Contact Us</b>" Button, Contact Us page's Subject Menu and Message Field Will Be Filled Up Automatically <img  style="vertical-align:middle;"src="https://yaadpi.000webhostapp.com/images/logo/search_0_found.JPG">
Because We Want to Make our Costumer Happy - <font color="red" face="Bahnschrift">Modified: November 05, 2019
</font>
<br></div></li>
</div>
</font>


<div id="block">
<center> <h1 id="qr">Update1: User QR Image Removed</center>
<font color="red" face="Bahnschrift">Last modified: November 04, 2019
</font>
<hr>

<font color="#968A8A" face="Quantico">
	<li1>
We Have Removed User QR Image From Our Site For Security Issue. <img  style="vertical-align:middle;"src="https://yaadpi.000webhostapp.com/images/logo/qr-removed.JPG"></li>
<br></div></li></li1></font>





<div id="block">
<center> <h1 id="pi">Update3: Profile Image update</center>
<font color="red" face="Bahnschrift">Last modified: November 06, 2019
</font>
<hr>

<font color="#968A8A" face="Quantico">
	<li1>
		Now Our User Can Change Their Porfile Image From Edit Profile Page
</li>- <font color="red" face="Bahnschrift">Modified: November 06, 2019</font><br>
	Now New Users Can Skip Profile Image in Registration Form.- <font color="red" face="Bahnschrift">Modified: November 03, 2019
<br></div></li></li1></font>




<div id="block">
    <font color=black>
<center> <h1 id="bs">Update4: New Book Show</center></font>
<font color="red" face="Bahnschrift">Last modified: November 06, 2019
</font>
<hr>
<font color="#968A8A" face="Quantico">
	<li1>
	    We Have changed Our Book Showing System Now You Can Show Our Latest Book in First Row <br><img  style="vertical-align:middle; width:1091px;"src="https://yaadpi.000webhostapp.com/images/logo/book show updt.JPG
">
</li>- <font color="red" face="Bahnschrift">Modified: November 06, 2019</font><br>
<br></div></li></li1></font>


</div>

</div></div></body>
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