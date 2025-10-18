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

		
		//if($s_item == ' ' or $s_item == ',' or $s_item == ';' $s_item == '.') {$s_item = ''};
	$s_item = $_GET['oka'];
		if($s_item!=NULL)
		{
			$db = mysqli_connect("127.0.0.1", "root", "", "epiz_33827072_books");
		$tables = ['computer_science', 'historical', 'drama'];

		function search_item($tables, $s_item, $db){
			$t = 1;
			foreach($tables as $values){
				$sql = "SELECT * FROM $values";
				$result = mysqli_query($db, $sql);
				while($row = mysqli_fetch_array($result)){
			
			if(strpos(strtolower($row['book_name']), strtolower($s_item)))
					{
						if($t==1)
						{
							echo "<strong><u>Books Name - Writter Name</u></strong> <br>";
						}

						#table name = echo "$values<br>";



			$bname=$book_name = implode($s_item,explode($s_item, $row['book_name']));
						echo "<img src='images/logo/search.gif' weight=30px height=30px>";
						echo '<br>';
					$var = $row['bookid'];
					$tab = $values;
					echo "<a href = book_view.php?val=$var&cat=$tab>";		
						echo "".$bname."<b>--by--</b>".$row['writter_name'].'<br />';
						$t = 0;
					}
					else{
			if(strpos(strtolower($row['writter_name']), strtolower($s_item)))
			{
					$writter_name = implode($s_item,explode($s_item, $row['writter_name']));
					echo "<img src='images/logo/search.gif' weight=30px height=30px>";
						echo '<br>';
					$var = $row['bookid'];
					$tab = $values;
					echo "<a href = book_view.php?val=$var&cat=$tab>";		
						echo $row['book_name']."<b>--by--</b>".$row['writter_name'].'<br />';
						$t = 0;
							$t = 0;
						}
					}
				}
			}
			if($t) 
	
				echo "<center><img src=images/logo/sorry.png weight=40% height=40%> <br>No Result Found</font> <br><br><a href = contact.php? ><font color='Black' size='4'>Contact Us</a> For <font color=red face=Candara size=6> $s_item </font> Book</font></center>";


		}

		search_item($tables, $s_item, $db);
	
		 



		}
		else
		{
			echo "<img src=images/logo/notfound.png weight=40% height=40%> </br> <font face=Corbel>No Search Keyword Found! <br>Search A Item by String or Char";
		}

	?>
	</center>
</p>
</html>