<html>
    <head>
        <title>
            Home
        </title>
        <link rel="stylesheet" type="text/css" href="style.css" />
    </head>
    <body>

            <div id = "header">
                <a href="index.php"><img src="images/logo/logo1.png" height="70" width="70" style = "float: left;"/></a>
                <div id = "search_box">
                        <form action="search_result.php" method = "GET">
                                
<input type="ala" name="oka" placeholder="Search" placeholder="Search" Value="search">
                                <input type="submit" name="submit" value = "Search" style = "background-color: white;">
                        </form></div></div> 
<?php
if($email!=$admin)
                {
                  echo "<a href = 'profile.php'><img src = 'images/users_images/$email.jpg' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <ul style = 'text-align: center;'><li>Home</li><li><a href = 'profile.php' style = 'color: white; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: white; text-decoration: none;'>Contact</a></li></ul>";
                }
                else
                {
                  echo "<a href = 'profile.php'><img src = 'images/users_images/$email.jpg' width = 50;height = 50 style = 'margin-left: 5px; float: left;'/></a> <ul style = 'text-align: center;'><li>Home</li><li><a href = 'profile.php' style = 'color: white; text-decoration: none;'>Profile</a></li><li>Notification</li><li>Request</li><li><a href = 'contact.php' style = 'color: white; text-decoration: none;'>Contact</a></li><li><a href = 'db_manage.php' style = 'color: white; text-decoration: none;'>DB Manageme</a></li></ul>";
                }
?>

                        <center>
                        
<?php
  
    $book_name= $_POST['bookn'];
        $writter_name = $_POST['Writter'];
        $description = $_POST['des'];
        $price = $_POST['Price'];
        $tablename = $_POST['tablea'];
        #$image = $_POST['image'];
        $currentDir = getcwd();
     
      $fileName = $_FILES['image']['name'];
      $fileTmpName  = $_FILES['image']['tmp_name'];

       $uploadDirectory = "/images/book_images/";
       $uploadPath = $currentDir . $uploadDirectory . basename($book_name.'.jpg');
           
$ok= move_uploaded_file($fileTmpName, $uploadPath);

        //connect to database.
        $db = new mysqli("localhost", "root", "",'books');
        if($db->connect_error)
        {
          
        }
/*
else
{
        echo "Success DB";
}*/
?>

<div id="Errchk">
        <b>
<?php
$sql='Null';
echo '<br>';
        //sql for insert into database.
if(empty($book_name) || empty($writter_name) || empty($description) ||  empty($price) || empty($tablename) ||(!$fileName))
{
       if(empty($book_name))
       {
        echo 'Book Name is empty <br>';
       }
       if(empty($writter_name))
       {
        echo 'Writter Name is empty<br>';
       }
       if(empty($description))
       {
        echo 'Descritpion Name is empty<br>';
       }
      
       if(empty($price))
       {
        echo 'Book Prime is empty<br>';
       }
       if(empty($tablename))
       {
        echo 'Table Name is empty<br>';
       }
       if(!$fileName)
       {
        echo '<img src=images/logo/subject.png> Error Image';
       }
        //inserting data into database.
}
else
{
        $sql = "INSERT INTO $tablename ( book_name, description,writter_name,  image, price) VALUES ( '$book_name', '$description', '$writter_name', '$book_name.jpg', '$price')";
        echo "<br>";
        echo "Good Gob! Book ADDED";

        


?></b></div>
<div id="Succchk">
        <?php
        if($db->query($sql)===TRUE)
{
        echo "<font color=black>Success!<br>Book</font><b><font color=red> ".$book_name."</font></b> <font color=black>Added INTO ".$tablename." Table</font>" ;;
}
else
{
        echo "Failed <br> SQL = ". $sql . "<br> <font color=red><b>Error:-</b></font> " . $db->error;
}

$db->close();

}
        
  
  
?>
        </div>
</center>
</body></html>