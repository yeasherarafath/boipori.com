<?php session_start();
?>
<?php
    
    if($_GET["val"] && $_GET["cat"])
    {
      $vala = $_GET["val"];
      $table = $_GET["cat"];
      $price = $_GET["price"];
    echo $vala;
    echo '<br>';
    echo $table;
    echo '<br>';
    echo $price;
    }
    if(!$_GET["val"] or  !$_GET["cat"])
    {
      echo 'parameter not passed';
    }
  ?>
  <html>
    <head>
        <title>
            Payment
        </title>
        <link rel="stylesheet" type="text/css" href="style.css" />
    </head>
    <body>

      <div id = "header">
        <a href="index.php"><img src="images/logo/logo1.png" height="70" width="70" style = "float: left;"/></a>
        <div id = "search_box">
          <form action="search_result.php" method = "GET">
            
<input type="ala" name="oka" placeholder="Search" placeholder="Search" Value="search">
            <input type="submit" name="submit"   style = "background-color: white;">
<div id ="payment-icon">
  <font face="Arial">We accept payment via</font>
  <img style="width: 30px" src="images/payment/cod.webp">
  <img style="width: 55px" src="images/payment/bkash.webp">
  <img style="width: 60px" src="images/payment/visa.webp">
  <img style="width: 40px" src="images/payment/master-card.webp">
  <img style="width: 50px" src="images/payment/rocket.webp">
  </div>

        <?php 
          if(!isset($_SESSION['status']) or $_SESSION['status'] == 'off'){
                echo "
              <span style = 'float: right; padding: 5px; border: 1px solid #e7e2e2;margin: 5px;'>

              <a href = 'registration.php' style = 'text-decoration: none; color: black;'>Registration</a>
            </span>
                 <span style='float: right; padding: 5px; border: 1px solid #e7e2e2; margin: 5px;'>
              <a href = 'login.php' style = 'text-decoration: none; color: black;'>LogIn</a>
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

       
<div id = 'h1' style='height: 100px; margin: 0px;'>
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
 <center><font face="arial"><br>
  <br>
  <br>
  <br>
  <br>
<?php
if(isset($_SESSION['status'])){
              if($_SESSION['status'] == "on"){
                $email = $_SESSION['email'];

                $db = mysqli_connect("127.0.0.1", "root","", "users");
      $sql = "SELECT * FROM `student_info` WHERE email = '$email'";
      $result = mysqli_query($db, $sql);
      $ok = mysqli_fetch_array($result);
      $sql = "SELECT * FROM `$table` WHERE bookid = '$vala'";
      $inqurey = "SELECT image FROM `$table` WHERE bookid = '$vala'";
    $db = mysqli_connect("127.0.0.1", "root","", "books");
    $profile = mysqli_fetch_array(mysqli_query($db, $sql));
      echo "Dear Customer $ok[1] You Have Selected ".$profile['book_name']."<br>";
echo "<img src='images/book_images/".$profile['book_name'].".jpg' width=20%><br>";
              echo "Price <b> ".$profile['price']."</b><br>";

              }
            }
            else
            {
               $sql = "SELECT * FROM `$table` WHERE bookid = '$vala'";
      $inqurey = "SELECT image FROM `$table` WHERE bookid = '$vala'";
    $db = mysqli_connect("127.0.0.1", "root","", "books");
    $profile = mysqli_fetch_array(mysqli_query($db, $sql));
              echo "Dear Guest You Have Selected ".$profile['book_name']."<br>";
              echo "<img src='images/book_images/".$profile['book_name'].".jpg' width=20%><br>";
              echo "Price <b> ".$profile['price']."</b><br></font></center>";

            }

?>
<center><h1> Payment </h1>
<ul>
<li>Bkash</li>
<li>Roket</li>
<li>SureCash</li>
</ul></center>
     </div>


        <?php 
        if(isset($_SESSION['status'])){
          if(  $_SESSION['status'] == 'on'){
                

          echo "<div id = 'h1' style = 'float: right; width: 25%; margin-right: 0px;'>
      <div id = 'title'><b>Tools</b></div>";
      echo "<div id = 'r1'><a href = 'profile.php' style = 'color: black; text-decoration: none;'>Profile</a></div>
      <div id = 'r2'>Notification</div>
      <div id = 'r1'><a href = 'contact.php' style = 'color: black; text-decoration: none;'>Request</a></div>
      <div id = 'r1'><a href = 'contact.php' style = 'color: black; text-decoration: none;'>Contact Us</a></div>
      <div id = 'r2'><a href = 'log_out.php' style = 'text-decoration: none; color: black';>LogOut</a></div>";
      echo "</div>";
            $key = array("first_name", "last_name", "email", "department", "roll", "phone_number", "address", "gender", "date_of_birth");
          $email = $_SESSION['email'];
          $sql = "SELECT * FROM `student_info` WHERE email = '$email'";
        $db = mysqli_connect("127.0.0.1", "root","", "users");
        $profile = mysqli_fetch_array(mysqli_query($db, $sql));
        $c = 1;
        if(isset($_SESSION['status'])){
              if($_SESSION['status'] == "on"){
                $email = $_SESSION['email'];
              }
            }
              #echo "".$email.""; 
              /*'first_name", "last_name", "email", "department", "", "phone_number", "address", "gender", "date_of_birth'*/
  
    $db = mysqli_connect("127.0.0.1", "root","", "users");
      $sql = "SELECT * FROM `student_info` WHERE email = '$email'";
      $result = mysqli_query($db, $sql);
      $ok = mysqli_fetch_array($result);
      $x = 'Your ID '.$ok['id'].' Your First Name '.$ok['first_name'].' Your Last Name '.$ok['last_name'].' Your Email '.$ok['email'].' Your department '.$ok['department'].' Your Roll '.$ok['roll'].' Your Address '.$ok['address'].' Your Gender '.$ok['gender'].' Your BOD '.$ok['date_of_birth'].' ';
      //echo $x;
$filepath = 'images/qr/user/';

include('phpqrcode/qrlib.php');
     QRcode::png($x,$filepath.$email.'.png');
    # echo "";
        echo "<div id = 'h1' style = 'float: right; width: 25%; margin-right: 0px;'>
      <div id = 'title'><b>Profile</b></div>";
        echo "<div id = 'r1'><img src = 'images/users_images/$email.jpg'/ width = 150 height = 150><img src='images/qr/user/$email.png'  height=150 width=150</div>";

        foreach($key as $value){
          if($c%2 == 0){
          $r = "r1";
          }
          else{
            $r = "r2";
          }
          echo "<div id = '".$r."'>$value : $profile[$value]</div>";
          $c += 1;
        }
        echo "</div>";
        }
      }
        else
        {
            echo "Hi Guest";
        }
        ?>




      
      


    

    </body>
   <div id = "footer">
  
  
  <font color="white" face="arial">
        <strong><a href="contact.php">Contact</a></strong>
        <strong><a href="#">Return Policies</a></strong>
        <strong><a href="contact.php">Contact</a></strong>
        <strong><a href="#">Contact</a></strong>
        <strong><a href="#">Refund Policy</a></strong>
        <br /></font>
        <strong>Dhaka Polytechnic Institute</strong>
        <br />
        <strong>All Rights Reserves (<?php echo "2017 - ".date("Y"); 
        
        ?>)</strong>
      </div>
</html>