<?php session_start();
?>
<?php 
          if(isset($_SESSION['status'])){
              if($_SESSION['status'] == "on"){
                $email = $_SESSION['email'];
                 $db = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");

        $sql = "SELECT * FROM student_info WHERE email = '$email'";
        $result = mysqli_query($db, $sql);
        $row = mysqli_fetch_array($result);
              }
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
$img= 'images/users_images/'.$ok['image_name'] ;
	        		}
	    		}?>
<html>
    <head>
        <title>
            Edit Profile
        </title>
        <link rel="stylesheet" type="text/css" href="style.css" />
                <link rel="icon" type="image/png" sizes="16*16"  href="/images/logo/favicon.png">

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
        </div>  <font color="#968A8A" face="Quantico">

        <?php 
          if(isset($_SESSION['status'])){
              if($_SESSION['status'] == "on"){
                $email = $_SESSION['email'];
                $admin = 'admin@boipori.com';
                if($email!=$admin)
                {
                  echo "<a href = 'profile.php'><img src = '$img' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <ul style = 'text-align: center;'>                  <li><a href = 'index.php' style = 'color: white; text-decoration: none;'>Home</a></li>
<li><a href = 'profile.php' style = 'color: white; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: white; text-decoration: none;'>Contact</a></li></ul>";
                }
                else
                {
                  echo "<a href = 'profile.php'><img src = 'images/users_images/$email.jpg' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <ul style = 'text-align: center;'>
                  <li><a href = 'index.php' style = 'color: white; text-decoration: none;'>Home</a></li>
                  <li><a href = 'profile.php' style = 'color: white; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: white; text-decoration: none;'>Contact</a></li><li><a href = 'db_manage.php' style = 'color: white; text-decoration: none;'>DB Manageme</a></li></ul>";
                }
            }
          }
          else
          {
            echo "<Script>window.location.replace('/'); </Script>";

          }
        ?></font>
      </div>
</div></form>
      <div id ="payment-icon">
  <font face="Arial">We accept payment via</font>
  <img style="width: 30px" src="images/payment/cod.webp">
  <img style="width: 55px" src="images/payment/bkash.webp">
  <img style="width: 60px" src="images/payment/visa.webp">
  <img style="width: 40px" src="images/payment/master-card.webp">
  <img style="width: 50px" src="images/payment/rocket.webp">
  </div>

      <div id = h1 style = "float: left; width: 25%; margin-left: 0px;"> 
        <div id = "title"><b>Book Catagorys</b></div>

        <div id = r1>
          <a href = 'computer_science.php' style = 'color: black; text-decoration: none;'>Computer Science</a>
        </div>

        <div id = r2>
                  <a href = 'computer_science.php' style = 'color: black; text-decoration: none;'>Historical</a>  

        </div>

        <div id = r1>
                    <a href = 'drama.php' style = 'color: black; text-decoration: none;'>Drama</a>

        </div>

        <div id = r2>
          Science Fiction
        </div>

        <div id = r1>
          Buisness
        </div>

    </div>

    <div id = 'center1' style="margin-top: 5px; margin-left: 6px; overflow: auto;">
         
 <center>
        <?php

$conn = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");
if(isset($_POST['updateprofile']))
{
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $roll = $_POST['roll'];
    $phone_number = $_POST['phone_number'];
    $date_of_birth = $_POST['date_of_birth'];
    $address = $_POST['address'];
    $currentDir = getcwd();
      $fileName = $_FILES['image']['name'];
      if(!empty($fileName))
      {
        $fileTmpName  = $_FILES['image']['tmp_name'];
        $imgname = $email.'.jpg';
       $uploadDirectory = "/images/users_images/";
       $uploadPath = $currentDir . $uploadDirectory . basename($imgname);
       $ok= move_uploaded_file($fileTmpName, $uploadPath);

      }
      else
      {
        $imgname = ''.$row['image_name'];
        echo $imgname;
      }
    $q = "UPDATE student_info SET first_name = '$first_name',last_name = '$last_name',email = '$email',department = '$department',roll = '$roll',phone_number = '$phone_number',address = '$address',date_of_birth = '$date_of_birth',image_name = '$imgname' WHERE email='$email'";
    $ok = mysqli_query($conn,$q);
    if($ok)
    {
        echo "<br><center> <img src=images/logo/success.gif > </center>";
                    echo "<script>
         setTimeout(function(){
            window.location.href = 'edit_profile.php';
         }, 1500);
      </script>";

 
    }
    else
    {
        echo "error<br>".mysqli_errno($conn).": ".mysqli_error($conn);
    }
}
      ?></center>
        <div style=padding-left: 100px>
                  <form method="post" action = "edit_profile.php" enctype="multipart/form-data">
                        <input type="hidden" name="size" value="1000000">
                        <div id = "r1">First Name : <input value="<?php echo $row['first_name']; ?>" type="text" name="first_name"/></div>
            
                        <div id = "r2">Last Name : <input value="<?php echo $row['last_name']; ?>" type="text" name="last_name"/></div>
              
                        <div id = "r1">Email : <input type="email" name="email" value="<?php echo $email; ?>" /></div>
                 
                        <div id = "r2">Department : <input value="<?php echo $row['department']; ?>" type="text" name="department"/></div>
               
                        <div id = "r1">Roll No : <input type="number" value="<?php echo $row['roll']; ?>" name="roll"/></div>
                    
                        <div id = "r2">Phone Number : <input type="number" value="0<?php echo $row['phone_number']; ?>" name="phone_number"/></div>
                  
                        <div id = "r1">Address : <input type="text" value="<?php echo $row['address']; ?>" name="address"/></div>
                                      
                        <div id = "r1">Date of birth (please use this formate : '5/4/1995') : <input type="text"value="<?php echo $row['date_of_birth']; ?>" name="date_of_birth"/> </div>
                        <div id = "r2">Select Image : <input type="file"  name="image"/></div>
                        <div id = "r1"><input type="submit" name="updateprofile" value = "Update"></div>
                    </form>
        

  </div></div>
     </div>
</center>
 
  <div id="aa" style="display: inline-block;">
          <center><font face=Arial size=5>Purchase Details</font><br></center><br>
          <font color=#968A8A face="Arial">
   <?php
   $price = 0;
  echo "<div id='ptm'>F_Name</div><div id='atm'>".$row['first_name']."</div><br>";
  echo "<hr>";
  $tp="0";
  echo "<div id='ptm'>quantity</div><div id='atm'>0 Tk.</div><br>";
  echo "<hr>";
  echo "<div id='ptm'>Total Due </div><div id='atm'>0 TK.</div><br>";
  echo "<hr>";
echo "<div id='ptm'>Payable Bill </div><div id='atm'>".(int)$tp."TK.</div><br><br>";
echo "<div style=float:right; padding:50px><a href = '#' class='add-to-cart-btn'> Pay ".$tp."Tk</a></div>";
        ?>
</font>
</center>
        
      
       </div>
      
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
            <strong><a href="news.php">News</a></strong>
	    	<br /></font>
	    	<strong>Dhaka Polytechnic Institute</strong>
	    	<br />
	    	<strong>All Rights Reserves (<?php echo "2017 - ".date("Y"); 
	    	
	    	?>)</strong>
	    </div>
