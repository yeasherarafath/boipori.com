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
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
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
$book =0;
$all_book= 0;

		$db = mysqli_connect("localhost", "id11408099_filmactionbd1", "filmactionbd@gmail.com", "id11408099_books");
		$tables = ['computer_science', 'historical' , 'drama'];
			foreach($tables as $values){
				$sql = "SELECT count(bookid) as book FROM $values";
				$result = mysqli_query($db, $sql);
				$row = mysqli_fetch_assoc($result);
                $book = $row['book']+$book;
                echo $values." ".$book."<br>";
                $all_book = $book+$all_book;

                $$values = $book;
                $book=0;
				}

		?>
      <?php
      $user=0;
              $db = mysqli_connect("localhost", "id11408099_filmactionbd","filmactionbd@gmail.com", "id11408099_users");

$sql = "SELECT count(id) as users FROM student_info ";

        echo mysqli_error($db);

            $result = mysqli_query($db, $sql);
$row = mysqli_fetch_assoc($result);
$ans = $row['users'];
      ?>      
        </div></form>

<div>
    <?php 
        echo "<br>Total Book IN Book Database: <font color=red> <strong>".$all_book;
                echo "<br></font></strong>Total User IN User Database: <font color=red> <strong>".$ans;

        ?>
</div> 
</body>
</html> 
<div>
           <div id="piechart" style="width: 900px; height: 500px;"></div>

   <script type="text/javascript">
// Load google charts
google.charts.load('current', {'packages':['corechart']});
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {

        var data = google.visualization.arrayToDataTable([
          ['DB_TABLE', 'NUMBER'],
          ['Computer Scince',     <?php echo $computer_science; ?>],
          ['Historical', <?php echo $historical; ?>],
          ['Drama',  <?php echo $drama; ?>],
          ['Buisness', 0],
          ['Science Fiction',    0]
        ]);

        var options = {
          title: 'Book Statistics'
        };

        var chart = new google.visualization.PieChart(document.getElementById('piechart'));

        chart.draw(data, options);
      }
</script>
</div>       