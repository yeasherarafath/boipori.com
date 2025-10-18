




<!DOCTYPE html>
<html>
<head>
    <title>Contact US</title>
    <link rel="stylesheet" type="text/css" href="style.css" />
</head>
<body>
    <div id = "header">
        <a href="index.php"><img src="images/logo/logo1.png" height="70" width="70" style = "float: left;"/></a>
            <div id = "search_box">
                <form action="search_result.php" method = "GET">
                    <input type="ala" name="oka" placeholder="Search">
                    <input type="submit" name="submit" value = "Search" style = "background-color: white;">

        </div>

            <div id = "h1" style = "margin: 5px 0px 5px 0px;">
                <div id = "h1" style = "margin:100px; margin-left: 23%; text-align: center; width: 50%;">
                    <div id = "title"><b>Contact Us</b></div>
                    <!--- <form method="post" action = "registration_success.php" enctype="multipart/form-data"> ---->
                        <input type="hidden" name="size" value="1000000">
                        <font color="balck" face="arial">
                        <div id="r2">Full Name* : <input type="connam" name="fullname"></div>
            
                        <div id = "r1">Email* : <input type="email" name="email"/></div>
                        
                    
                        <div id = "r2">Phone Number : <input type="number" name="phone_number"/></div>

                        <div id="r1">Subject: <select>
  <option type='cntopt' value="#">Select Option</option>
  <option type='cntopt'  value="#">Book Return</option>
  <option type='cntopt'  value="#">Suggestion</option>
  <option type='cntopt'  value="#">Book Request</option>
  <option type='cntopt'  value="#">Bug / Error</option>
   <option type='cntopt'  value="#">Order Inquiry</option>
   <option type='cntopt'  value="#">Others</option>
   
</select>
</div>
                        <div id ="r2">Your Message* </div> <textarea type='msg' rows="8" cols='60'></textarea>
                  
                        <div id = "r1"><input type="submit" name="contact" value = "Contact Us"></div>
                    </font>
                    </form>
                </div>
            </div>

        <div id = "footer">
            <strong>Library Management System</strong>
            <br />
            <strong>Dhaka Polytechnic Institute</strong>
            <br />
            <strong>All Rights Reserves (<?php echo "2017 - ".date("Y"); 
            
            ?>)</strong>
        </div>

    
</body>
</html>