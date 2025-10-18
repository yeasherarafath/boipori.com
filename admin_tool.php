<?php session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Tool (For Administrator)</title>
    <link rel="stylesheet" type="text/css" href="style.css" />
</head>
<body>
    <div id = "header">
        <a href="index.php"><img src="images/logo/logo1.png" height="70" width="70" style = "float: left;"/></a>
            <div id = "search_box">
            <form method="post" action = "search_result.php" enctype="multipart/form-data">
                    <input type="ala" name="oka" placeholder="Search">
                    <input type="submit" name="submit" value = "Search" style = "background-color: red;">
</form></div>

<font color="black">
            <?php 
                if(!isset($_SESSION['status']) or $_SESSION['status'] == 'off'){
                        echo "
                        <span style = 'float: right; padding: 5px; border: 1px solid #e7e2e2;margin: 5px;'>

                        <a href = 'registration.php' style = 'text-decoration: none; color: red;'>Registration</a>
                    </span>
                         <span style='float: right; padding: 5px; border: 1px solid #e7e2e2; margin: 5px;'>
                        <a href = 'login.php' style = 'text-decoration: none; color: red;'>LogIn</a>
                    </span>";
                    
                }
                else{
                    $email = $_SESSION['email'];
                    echo "</span>
                         <span style='float: right; padding: 5px; border: 1px solid #e7e2e2; margin: 5px;'>
                        <a href = 'log_out.php' style = 'text-decoration: none; color: red;'>LogOut ($email)</a>
                    </span>";
                }
            ?></font>



                    <br />

                    <span id = "ran_qac" style = "font-size: 13px; font-family: Segoe Script"></span>
                </form>
            </div>  

        </div>
<?php
if(isset($_SESSION['status']))
{
    $admin = 'admin@boipori.com';
if($email!=$admin)
                        {
                            echo "<a href = 'profile.php'><img src = 'images/users_images/$email.jpg' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <font color=black><ul style = 'text-align: center;'><li>Home</li><li><a href = 'profile.php' style = 'color: black; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: black; text-decoration: none;'>Contact</a></li></ul></font>";
                        }
                        else
                        {
                            echo "<a href = 'profile.php'><img src = 'images/users_images/$email.jpg' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a><li><a href = 'index.php' style = 'color: black; text-decoration: none;'>Home</a></li> <li><a href = 'profile.php' style = 'color: black; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: black; text-decoration: none;'>Contact</a></li><li><a href = 'admin_tool.php' style = 'color: black; text-decoration: none;'>Admin Tool</a></li></ul>";
                        }
}
?>
            <div id = "h1" style = "margin: 5px 0px 5px 0px;">

                <div id = "h1" style = "margin:100px; margin-left: 23%; text-align: center; width: 50%;">
<div id = "Admin_Errchk">
<?php if (!isset($_SESSION['status'])) 
{
    echo '<div id="Admin_Errchk"><center><font color=white>You are Not Logged IN, You will be redirected with in <img src=images/logo/timer.gif width=2% height=2%> Sec</font></center></div>';
    header('Refresh: 5;URL=index.php'); 
}
?>

                    <?php 
                if(isset($_SESSION['status'])){
                    if($_SESSION['status'] == "on"){
            
                                $email = $_SESSION['email'];
                                $admin = "admin@boipori.com";

                                if($email==$admin)
                                {
                                    echo '<font color=bl>You are admin <font color=white> <b>'.$admin.'</b></font></font>';

                                }
                                else
                                {
                                    header('Refresh: 5;URL=index.php');
                echo '<div id="Admin_Errchk"><font color=white>You Are Not Admin<br>You Are Getting Logged Out and Redirect Within <img src=images/logo/timer.gif width=2% height=2%> Sec</font></div>';
                unset($_SESSION['status']);
                                unset($_SESSION['email']);
                                    
                                }

                    }
                }
            ?></div>
            <?php
             ?>
                    <div id = "title"><b>Book Add (For Administrator)<br></b><?php 
                if(isset($_SESSION['status'])){
                    if($_SESSION['status'] == "on"){
                        $email = $_SESSION['email'];
                        echo "<img src = 'images/users_images/$email.jpg' width = 40;height = 40";
                    }
                }
            ?></div>
            <center>
                    

                    <a href="all_profile.php" class="add-to-cart-btn">All Profile</a>
                    <a href="db_manage.php" class="add-to-cart-btn">Book Add</a>
                    <a href="book_catagory_view.php" class="add-to-cart-btn">All Book View</a>
                    <a href="statistics.php" class="add-to-cart-btn">Statistics</a>
                    <a href="log.php" class="add-to-cart-btn">Log View</a>
</div>
                      
                        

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