<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
	<title>Log</title>
	  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>

</head>
<body>
	            <?php 
                if(isset($_SESSION['status'])){
                	$email = $_SESSION['email'];
                	if($email!='admin@boipori.com')
                	{
                		header('Refresh: 1;URL=index.php'); 
}
                	}
                	else
                	{
                		header('Refresh: 1;URL=index.php'); 
                	}

                
                ?>
	<div id="container">
<table class="table table-striped">
	<thead>
		<tr>
	<th>Name</th>
	<th>Action</th>
	<th>Day</th>
	<th>Date</th>
	<th>Time</th></tr></thead><tbody>

<tr><td> Shanto Islam</td><td> Sign Up</td><td> Sunday </td><td> 17-11-2019 </td><td> 05:02:39pm</td><br>
<tr><td> Yasir Arafat</td><td> Logged In</td><td> Monday </td><td> 18-11-2019 </td><td> 12:38:30am</td><br>
<tr><td> Yasir Arafat</td><td> Log Out</td><td> Tuesday </td><td> 19-11-2019 </td><td> 01:08:40am</td><br>
<tr><td> dj remix</td><td> Log Out</td><td> Tuesday </td><td> 19-11-2019 </td><td> 01:32:05am</td><br>
<tr><td> Admin Developer</td><td> Logged In</td><td> Wednesday </td><td> 20-11-2019 </td><td> 06:35:38pm</td><br>
<tr><td> Admin Developer</td><td> Log Out</td><td> Wednesday </td><td> 20-11-2019 </td><td> 06:35:45pm</td><br>
<tr><td> Admin Developer</td><td> Logged In</td><td> Wednesday </td><td> 20-11-2019 </td><td> 06:36:01pm</td><br>
<tr><td> Admin Developer</td><td> Log Out</td><td> Wednesday </td><td> 20-11-2019 </td><td> 06:36:18pm</td><br>
<tr><td> A A</td><td> Logged Out</td><td> Wednesday </td><td> 20-11-2019 </td><td> 06:37:14pm</td><br>
<tr><td> Admin Developer</td><td> Logged In</td><td> Wednesday </td><td> 20-11-2019 </td><td> 06:37:17pm</td><br>
<tr><td> Admin Developer</td><td> Logged Out</td><td> Wednesday </td><td> 20-11-2019 </td><td> 06:37:21pm</td><br>
<tr><td> Admin Developer</td><td> Logged In</td><td> Wednesday </td><td> 20-11-2019 </td><td> 06:40:40pm</td><br>
<tr><td> Test bro</td><td> Sign Up</td><td> Wednesday </td><td> 20-11-2019 </td><td> 06:41:41pm</td><br>
<tr><td> Test bro</td><td> Logged Out</td><td> Wednesday </td><td> 20-11-2019 </td><td> 06:42:11pm</td><br>
<tr><td> Yasir Arafat</td><td> Logged Out</td><td> Wednesday </td><td> 20-11-2019 </td><td> 06:48:11pm</td><br>
