<?php session_start();
?>

<html>
    <head>
        <title>
            Home
        </title>
        <link rel="stylesheet" type="text/css" href="style.css" />
    </head>
    <body>

            <div id = "header">
                <a href="index.php"><img src="images/logo/logo1.png" height="70" width="70" style = "float: left;"/></a>
                <div id = "search_box">
                        <form action="search_result.php" method = "GET">
                                <form method="POST" action="registration_success.php" enctype="multipart/form-data">
<input type="ala" name="oka" placeholder="Search" placeholder="Search" Value="search">
                                <input type="submit" name="submit" value = "Search" style = "background-color: white;">
                        </form></div></div> <center>
                         
                          <?php

      
         $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $email = $_POST['email'];
        $department = $_POST['department'];
        $roll = $_POST['roll'];
        $phone_number = $_POST['phone_number'];
        $address = $_POST['address'];
        $gender = $_POST['gender'];
        $date_of_birth = $_POST['date_of_birth'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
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
        if($gender == 'male')
        {
          $imgname = 'default_male.jpg';
        }
        else
        {
            $imgname = 'default_female.jpg';
        }
      }
           
        $db = new mysqli('localhost', 'root', '','users');
    
   //image will be savaed this path. as $email.jpg
 //name of image.
#echo $password." ".$confirm_password;
        //connect to database.
        if(empty($first_name) || empty($email) || empty($date_of_birth) || empty($roll) || empty($phone_number) || empty($address) || empty($gender) || $password!=$confirm_password )
{
  echo ' <div id="Errchk"><img src=images/logo/error.png weight=70% height=70%>';
       if(empty($first_name))
       {
        echo 'first Name is empty <br>';
       }
       
       if(empty($email))
       {
        echo 'Email is empty<br>';
       }
       if(empty($date_of_birth))
       {
        echo 'Date of Birth Name is empty<br>';
       }
       if(empty($roll))
       {
        echo 'Roll Number is empty<br>';
       }
       if(empty($phone_number))
       {
        echo 'Phone Number is empty<br>';
       }
       if(empty($address))
       {
        echo 'Address is empty<br>';
       }
       if(empty($gender))
       {
        echo 'Gender is empty<br>';
       }
       if($password!=$confirm_password)
       {
        echo'Password and Confirm Pasword Not matching';
       }
       if(!$fileName)
       {
        echo '<img src=images/logo/profile.png> Error Image</div>';
       }

        
      
        
        

        //inserting data into database.
}
else
{
	$gv = 0;
	$v = 0;

        $sql = "INSERT INTO student_info (first_name, last_name, email, department, roll, phone_number, address, gender, date_of_birth, password, image_name,visitor,gvisitor) VALUES ('$first_name', '$last_name', '$email', '$department', '$roll', '$phone_number', '$address', '$gender', '$date_of_birth', '$password', '$imgname','$v','$gv')";
        
      

        


?></b>

        <?php
        if($db->query($sql)===TRUE)
{

      $name =$first_name." ".$last_name ;
      $date = date("d-m-Y");
      $day = date("l");
      $time  =date("h:i:sa");
  $myfile = fopen("log.php", "a");
fwrite($myfile,"<tr><td> ".$name."</td><td> Sign Up</td><td> ".$day." </td><td> ".$date." </td><td> ".$time."</td><br>".PHP_EOL);
        $_SESSION['status'] = "on";
        $_SESSION['email'] = $_POST['email'];
        echo "<div id='Errchk'><br><center> <img src=images/logo/success.gif > </center></div>";

        header('Refresh: 5;URL=index.php');


}
else
{
        echo "Failed <br> SQL = ". $sql . "<br> <font color=red><b>Error:-</b></font> " . $db->error;
}

$db->close();

}
      
    ?>
      
        </div>

</center>
</body></html>
        


