<?php session_start();
?>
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
            Delete profile :(
        </title>
        <link rel="stylesheet" type="text/css" href="style.css" />
                  <link rel="icon" type="image/png" sizes="64*64"  href="/images/logo/favicon.png">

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
                  echo "<a href = 'profile.php'><img src = 'images/users_images/$email.jpg' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <ul style = 'text-align: center;'>                  <li><a href = 'index.php' style = 'color: white; text-decoration: none;'>Home</a></li>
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

if(isset($_POST['deletprofile']))
{
    $db = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");
      $sql = "SELECT * FROM student_info WHERE email = '$email'";
    $profile = mysqli_fetch_array(mysqli_query($db, $sql));
    if($_POST['pass']==$_POST['cpass'] and $_POST['pass']==$profile['password'] and $email != 'admin@boipori.com')
    {
      $q = "DELETE FROM student_info WHERE email='$email'";
 
    if(mysqli_query($db,$q))
    {
       echo "<img src=images/logo/delete.gif>"; 
       unset($_SESSION['status']);
unset($_SESSION['email']);
       echo "      <script>
         setTimeout(function(){
            window.location.href = 'index.php';
         }, 3000);
      </script>
";
    }
    
    
  }if($email == 'admin@boipori.com')
    {
        echo "<div id=errchk style=height:20px> <img src='/images/logo/warning1.png' width='7%' height='99%'>    Admin ID NOT Deletable</div>";
    }
    if($_POST['pass']!=$_POST['cpass'] or $_POST['pass']!=$profile['password'])
    {
        echo "<div id=errchk style=height:20px; padding:3px> <img src='/images/logo/warning1.png' width='7%' height='99%'>   PassWord Not Matched".mysqli_error($db)."</div>";
    }
    }
    

      ?></center>

        <div style=padding-left: 100px>
                  <form method="post" action = "delete_profile.php">
                        <center><font size="10">Profile Delete Command!!!</font>
                        <img src="images/logo/seriously.gif">
                        <font size="100"><bR> Seriously!!<br></font>
                        <font color="White" face="arial">
                        <div >Password: <input  type="Password" name="pass"/></div>
                        <div>Confirm Password: <input  type="Password" name="cpass"/></div>
                        <input type="submit" name="deletprofile" value="Are You That You Want To Delete Profile Delete Profile"></font></center>
                    </form>
        

  </div></div>
     </div>
</center>
  <div id="aa" style="display: inline-block;">
          <center><font face=Arial size=5>Payment Details</font><br></center><br>
          <font color=#968A8A face="Arial">
   <?php
   $price = 0;
  echo "<div id='ptm'>Price</div><div id='atm'>".$price."TK.</div><br>";
  echo "<hr>";
  $sc="40";
  echo "<div id='ptm'>Shipping Charge +40</div><div id='atm'>".$sc."TK.</div><br>";
  echo "<hr>";
  $tp = $sc + $price;
  echo "<div id='ptm'>Total Bill </div><div id='atm'>".(int)$tp."TK.</div><br>";
  echo "<hr>";
echo "<div id='ptm'>Payable Bill </div><div id='atm'>".(int)$tp."TK.</div><br><br>";
echo "<div style=float:right; padding:50px><a href = 'payment.php?' class='add-to-cart-btn'> Pay ".$tp."Tk</a></div>";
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
        <br /></font>
        <strong>Dhaka Polytechnic Institute</strong>
        <br />
        <strong>All Rights Reserves (<?php echo "2017 - ".date("Y"); 
        
        ?>)</strong>
      </div>