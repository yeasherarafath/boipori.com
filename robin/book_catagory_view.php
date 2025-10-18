<?php session_start();
?>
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
                        <a href = 'log_out.php' style = 'text-decoration: none; color: white;'>LogOut ($email)</a>
                    </span>";
                }
            ?>
<!DOCTYPE html>
<html>
<head>
	<title>Books</title>
</head>
<body>
	                <div id = "h1" style = "margin:100px; margin-left: 23%; text-align: center; width: 50%;">
<div id = "Admin_Errchk">
<?php if (!isset($_SESSION['status'])) 
{
    echo '<div id="Admin_Errchk"><center><font color=black>You are Not Logged IN, You will be redirected with in <img src=images/logo/timer.gif width=2% height=2%> Sec</font></center></div>';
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
                                    echo '<font color=black>You are admin <font color=red> <b>'.$admin.'</b></font></font>';

                                }
                                else
                                {
                                    header('Refresh: 5;URL=index.php');
                echo '<div id="Admin_Errchk"><font color=black>You Are Not Admin<br>You Are Getting Logged Out and Redirect Within <img src=images/logo/timer.gif width=2% height=2%> Sec</font></div>';
                unset($_SESSION['status']);
                                unset($_SESSION['email']);
                                    
                                }

                    }
                }
            ?></div>

<form action="book_view.php" > 
<div id = 'h1' style='height: 100px; margin: 0px;'><?php
		$db = mysqli_connect("127.0.0.1", "root", "", "epiz_33827072_books");
		$tables = ['computer_science', 'historical' , 'drama'];
        $book=0;

			foreach($tables as $values){
                $book;
				$sql = "SELECT * FROM $values";
				$result = mysqli_query($db, $sql);
				$cc = 1;
				echo "<center><b>$values</br><br></center>";
				while($row = mysqli_fetch_array($result)){$p = 'images/book_images/'.$row['image'];
				$var = $row['bookid'];
					$tab = $values;
						
					$p = 'images/book_images/'.$row['image'];
					$var = $row['bookid'];
					$tab = $values;

					echo "<a href = book_view.php?val=$var&cat=$tab>";
					//echo "<div id = 'h1' style = 'width: 32%; float: left;'>";
					echo "<img src = '$p' style = 'border: 1px solid black; border-radius: 5%; margin: 10px; display: inline; position: relative; left: 14%; right: 14%;' width = 62px height = 77px /></a>";
					//echo '</div>';
					$cc += 1;
					if ($cc%10==0){
						echo "<br>";;
					}
					if ($cc ==100){
						break;
					}
					
					}
                    $book=$cc+$book;
                    echo '<br>Total Books of <b><font color=red>'.$values."</font></b> = ". $cc;
				}

		?></div></form>

</body>
</html> 
<div>
    <?php 
        echo "<br>Total Book IN Book Database: <font color=red> <strong>".$book;
        ?>
</div>       