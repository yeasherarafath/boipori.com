<?php session_start();

?>

<?php

if($_GET["price"])

{

	echo $price = $_GET["price"];

}

else

{

	echo "string";

}

?>

<style>

#ptm1

{

  padding-left:;

  display: inline;

  float:left;

  width:200px;

}</style>

<html>

    <head>

        <title>

            Pay 

        </title>

        <link rel="stylesheet" type="text/css" href="style.css" />
	    <link rel="icon" type="image/png" sizes="16*16"  href="/images/logo/favicon.png">

        <script type='text/javascript'>

 

function showHide(elem) {

    if(elem.selectedIndex != 0) {

         //hide the divs

         for(var i=0; i < divsO.length; i++) {

             divsO[i].style.display = 'none';

        }

        //unhide the selected div

        document.getElementById('div'+elem.value).style.display = 'block';

    }

}

 

window.onload=function() {

    //get the divs to show/hide

    divsO = document.getElementById('paymentform').getElementsByTagName('div');

}

</script>

<style>

/* The container */

.container {

  display: block;

  position: relative;

  padding-left: 35px;

  margin-bottom: 12px;

  cursor: pointer;

  font-size: 22px;

  -webkit-user-select: none;

  -moz-user-select: none;

  -ms-user-select: none;

  user-select: none;

}



/* Hide the browser's default checkbox */

.container input {

  position: absolute;

  opacity: 0;

  cursor: pointer;

  height: 0;

  width: 0;

}



/* Create a custom checkbox */

.checkmark {

  position: absolute;

  top: 0;

  left: 0;

  height: 25px;

  width: 25px;

  background-color: #eee;

}



/* On mouse-over, add a grey background color */

.container:hover input ~ .checkmark {

  background-color: #ccc;

}



/* When the checkbox is checked, add a blue background */

.container input:checked ~ .checkmark {

  background-color: #2196F3;

}



/* Create the checkmark/indicator (hidden when not checked) */

.checkmark:after {

  content: "";

  position: absolute;

  display: none;

}



/* Show the checkmark when checked */

.container input:checked ~ .checkmark:after {

  display: block;

}



/* Style the checkmark/indicator */

.container .checkmark:after {

  left: 9px;

  top: 5px;

  width: 5px;

  height: 10px;

  border: solid white;

  border-width: 0 3px 3px 0;

  -webkit-transform: rotate(45deg);

  -ms-transform: rotate(45deg);

  transform: rotate(45deg);

}

</style>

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



      <form action="book_view.php" > 

<div id = 'h1' style='height: 100px; margin: 0px;'><?php

    $db = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "books");

    $tables = ['computer_science', 'historical' , 'drama'];

      foreach($tables as $values){

        $sql = "SELECT * FROM $values";

        $result = mysqli_query($db, $sql);

        $cc = 1;

        while($row = mysqli_fetch_array($result))

          {
            $bimg = strtoupper($row['image']);
            $p = 'images/book_images/'.$bimg;


          $var = $row['bookid'];

          $tab = $values;

          echo "<a href = book_view.php?val=$var&cat=$tab>";

          //echo "<div id = 'h1' style = 'width: 32%; float: left;'>";

          echo "<img src = '$p' style = 'border: 1px solid black; border-radius: 100%; margin: 10px; display: inline; position: relative; left: 14%;' width = 6% height = 80% /></a>";

          //echo '</div>';

          $cc += 1;

          if ($cc ==4){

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

        <div style=padding-left: 100px>

          <center><font face=Arial size=5>Order Details</font><br></center><br>

          <center><font face=Arial size=5>Payment Details</font><br></center><br>

          <font color=white face="Arial">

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

echo "<div style=float:right; padding:50px><a href = '#' class='add-to-cart-btn'> Complete Payment ".$tp."Tk</a></div><br>";

        ?>

</font>

  <font face="Quantico">

       <div id='ptm1'> <form action='#' method='post' id='paymentform'>

       	<label class="container">Cash In Delivery <img style="width: 30px; vertical-align: center" src="images/payment/cod.webp"><br>

  <input type="checkbox" checked="checked" value='1' name='selMyList' onchange='showHide(this)'>

  <span class="checkmark"></span>

</label>

         <label class="container">Bkash <img style="width: 30px; vertical-align: center" src="images/payment/bkash.webp"><br>

  <input type="checkbox"  value='2' name='selMyList' onchange='showHide(this)'>

  <span class="checkmark"></span>

</label>

 <label class="container">Roket <img style="width: 30px; vertical-align: center" src="images/payment/rocket.webp"><br>

  <input type="checkbox"  value='3' name='selMyList' onchange='showHide(this)'>

  <span class="checkmark"></span>

          <br>

        </form>

 <div id='div1'>Payment After Delivery</div>



 <div id='div2'>Your Payable Amount: <?php echo $tp; ?> Tk. <br>



"Confirm Order" এ ক্লিক করুন।

bkash পেমেন্ট পেজ থেকে Marchant, Invoice no, Amount নিশ্চিত হোন।

"Your bKash account number" এ আপনার বিকাশ নম্বর টি দিন "Proceed" এ ক্লিক করুন।

আপনার মোবাইল এ আসা OTP কোড টি দিয়ে, "Proceed" এ ক্লিক করুন।

এখন, আপনি একটি নিশ্চিতকরণ এসএমএস পাবেন।

 </div>

 <div id='div1'>Payment After Delivery</div>

 <div id='div3'>Your Payable Amount: <?php echo $tp; ?> Tk.

How to Pay

"Confirm Order" এ ক্লিক করুন।

ডায়াল করুন *322#

“Bill pay” 1 নির্বাচন করুন।

"Self" 1 নির্বাচন করুন।

"Other" 0 নির্বাচন করুন।

“Biller ID” "506" লিখুন।

“Bill number” বক্স এ 3368489 কার্ট আইডি লিখুন।

আপনার টাকার পরিমাণ <?php echo $tp; ?> লিখুন।

আপনার গোপন পিন (XXXX) লিখুন।

আপনি একটি নিশ্চিতকরণ এসএমএস পাবেন।

How to Pay

"Confirm Order" এ ক্লিক করুন।

ডায়াল করুন *322#

“Bill pay” 1 নির্বাচন করুন।

"Self" 1 নির্বাচন করুন।

"Other" 0 নির্বাচন করুন।

“Biller ID” "506" লিখুন।

“Bill number” বক্স এ 3368489 কার্ট আইডি লিখুন।

আপনার টাকার পরিমাণ <?php echo $tp; ?> লিখুন।

আপনার গোপন পিন (XXXX) লিখুন।

আপনি একটি নিশ্চিতকরণ এসএমএস পাবেন।</div>

</font>





      

      

  </div></div>

     </div>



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