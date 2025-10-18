









<!DOCTYPE html>

<html>

<head>

    <title>Registration</title>

    <link rel="stylesheet" type="text/css" href="style.css" />

            <link rel="icon" type="image/png" sizes="16*16"  href="/images/logo/favicon.png">



</head>

<body>

    <div id = "header">

        <a href="index.php"><img src="images/logo/logo1two.png" height="70" width="70" style = "float: left;"/></a>

            <div id = "search_box">

                <form action="search_result.php" method = "POST">

                    <input type="ala" name="oka" placeholder="Search">

                    <input type="submit" name="submit" value = "Search" style = "background-color: white;">





            <?php 

                if(!isset($_SESSION['status']) or $_SESSION['status'] == 'off'){

                        echo "

                        <span style = 'float: right; padding: 5px; border: 1px solid #e7e2e2;margin: 5px;'>



                        <a href = 'login.php' style = 'text-decoration: none; color: white;'>LogIn</a>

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



            <div id = "h1" style = "margin: 5px 0px 5px 0px;">

                <div id = "h1" style = "margin:100px; margin-left: 23%; text-align: center; width: 50%;">

                    <div id = "title"><b>Registration</b></div>

                    <form method="post" action = "registration_success.php" enctype="multipart/form-data">

                        <input type="hidden" name="size" value="1000000">

                        <div id = "r1">First Name : <input type="text" name="first_name"/></div>

            

                        <div id = "r2">Last Name : <input type="text" name="last_name"/></div>

              

                        <div id = "r1">Email : <input type="email" name="email"/></div>

                 

                        <div id = "r2">Department : <input type="text" name="department"/></div>

                

                        <div id = "r1">Roll No : <input type="number" name="roll"/></div>

                    

                        <div id = "r2">Phone Number : <input type="number" name="phone_number"/></div>

                  

                        <div id = "r1">Address : <input type="text" name="address"/></div>

                   

                        <div id = "r2">Gender : <input  required="" type="radio" name="gender" value="male" /> Male : <input type="radio" name="gender" value="female" /> Female</div>

                   

                        <div id = "r1">Date of birth (please use this formate : '5/4/1995') : <input type="text" name="date_of_birth"/> </div>

                    

                        <div id = "r2">Password : <input type="password" name="password"/></div>

                    

                        <div id = "r1">Confirm password : <input type="password" name="confirm_password"/></div>

             

                        <div id = "r2">Select Image : <input type="file"  name="image"/></div>
            <div id = "r1"><input type="radio" value="1"  name="tos"/>I agree to the <a href="http://127.0.0.1/tops/terms.php#tos">Terms & Codition</a></div>
            <div id = "r1"><input type="radio" value="1" name="pp"/>I agree to the <a href="http://127.0.0.1/tops/terms.php">Privacy Policies</a></div>
                        

                        <div id = "r1"><input type="submit" name="registration" value = "Register"></div>

                    </form>

                </div>

            </div>



        



    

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