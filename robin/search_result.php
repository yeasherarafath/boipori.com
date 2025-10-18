<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
	<title>Search Result</title>
	<link rel="stylesheet" type="text/css" href="style.css" />
	<center><div id = "header">
        <a href="index.php"><img src="images/logo/logo1.png" height="70" width="70" style = "float: left;"/></a>
            <div id = "search_box">
                <form action="search_result.php" method = "GET">
	    			
<input type="ala" name="oka" placeholder="Search" placeholder="Search" Value="search">
	    			<input type="submit" name="submit"   style = "background-color: white;">

        </div> </div>
		<h1> Search Result </h1>
		 
	
</head>
<body></body></center>
        <p><center>
        	
	<?php

if(isset($_GET['submit']))
{
		
	if($_GET['oka']!=NULL)
	{

		$db_conn = mysqli_connect("localhost","root","","epiz_33827072_books");
		$c =0;
		$s_item = $_GET['oka'];
		$tables = ['computer_science', 'historical', 'drama'];
		foreach($tables as $values){
	$sql = "SELECT * FROM $values WHERE book_name LIKE '%".$s_item."%'";
	$sql1 = "SELECT * FROM $values WHERE writter_name LIKE '%".$s_item."%'";
		$qurery = mysqli_query($db_conn,$sql);
		$qurery1 = mysqli_query($db_conn,$sql1);
		//echo $values;
		while ($row = mysqli_fetch_assoc($qurery)) {
			$c = $c+1;
			$var = $row['bookid'];
			$tab = $values;
			$writter_name = $row['writter_name'];
			$img_path="images/book_images/".$row['book_name'].'.jpg';
			echo "<a href = book_view.php?val=$var&cat=$tab>";	
			echo "<img style=vertical-align:middle; src='$img_path'width=2%>";
			echo "<font face =arial size =4>".$row['book_name']." by ".$writter_name."</font><br><br></a>";

		}

		while ($row1 = mysqli_fetch_assoc($qurery1)) {
			$c = $c+1;
			$var1 = $row1['bookid'];
			$tab1 = $values;
			$writter_name1  = $row1['writter_name'];
			#echo $row['book_name']."sfd";
			$img_path="images/book_images/".$row1['book_name'].'.jpg';
			echo "<a href = book_view.php?val=$var1&cat=$tab1>";	
			echo "<img style=vertical-align:middle; src='$img_path'width=2%>";
			echo "<font face =arial size =4>".$row1['book_name']." by ".$row1['writter_name']."</font><br><br></a>";

		}
		
		}
		if($c==0)
		{
			{$s = 'Book Request';
			echo "<center><img src=images/logo/sorry.png weight=40% height=40%> <br>No Result Found</font> <br><br><a href = 'contact.php?book=$s_item&sub=$s' ><font color='Black' size='4'>Contact Us</a> For <font color=red face=Candara size=6> $s_item </font> Book</font></center>";
		}

}
		
	}
	else
	{
		echo "<img src=images/logo/notfound.png weight=40% height=40%> </br> <font face=Corbel>No Search Keyword Found! <br>Search A Item by String or Char";
		}
}
 

?>


            
        
    </body>

                

	</center>
</p>
</html>