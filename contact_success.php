<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
	<title>Success</title>
		<link rel="stylesheet" type="text/css" href="style.css">
                <link rel="icon" type="image/png" sizes="16*16"  href="/images/logo/favicon.png">

</head>
<body>
Success! <br>

<?php 
                if(isset($_SESSION['status'])){
                    if($_SESSION['status'] == "on"){
                        $email = $_SESSION['email'];
                        $db = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");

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
        $db = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");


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
