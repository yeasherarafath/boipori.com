<?php session_start();
?>
<?php
if(isset($_SESSION['status'])){
	        		if($_SESSION['status'] == "on"){
	        			$email = $_SESSION['email'];
    $db = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");

        $sql = "SELECT * FROM student_info WHERE email = '$email'";
        $result = mysqli_query($db, $sql);
        $rowa = mysqli_fetch_array($result);
    }
}
else
    {
    	$db = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");
        $sql = "SELECT* FROM student_info WHERE id = '1'";
        $result = mysqli_query($db, $sql);
        $row = mysqli_fetch_array($result);
    }
          

    ?>

<?php 
	    		if(isset($_SESSION['status'])){
	        		if($_SESSION['status'] == "on"){
	        			$email = $_SESSION['email'];
	        			$dbv = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");
	        			$v =$rowa['visitor']+1;
    $sqlv = "UPDATE student_info SET visitor = '$v' WHERE email = '$email'";
    //echo $sqlv;
        $resultv = mysqli_query($dbv, $sqlv);

	        		}
	        	}
	        	else
	        	{

	   $dbgv = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");
	      $gv = $row['gvisitor']+1;
    $sqlgv = "UPDATE student_info SET gvisitor = '$gv' WHERE id = 1";
    #echo $sqlgv;
        $resultgv = mysqli_query($dbgv, $sqlgv);
	        	}?>
	        	
<html>
    <head>
     <meta charset="UTF-8">
  <meta name="description" content="This is a Project of Dhaka Polytechnic Institute Computer Department - Subject E-Commerce and CMS B Yasir and TeamA.">
  <meta name="keywords" content="e-Commerce, project, book buy, book view, famous Books, Buy books">
  <meta name="author" content="Yasir Arafat">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta property="og:type"            content="Books" /> 
<meta property="og:url"             content="http://www.projectya.cf/" /> 
<meta property="og:title"           content="Boipori Porject Home" /> 
<meta property="og:description"     content="This is a Project of Dhaka Polytechnic Institute Computer Department - Subject E-Commerce and CMS B Yasir and TeamA."/>
<meta property="og:image"           content="http://www.projectya.cf/images/logo/favicon.png" />

        <title>
            Home
        </title>
        <link rel="stylesheet" type="text/css" href="style.css" />
                <link rel="icon" type="image/png" sizes="16*16"  href="/images/logo/favicon.png">
<link href="https://fonts.googleapis.com/css?family=Jura:400,500,700&display=swap" rel="stylesheet">

    </head>
    <body>

	    <div id = "header">
	    	<a href="index.php"><img src="images/logo/logo1.png" height="70" width="70" style = "float: left;"/></a>
	    	<div id = "search_box">
	    		<form action="search_result.php"  method = "GET">
	    			
<input type="ala" name="oka" placeholder="Search" id="sb" >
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
	    	<div style="font-family: 'Jura', sans-serif;">
	    	<?php 
	    		if(isset($_SESSION['status'])){
	        		if($_SESSION['status'] == "on"){
	        			$email = $_SESSION['email'];
	        			$admin = 'admin@boipori.com';
	        			$img ='images/users_images/'.$rowa['image_name'];
	        			if($email!=$admin)
	        			{

	        				echo "<a href = 'profile.php'><img src = $img width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <ul style = 'text-align: center;'><li><a href = 'index.php' style = 'color: white; text-decoration: none;'>Home</a></li><li><a href = 'profile.php' style = 'color: white; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: white; text-decoration: none;'>Contact</a></li></ul>";
	        			}
	        			else
	        			{
	        				echo "<a href = 'profile.php'><img src = $img width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <ul style = 'text-align: center;'><li><a href = 'index.php' style = 'color: white; text-decoration: none;'>Home</a></li><li><a href = 'profile.php' style = 'color: white; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: white; text-decoration: none;'>Contact</a></li><li><a href = 'admin_tool.php' style = 'color: white; text-decoration: none;'>Admin Tool</a></li></ul>";
	        			}
	    			}
	    		}
	    	?>
	    </div></div>

		  <form action="book_view.php" > 
