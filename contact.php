<?php session_start(); ?>
<?php 
if(isset(($_GET['book'])) and isset(($_GET['sub'])))
{
  $book= $_GET["book"];
  $sub = $_GET["sub"];
}
else
{
  $book= "";
  $sub = "Select Subject";
}
?>
	<?php 
	    		if(isset($_SESSION['status'])){
	        		if($_SESSION['status'] == "on"){
	        			$email = $_SESSION['email'];
	        						$db = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");
	    $sql = "SELECT * FROM `student_info` WHERE email = '$email'";
	    $result = mysqli_query($db, $sql);
	    $ok = mysqli_fetch_array($result);
	        		}
	    		}?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact US</title>
 <link rel="stylesheet" type="text/css" href="style.css" />
                <link rel="icon" type="image/png" sizes="16*16"  href="/images/logo/favicon.png"></head>
<body>
    <div id = "header">
        <a href="index.php"><img src="images/logo/logo1two.png" height="70" width="70" style = "float: left;"/></a>
            <div id = "search_box">
                <form action="search_result.php" method = "GET">
                    <input type="ala" name="oka" placeholder="Search">
                    <input type="submit" name="submit" value = "Search" style = "background-color: white;">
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

    $db = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");

        $sql = "SELECT * FROM student_info WHERE email = '$email'";
        $result = mysqli_query($db, $sql);
        $row = mysqli_fetch_array($result);
    
            echo "</span>
                 <span style='float: right; padding: 5px; border: 1px solid #e7e2e2; margin: 5px;'>
              <a href = 'log_out.php' style = 'text-decoration: none; color: white;'>LogOut ($email)</a>
            </span>";
          }
        ?>


            <br />

            <span id = "ran_qac" style = "font-size: 13px; font-family: Segoe Script"></span>
          </form>
        </div>  <font color="#968A8A" face="Quantico">

        <?php 
          if(isset($_SESSION['status'])){
              if($_SESSION['status'] == "on"){
                $email = $_SESSION['email'];
                $admin = 'admin@boipori.com';
                if($email!=$admin)
                {
                    $img = $ok['image_name'];
                  echo "<a href = 'profile.php'><img src = 'images/users_images/$img' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <ul style = 'text-align: center;'>
                  <li><a href = 'index.php' style = 'color: white; text-decoration: none;'>Home</a></li>
                  
                  <li><a href = 'profile.php' style = 'color: white; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: white; text-decoration: none;'>Contact</a></li></ul>";
                }
                else
                {
                    $img = $ok['image_name'];
                  echo "<a href = 'profile.php'><img src = 'images/users_images/$img' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <ul style = 'text-align: center;'><a href = 'index.php' style = 'color: white; text-decoration: none;'>Home</a></li><li><a href = 'profile.php' style = 'color: white; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: white; text-decoration: none;'>Contact</a></li><li><a href = 'admin_tool.php' style = 'color: white; text-decoration: none;'>Admin Tool</a></li></ul>";
                }
            }
          }
          
          
        ?>
      </div>
</form>
        </div>
       </center> <center><div id="tst"><a href="mailto:support@projectya.cf" class="add-to-cart-btn">E-Mail ADDED support@projectya.cf
</a> </center></div>


<?php 
                if(isset($_SESSION['status'])){
                    if($_SESSION['status'] == "on"){
                        $email = $_SESSION['email'];
                        $dbv = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");
                    }
                }?>
            <div id = "h1" style = "margin: 5px 0px 5px 0px;">
                <div id = "h1" style = "margin:100px; margin-left: 23%; text-align: center; width: 50%;">
                    <div id = "title"><b>Contact Us</b></div>
                   <form method="post" action = "contact_success.php" enctype="multipart/form-data">
                        <input type="hidden" name="size" value="1000000">
                        <font color="balck" face="arial">
                        <div id="r2">Full Name* : <input type="text" required="" name="fullname" value="<?php 
if(isset($_SESSION['status']))
{
    echo $row['first_name']." ".$row['last_name'];
}
                        ?>"></div>
            
                        <div id = "r1">Email* : <input type="email" required=""  value="<?php 
if(isset($_SESSION['status']))
{
    echo $email;
}
                        ?>" name="email"/></div>
                        
                    
                        <div id = "r2">Phone Number : <input type="number" value="<?php 
if(isset($_SESSION['status']))
{
    echo "0".$row['phone_number'];
}
                        ?>"
                        name="phone_number"/></div>

                        <div id="r1" name="Subject">Subject: <select required="" name="Subject">
  <option  value="<?php if($book and $sub) echo $sub; 
  else echo "No Subject";?>"><?php if($book and $sub) echo $sub; 
  else echo "Select Subject";?></option>
  <option   value="Book Return">Book Return</option>
  <option   value="Suggestion">Suggestion</option>
  <option   value="Book Request">Book Request</option>
  <option   value="Bug">Bug / Error</option>
   <option   value="Inquiry">Order Inquiry</option>
   <option   value="Others">Others</option>
   
</select>
</div>
                        <div id ="r2">Your Message* </div> <textarea required="" type='msg' rows="8" cols='60' name="msg" ><?php if($book and $sub) echo "I Want This Book: " .$book; 
  ?></textarea>
                  
                        <div id = "r1"><input type="submit" name="contact" value = "Contact Us"></div>
                    </font>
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