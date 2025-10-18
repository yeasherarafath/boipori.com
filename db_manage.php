<?php session_start();

?>



<!DOCTYPE html>

<html>

<head>

    <title>Book Add (For Administrator)</title>

            <link rel="icon" type="image/png" sizes="16*16"  href="/images/logo/favicon.png">



    <link rel="stylesheet" type="text/css" href="style.css" />

</head>

<body>

    <div id = "header">

        <a href="index.php"><img src="images/logo/logo1.png" height="70" width="70" style = "float: left;"/></a>

            <div id = "search_box">

            <form method="post" action = "db_manage.php" enctype="multipart/form-data">

                    <input type="ala" name="oka" placeholder="Search">

                    <input type="submit" name="submit" value = "Search" style = "background-color: white;">



<font color="black">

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

            ?></font>







                    <br />



                    <span id = "ran_qac" style = "font-size: 13px; font-family: Segoe Script"></span>

                </form>

            </div>  



        </div><font color="#968A8A" face="Quantico">



<?php

if(isset($_SESSION['status']))

{

    $admin = 'admin@boipori.com';

if($email!=$admin)

                        {

                            echo "<a href = 'profile.php'><img src = 'images/users_images/$email.jpg' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <font color=black><ul style = 'text-align: center;'><li>Home</li><li><a href = 'profile.php' style = 'color: black; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: black; text-decoration: none;'>Contact</a></li></ul></font>";

                        }

                        else

                        {

                            echo "<a href = 'profile.php'><img src = 'images/users_images/$email.jpg' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <ul style = 'text-align: center;'><li>Home</li><li><a href = 'profile.php' style = 'color: black; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: black; text-decoration: none;'>Contact</a></li><li><a href = 'admin_tool.php' style = 'color: black; text-decoration: none;'>Admin Tool</a></li></ul>";

                        }

}

?></font>

            <div id = "h1" style = "margin: 5px 0px 5px 0px;">



                <div id = "h1" style = "margin:100px; margin-left: 23%; text-align: center; width: 50%;">

<div id = "Admin_Errchk">

<?php if (!isset($_SESSION['status'])) 

{

    echo '<div id="Admin_Errchk"><center><font color=white>You are Not Logged IN, You will be redirected with in <img src=images/logo/timer.gif width=2% height=2%> Sec</font></center></div>';

  echo "<script>

         setTimeout(function(){

            window.location.href = 'index.php';

         }, 5000);

      </script>";

}

?>



                    <?php 

                if(isset($_SESSION['status'])){

                    if($_SESSION['status'] == "on"){

            

                                $email = $_SESSION['email'];

                                $admin = "admin@boipori.com";



                                if($email==$admin)

                                {

                                    echo '<font color=bl>You are admin <font color=white> <b>'.$admin.'</b></font></font>';



                                }

                                else

                                {

                                    header('Refresh: 5;URL=index.php');

                echo '<div id="Admin_Errchk"><font color=white>You Are Not Admin<br>You Are Getting Logged Out and Redirect Within <img src=images/logo/timer.gif width=2% height=2%> Sec</font></div>';

                unset($_SESSION['status']);

                                unset($_SESSION['email']);

                                    

                                }



                    }

                }

            ?></div>

            <?php

             ?>

                    <div id = "title"><b>Book Add (For Administrator)<br></b><?php 

                if(isset($_SESSION['status'])){

                    if($_SESSION['status'] == "on"){

                        $email = $_SESSION['email'];

                        echo "<img src = 'images/users_images/$email.jpg' width = 40;height = 40";

                    }

                }

            ?></div>

            <center>

                    

                    <form method="POST" action = "db_manage_success.php" enctype="multipart/form-data">

                        <input type="hidden" name="size" value="1000000">

                         <div id="r2">Table: <select name="tablea">

  <option type='table' selected hidden value >Select Table</option>

  <option type='table' name='historical'  value="historical">Historical</option>

  <option type='table' name='drama'  value="drama">Drama</option>

  <option type='table' name='computer_science' value="computer_science">Computer Science</option>

  <option type='table'  value="#">#</option>

   <option type='table'  value="#">#</option>

   <option type='table'  value="#">#</option>

   

</select>

</div>

                        <div id = "r1">Book Name : <input type="text" name="bookn"/></div>

            

                        <div id = "r2">Writter Name : <input type="text" name="Writter"/></div>

              

                        <div id = "r1">Description :  <textarea type='msg' rows="8" cols='60' name="des"></textarea></div>

                 

                        <div id = "r2">Select Image : <input type="file" required="" name="image"/></div>

                

                        <div id = "r1">Price : <input type="number" name="Price"/></div>

                    

                        <?php 

                        if(!isset($_SESSION['status']) || $_SESSION['email'] != $admin)

                            echo '<div id = "r1"><font color=red><input type="submit" name="" disabled value = "Add Book"></font></div>';

                        else

                        {

                            echo '<div id = "r1"><input type="submit" name="" value = "Add Book"></div>';

                        }

                        ?>



                    </form>

                </div>

            </div>

    



    

</body>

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