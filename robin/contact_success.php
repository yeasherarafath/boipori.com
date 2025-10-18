<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
	<title>Success</title>
		<link rel="stylesheet" type="text/css" href="style.css">

</head>
<body>
Success! <br>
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
                  echo "<a href = 'profile.php'><img src = 'images/users_images/$email.jpg' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <ul style = 'text-align: center;'>
                  <li><a href = 'index.php' style = 'color: white; text-decoration: none;'>Home</a></li>
                  
                  <li><a href = 'profile.php' style = 'color: white; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: white; text-decoration: none;'>Contact</a></li></ul>";
                }
                else
                {
                  echo "<a href = 'profile.php'><img src = 'images/users_images/$email.jpg' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <ul style = 'text-align: center;'>
                                    <li><a href = 'index.php' style = 'color: white; text-decoration: none;'>Home</a></li>

                  <a href = 'profile.php' style = 'color: white; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: white; text-decoration: none;'>Contact</a></li><li><a href = 'db_manage.php' style = 'color: white; text-decoration: none;'>DB Manageme</a></li></ul>";
                }
            }
          }
          
          
        ?>
      </div>
</form>
        </div>
<?php 
                if(isset($_SESSION['status'])){
                    if($_SESSION['status'] == "on"){
                        $email = $_SESSION['email'];
                        $db = mysqli_connect("sql204.epizy.com", "epiz_33827072","robin123", "epiz_33827072_users");

        $sql = "SELECT * FROM student_info";
        $result = mysqli_query($db, $sql);
        $row = mysqli_fetch_array($result);
                    }
                }?>
</body>
</html>
<?php
if(isset($_POST['contact']))
{
	$name = $_POST['fullname'];
	$email = $_POST['email'];
	$phone_number = $_POST['phone_number'];
	$subject = $_POST['Subject'];
	$msg = $_POST['msg'];
	echo "parameter passed<br>";
	echo "name: ".$name."<br>";
	echo "email: ".$email."<br>";
	echo "phone_number: ".$phone_number."<br>";
	echo "subject: ".$subject."<br>";
	echo "Message: ".$msg."<br>";
	if(isset($_SESSION['status'])){
        if($_SESSION['status'] == "on"){
        	$q = "UPDATE student_info SET message = '$msg', subject = '$subject' WHERE email ='$email'";
    $ok = mysqli_query($db,$q);
    if($ok)
    {
        echo "<div id='Errchk'><br><center> <img src=images/logo/success.gif > </center></div>";
 
    }
    else
    {
        echo "error<br>".mysqli_errno($db).": ".mysqli_error($db);
    }

        }
    }
    else
    {
        $db = mysqli_connect("sql204.epizy.com", "epiz_33827072","robin123", "epiz_33827072_users");


        if($phone_number==NULL)
        {
            $phone_number = 0;
        }
       
        	$q = "INSERT INTO guest_count (first_name,email,phone_number,subject,message) 
        	VALUES ('$name','$email','$phone_number','$subject','$msg')";
    $ok = mysqli_query($db,$q);
   // echo $q;
    if($ok)
    {
        echo "<div id='Errchk'><br><center> <img src=images/logo/success.gif > </center></div>";
 
    }
    else
    {
        echo "<br>error<br>".mysqli_errno($db).": ".mysqli_error($db);
    }
    }

}
?>
