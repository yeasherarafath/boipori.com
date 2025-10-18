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
        <link rel="icon" type="image/png" sizes="16*16"  href="/images/logo/favicon.png">
        <link href="https://fonts.googleapis.com/css?family=Titillium+Web&display=swap" rel="stylesheet">


    </head>
    <body>

	    <div id = "header">
	    	<a href="index.php"><img src="images/logo/logo1.png" height="90" width="90" style = "float: left;"/></a>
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
	    	</div>	    <font color="#968A8A" face="Quantico">

	    	<?php 
	    		if(isset($_SESSION['status'])){
	        		if($_SESSION['status'] == "on"){
	        			$email = $_SESSION['email'];
	        			$admin = 'admin@boipori.com';
	        			if($email!=$admin)
	        			{
	        				echo "<a href = 'profile.php'><img src = 'images/users_images/$email.jpg' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <ul style = 'text-align: center;'><li><a href = 'index.php' style = 'color: white; text-decoration: none;'>Home</a></li><li><a href = 'profile.php' style = 'color: white; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: white; text-decoration: none;'>Contact</a></li></ul>";
	        			}
	        			else
	        			{
	        				echo "<a href = 'profile.php'><img src = 'images/users_images/$email.jpg' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <ul style = 'text-align: center;'><li><a href = 'index.php' style = 'color: white; text-decoration: none;'>Home</a></li><li><a href = 'profile.php' style = 'color: white; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: white; text-decoration: none;'>Contact</a></li><li><a href = 'db_manage.php' style = 'color: white; text-decoration: none;'>DB Manageme</a></li></ul>";
	        			}
	    			}
	    		}
	    	?></font>
	    </div>

		  <form action="book_view.php" > 
<div id = 'h1' style='height: 100px; margin: 0px;'><?php
		$db = mysqli_connect("localhost", "id11408099_filmactionbd1", "filmactionbd@gmail.com", "id11408099_books");
		$tables = [$table];
			foreach($tables as $values){
				$sql = "SELECT * FROM $values";
				$result = mysqli_query($db, $sql);
				$cc = 1;
				while($row = mysqli_fetch_array($result))
					{$p = 'images/book_images/'.$row['image'];
				$var = $row['bookid'];
					$tab = $values;
						
					$p = 'images/book_images/'.$row['image'];
					$var = $row['bookid'];
					$tab = $values;
					echo "<a href = book_view.php?val=$var&cat=$tab>";
					//echo "<div id = 'h1' style = 'width: 32%; float: left;'>";
					echo "<img src = '$p' style = 'border: 1px solid black; border-radius: 100%; margin: 10px; display: inline; position: relative; left: 14%;' width = 6% height = 80% /></a>";
					//echo '</div>';
					$cc += 1;
					if ($cc ==10){
						break;
					}
					
					}
			}

		?></div></form>
		  <div id ="payment-icon">
	<font face="Arial">We accept payment via</font>
	<img style="width: 30px" src="images/payment/cod.webp">
	<img style="width: 55px" src="images/payment/bkash.webp">
	<img style="width: 60px" src="images/payment/visa.webp">
	<img style="width: 40px" src="images/payment/master-card.webp">
	<img style="width: 50px" src="images/payment/rocket.webp">
	</div>

	    <div id = h1 style = "font-family: 'Titillium Web', sans-serif;
 float: left; width: 25%; margin-left: 0px;"> 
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
		    <div style=padding-left: 100px>
          <center><font face=Arial size=5>Order Details</font><br></center><br>
		    <?php
if(isset($_SESSION['status'])){
              if($_SESSION['status'] == "on"){
                $email = $_SESSION['email'];

                $db = mysqli_connect("localhost", "id11408099_filmactionbd","filmactionbd@gmail.com", "id11408099_users");
      $sql = "SELECT * FROM `student_info` WHERE email = '$email'";
      $result = mysqli_query($db, $sql);
      $ok = mysqli_fetch_array($result);
      $sql = "SELECT * FROM `$table` WHERE bookid = '$vala'";
      $inqurey = "SELECT image FROM `$table` WHERE bookid = '$vala'";
    $db = mysqli_connect("localhost", "id11408099_filmactionbd1","filmactionbd@gmail.com", "id11408099_books");
    $profile = mysqli_fetch_array(mysqli_query($db, $sql));
      echo "<center>Dear Customer $ok[1] You Have Selected ".$profile['book_name']." by ".$profile['writter_name']."<br>";
      $img = "images/book_images/".$profile['image'];
      ?>
        <img border="color: powderblue" src="<?php  echo $img; ?>" style="width: 40%; height: 33%">
</center>
             <?php echo "Price <b>".$profile['price']."</b><br>";
              $p = $profile['price'];
              $sc = $p*(40/100);
              $t = $sc + $p;
              echo "<center>Shipping Charge <b> ".$sc."</b><br></font>";
              echo "Total Charge <b> ".$t."</b><br></font></center>";
//echo "<div style=float:right; padding:50px><a href = '' class='add-to-cart-btn'> Pay ".$t."Tk</a></div>";

              }
            }
            else
            {
               $sql = "SELECT * FROM `$table` WHERE bookid = '$vala'";

    $db = mysqli_connect("localhost", "id11408099_filmactionbd1","filmactionbd@gmail.com", "id11408099_books");

    $profile = mysqli_fetch_array(mysqli_query($db, $sql));

              echo "<center>Dear Guest You Have Selected ".$profile['book_name']."<br>";
              $img = 'images/book_images/'.$profile['image'];
              ?>
              <img border="color: powderblue" src="<?php  echo $img; ?>" style="width: 40%; height: 40%"/>
              <?php
echo "Price <b> ".$profile['price']."TK.</b><br></font>";
$p = $profile['price'];
              $sc = $p*(40/100);
              echo "Shipping Charge <b> ".$sc."TK.</b><br></font></center>";
           
            }

?>
	</div></div>
		 </div>

  <div id="aa" style="display: inline-block;">
          <center><font face=Arial size=5>Payment Details</font><br></center><br>
          <font color=#968A8A face="Arial">
   <?php
  echo "<div id='ptm'>Price</div><div id='atm'>".$price."TK.</div><br>";
  echo "<hr>";
  $sc="40";
  echo "<div id='ptm'>Shipping Charge +40</div><div id='atm'>".$sc."TK.</div><br>";
  echo "<hr>";
  $tp = $sc + $price;
  echo "<div id='ptm'>Total Bill </div><div id='atm'>".(int)$tp."TK.</div><br>";
  echo "<hr>";
echo "<div id='ptm'>Payable Bill </div><div id='atm'>".(int)$tp."TK.</div><br>";
echo "<div id='ptmpay'><a href = 'pay.php?price=$price' class='add-to-cart-btn'> Pay ".$tp."Tk</a></div>";

        ?>
</font>
	    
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