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
<tr><td> Admin Developer</td><td> Logged In</td><td> Tuesday </td><td> 12-11-2019 </td><td> 07:34:34pm</td><br>
<tr><td> Admin Developer</td><td> Logged In</td><td> Tuesday </td><td> 12-11-2019 </td><td> 07:35:50pm</td><br>
<tr><td>  </td><td> Log Out</td><td> Tuesday </td><td> 12-11-2019 </td><td> 07:37:09pm</td><br>
<tr><td> Admin Developer</td><td> Logged In</td><td> Tuesday </td><td> 12-11-2019 </td><td> 07:37:18pm</td><br>
<tr><td>  </td><td> Log Out</td><td> Tuesday </td><td> 12-11-2019 </td><td> 07:37:44pm</td><br>
<tr><td> Admin Developer</td><td> Logged In</td><td> Tuesday </td><td> 12-11-2019 </td><td> 07:37:45pm</td><br>
<tr><td> Admin Developer</td><td> Logged In</td><td> Tuesday </td><td> 12-11-2019 </td><td> 07:38:21pm</td><br>
<tr><td> Admin Developer</td><td> Logged In</td><td> Tuesday </td><td> 12-11-2019 </td><td> 07:39:28pm</td><br>
<tr><td> Admin Developer</td><td> Logged In</td><td> Tuesday </td><td> 12-11-2019 </td><td> 07:39:45pm</td><br>
<tr><td> Admin Developer</td><td> Log Out</td><td> Tuesday </td><td> 12-11-2019 </td><td> 07:39:51pm</td><br>
<tr><td> Admin Developer</td><td> Logged In</td><td> Tuesday </td><td> 12-11-2019 </td><td> 07:40:07pm</td><br>
<tr><td> Admin Developer</td><td> Log Out</td><td> Tuesday </td><td> 12-11-2019 </td><td> 07:46:21pm</td><br>
<tr><td> a a</td><td> Log Out</td><td> Tuesday </td><td> 12-11-2019 </td><td> 07:46:52pm</td><br>
<tr><td> a a</td><td> Log Out</td><td> Tuesday </td><td> 12-11-2019 </td><td> 07:47:25pm</td><br>
<tr><td> a a</td><td> Log Out</td><td> Tuesday </td><td> 12-11-2019 </td><td> 07:47:47pm</td><br>
<tr><td> Admin Developer</td><td> Logged In</td><td> Tuesday </td><td> 12-11-2019 </td><td> 07:47:50pm</td><br>
<tr><td> Admin Developer</td><td> Log Out</td><td> Tuesday </td><td> 12-11-2019 </td><td> 07:48:19pm</td><br>
<tr><td> admin@dffsdf.com admin@dffsdf.com</td><td> Sign Up</td><td> Tuesday </td><td> 12-11-2019 </td><td> 07:48:43pm</td><br>
<tr><td> Admin Developer</td><td> Logged In</td><td> Wednesday </td><td> 13-11-2019 </td><td> 05:49:23am</td><br>
<tr><td> Admin Developer</td><td> Log Out</td><td> Wednesday </td><td> 13-11-2019 </td><td> 05:50:09am</td><br>
<tr><td> Admin Developer</td><td> Logged In</td><td> Sunday </td><td> 17-11-2019 </td><td> 05:07:57am</td><br>
<tr><td> Admin Developer</td><td> Logged In</td><td> Monday </td><td> 18-11-2019 </td><td> 05:16:15pm</td><br>
<tr><td> Admin Developer</td><td> Log Out</td><td> Monday </td><td> 18-11-2019 </td><td> 05:18:15pm</td><br>
<tr><td> Admin Developer</td><td> Logged In</td><td> Monday </td><td> 18-11-2019 </td><td> 05:23:51pm</td><br>
<tr><td> Admin Developer</td><td> Logged In</td><td> Monday </td><td> 18-11-2019 </td><td> 05:32:56pm</td><br>
<tr><td> Yasir arafat</td><td> Logged In</td><td> Saturday </td><td> 18-03-2023 </td><td> 06:56:30pm</td><br>
<tr><td> Yasir arafat</td><td> Log Out</td><td> Saturday </td><td> 18-03-2023 </td><td> 06:56:36pm</td><br>
<tr><td> Yasir arafat</td><td> Logged In</td><td> Saturday </td><td> 18-03-2023 </td><td> 06:56:49pm</td><br>
<tr><td> Yasir arafat</td><td> Log Out</td><td> Saturday </td><td> 18-03-2023 </td><td> 07:12:50pm</td><br>
<tr><td> Robin Mia</td><td> Sign Up</td><td> Saturday </td><td> 18-03-2023 </td><td> 07:14:09pm</td><br>