<div id = 'h1' style='height: 100px; margin: 0px;'><?php
		$db = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "books");
		$tables = ['computer_science', 'historical' , 'drama'];
			foreach($tables as $values){

				$sql = "SELECT * FROM $values ORDER BY bookid DESC";
				$result = mysqli_query($db, $sql);
				$cc = 1;

				while($row = mysqli_fetch_array($result)){
                   $bimg = strtoupper($row['image']);
					$p = 'images/book_images/'.$bimg;
				$var = $row['bookid'];
					$tab = $values;
						
				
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
				
		  

	    <div id = h1 style = "float: left; width: 25%; margin-left: 0px;"> 
	    	<div id = "title"><b>Book Catagorys</b></div>

	    	<div id = r1>
	    		<a href = 'computer_science.php' style = 'color: black; text-decoration: none;'>Computer Science</a>
	    	</div>

	    	<div id = r2>
	    			    	<a href = 'historical.php' style = 'color: black; text-decoration: none;'>Historical</a>	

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

		<div id = 'center' style="margin-top: 5px; margin-left: 6px; overflow: auto;">
		<form action="book_view.php" >  
	<?php
		$db = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "books");
		$tables = ['computer_science', 'historical', 'drama'];
		function show_item($tables, $db){
			$t = 1;
			$r_c = 1;
			foreach($tables as $values){
				$sql = "SELECT * FROM $values";
				$result = mysqli_query($db, $sql);
				while($row = mysqli_fetch_array($result)){
                    $bimg = strtoupper($row['image']);
					$p = 'images/book_images/'.$bimg;
					$var = $row['bookid'];
					$tab = $values;
					echo "<a href = book_view.php?val=$var&cat=$tab>";
					echo "<div id = 'h1' style = 'width: 31%; float: left; height: 340px; overflow: auto;'>";
					echo "<img src = '$p' style = 'border: 1px solid powderblue; border-radius: 5px; margin: 5px; margin-left: 17%;' width = 60% height = 50%/>";
					echo "<div id = 'r2'>"."Book Name : ".$row['book_name']."</div>";
					echo "<div id = 'r1'>"." Writer Name : ".$row['writter_name']."</div>";
					echo "<div id = 'r1'>"." Price : ".$row['price']. " Taka"."</div>";
					echo '</div>';
					echo "</a>";
					if($t == 3){
						//echo "<hr />";
						$t = 0;
					}
					$t += 1;
					$r_c += 1;
					}
				}
				
			}


		

		show_item($tables, $db);

	?>
</form>
		 </div>
<font color="#968A8A" face="Quantico">

<div style="">
	    	<?php 
	    		if(!isset($_SESSION['status']) or $_SESSION['status'] == 'off'){
	        			echo "		<div id = 'h1' style = 'float: right; width: 25%; margin-right: 0px; '>
			<div id = 'title'><b>LogIn</b></div>
			<form action='login_process.php' method='POST'>
				<div id = 'r1'>Email : <input type='email' name='email'/></div>
				<div id = 'r2'>Password : <input type='password' name='password'/></div>
                <br>
                <div id='r1' style='float: left;'><a href='verify.php'>Forget Password</a></div>
                <br>
				<div id = 'r2' style='float=left';><input type='submit' name='submit' value='LogIn'/><br></div>
			</form>
		</div>

				<div id = 'h1' style = 'float: right; width: 25%; margin-right: 0px;'>
			<div id = 'title'><b>Registration</b></div>
			<form method='post' action = 'registration_success.php' enctype='multipart/form-data'>
        		<input type='hidden' name='size' value='1000000'>
        		<div id = 'r1'>First Name : <input type='text' name='first_name'/></div>

        		<div id = 'r2'>Last Name : <input type='text' name='last_name'/></div>

        		<div id = 'r1'>Email : <input type='email' name='email'/></div>
   
        		<div id = 'r2'>Department : <input type='text' name='department'/></div>

        		<div id = 'r1'>Roll No : <input type='number' name='roll'/></div>
   
        		<div id = 'r2'>Phone Number : <input type='number' name='phone_number'/></div>
   
        		<div id = 'r1'>Address : <input type='text' name='address'/></div>
   
        		<div id = 'r2'>Gender : <input type='radio' name='gender' value='male' required/> Male : <input type='radio' name='gender' value='female' /> Female</div>

        		<div id = 'r1'>Date of birth (please use this formate : '5/4/1995') : <input type='text' name='date_of_birth'/> </div>
    
        		<div id = 'r2'>Password : <input type='password' name='password'/></div>
       
        		<div id = 'r1'>Confirm password : <input type='password' name='confirm_password'/></div>
  
        		<div id = 'r2'>Select Image : <input type='file' name='image' /></div>
       
        		<div id = 'r1'><input type='submit' name='registration' value = 'Register'></div>
    		</form>
		</div>
";
	    			
	    		}
	    		else{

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
				$db = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");
				$profile = mysqli_fetch_array(mysqli_query($db, $sql));
				$c = 1;
				if(isset($_SESSION['status'])){
	        		if($_SESSION['status'] == "on"){
	        			$email = $_SESSION['email'];
	        		}
	        	}
	        		#echo "".$email."";	
	        		/*'first_name", "last_name", "email", "department", "", "phone_number", "address", "gender", "date_of_birth'*/
	
		$db = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");
	    $sql = "SELECT * FROM `student_info` WHERE email = '$email'";
	    $result = mysqli_query($db, $sql);
	    $ok = mysqli_fetch_array($result);
	    
				echo "<div id = 'h1' style = 'float: right; width: 25%; margin-right: 0px;'>
			<div id = 'title'><b>Profile</b></div>";
$list = array("First Name", "Last Name", "Email", "Department", "Roll", "Phone Number", "Address", "Gender", "Date of birth");
				foreach($key as $value){
					if($c%2 == 0){
					$r = "r1";
					}
					else{
						$r = "r2";
					}
					echo "<div id = '".$r."'>".$list[$c-1].": 
 ".$profile[$value]."</div>";
					$c += 1;
				}
				echo "</div>";
	    	}
	    	?>


</div>

	    
	    

</font>
	    
	    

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
            <strong><a href="news.php">News</a></strong>
	    	<br /></font>
	    	<strong>Dhaka Polytechnic Institute</strong>
	    	<br />
	    	<strong>All Rights Reserves (<?php echo "2017 - ".date("Y"); 
	    	
	    	?>)</strong>
	    </div>


<!-- process in work for search -->

<script>
var name = "<?php 
if(isset($_SESSION['status'])){
	        		if($_SESSION['status'] == "on"){
	        			$email = $_SESSION['email'];
$db = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");
	    $sql = "SELECT * FROM student_info WHERE email = '$email'";
	    $result = mysqli_query($db, $sql);
	    $ok = mysqli_fetch_array($result);
	    echo $ok['first_name']." ".$ok['last_name'];
}
}
else
{
	echo 'Guest';
}
?>";
  var arr = ["Hello "+ name+"!", "Explore New Books By Book Name, Writer Name or Publisher Name"];
  var x = Math.floor(Math.random() * 2);

  var i = 0;
  var text = arr[x];
  function animSearchBox(){
    i+=1;
    var subText = text.slice(0, i);
    var d = document.getElementById('sb').placeholder  = subText+"|";
    if(i>=text.length){
    	text = arr[x];
       i = 0;
    }
}
setInterval(animSearchBox, 200);
</script>