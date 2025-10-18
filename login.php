<!DOCTYPE html>
<html>
<head>
	<title>Log In</title>
	<link rel="stylesheet" type="text/css" href="style.css" />
	        <link rel="icon" type="image/png" sizes="16*16"  href="/images/logo/favicon.png">
	            <script src="https://www.google.com/recaptcha/api.js" async defer></script>


</head>
<body>
	<div id = "header">
	    <a href="index.php"><img src="images/logo/logo1two.png" height="70" width="70" style = "float: left;"/></a>
	    	<div id = "search_box">
	    		<form action="search_result.php" method = "GET">
	    			<input type="ala" name="search" value="search" /> 
	    			<input type="submit" name="submit" value = "Search" style = "background-color: white;">


	    	<?php 
	    		if(!isset($_SESSION['status']) or $_SESSION['status'] == 'off'){
	        			echo "
	    				<span style = 'float: right; padding: 5px; border: 1px solid #e7e2e2;margin: 5px;'>

	    				<a href = 'registration.php' style = 'text-decoration: none; color: white;'>Registration</a>
";
	    			
	    		}
	    		else{
	    			echo "</span>
	        			 <span style='float: right; padding: 5px; border: 1px solid #e7e2e2; margin: 5px;'>
	    				<a href = 'log_out.php' style = 'text-decoration: none; color: white;'>LogOut</a>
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
	        			echo "<ul style = 'text-align: center;'><li>Home</li><li>Profile</li><li>Notification</li><li>Request</li></ul>";
	    			}
	    		}
	    	?>
	    </div>

<div id = "" style = "margin: 5px 0px 5px 0px;">
				<div id = "" style = "margin:100px; margin-left: 23%; text-align: center; width: 50%; background-color: white;  opacity: 0.9; border-radius: 20px;height: 200px;
">
					<div id = "title"><b>LogIn</b></div>
					<form action='login_process.php' method='POST'>
						<div id = 'l1'>Email : <input type='email' name='email'/></div>
						<div id = 'l1'>Password : <input type='password' name='password'/>
                        <br>
						<a href="verify.php">Forget Password</a>
                        </div>
						      <!--<div class="g-recaptcha" data-sitekey="6LdPrsAUAAAAAHJ1bBPnAVbwiuuSCXsbBNG3Zdy1"></div> -->

						<div id = 'l1'><input type='submit' name='submit' value='LogIn' style="float: right; border: 1px solid #e7e2e2; font-size: 15px;" /></div>
					</form>
				</div>
			</div>
	    
	<?php
 
  function reCAPTCHA()
  {
      if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response']))
  {
        $secret = 'your_actual_secret_key';
        $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret.'&response='.$_POST['g-recaptcha-response']);
        $responseData = json_decode($verifyResponse);
        if($responseData->success)
        {
            return 1;
        }
        else
        {
            return 0;
        }
   }
  }
  
  


?>
</body>
</html>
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