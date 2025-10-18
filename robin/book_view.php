<?php session_start();
?>
<?php
    
    if($_GET["val"] && $_GET["cat"])
    {
      $vala = $_GET["val"];
      $table = $_GET["cat"];
    // echo $vala;
    // echo '<br>';
    // echo $table;
    }
    if(!$_GET["val"] or  !$_GET["cat"])
    {
      echo 'parameter not passed';
    }
  ?>
<!DOCTYPE html>
<html>
<head>
  <title>Book View</title>
    <link rel="stylesheet" type="text/css" href="style.css" />

</head>
<body>
  <div id = "header">
        <a href="index.php"><img src="images/logo/logo1.png" height="70" width="70" style = "float: left;"/></a>
        <div id = "search_box">
          <form action="search_result.php" method = "GET">
            
<input type="ala" name="oka" placeholder="Search" placeholder="Search" Value="search">
            <input type="submit" name="submit"   style = "background-color: white;">
          </div></form></div></div>
          <form action="book_view.php" > 
<div id = 'h1' style='height: 100px; margin: 0px;'><?php
    $db = mysqli_connect("sql204.epizy.com", "epiz_33827072","robin123", "epiz_33827072_books");
    $tables = ['computer_science', 'historical' , 'drama'];
      foreach($tables as $values){
        $sql = "SELECT * FROM $values";
        $result = mysqli_query($db, $sql);
        $cc = 1;
        while($row = mysqli_fetch_array($result))
          {$p = 'images/book_images/'.$row['image'];
        $var = $row['bookid'];
          $tab = $values;
            
          $p = 'images/book_images/'.$row['image'];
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
  <font color="black">
  <div id = "h1" style = "margin: 5px 0px 5px 0px;">
        <div id = "h1" style = "margin:100px; margin-left: 23%; text-align: center; width: 50%;padding: 20px">
          <h1>Book View</h1>
          <div id = "title"><b><?php echo "Book S ID: <b>#</b><font face=Consolas>$table$vala</font> "; ?></b>
<form action="payment.php">
<?php

$key = array("bookid", "book_name", "writter_name", "description", "image", "price");
      $sql = "SELECT * FROM `$table` WHERE bookid = '$vala'";
    $db = mysqli_connect("sql204.epizy.com", "epiz_33827072","robin123", "epiz_33827072_books");
    $profile = mysqli_fetch_array(mysqli_query($db, $sql));
     $x = 'Book Category '.$table.'Book ID '.$profile['bookid'].' Book Name '.$profile['book_name'].' Writter Name '.$profile['writter_name'].' Descripton '.$profile['description'].' Image /images/book_images/'.$profile['image'].' Book Price '.$profile['price'];
      //echo $x;
     $price = $profile['price'];
$filepath = 'images/qr/book/';
echo $filename = $profile['book_name'];
include('phpqrcode/qrlib.php');
    QRcode::png($x,$filepath.$filename.'.png');
    echo "<img src='images/qr/book/$filename.png' height=40 width=40 style=text-align: left> ";
    echo "<div style=float:right; padding:50px><a href = 'payment.php?val=$vala&cat=$table&price=$price' class='add-to-cart-btn'> Add To Cart</a></div>";
  
?>


</form>




          </div>
  <?php
    $key = array("bookid", "book_name", "writter_name", "description", "image", "price");
    $list = array("Book id", "BooK Name", "Writter Name", "Descripton", "Image", "Price");
      $sql = "SELECT * FROM `$table` WHERE bookid = '$vala'";
      $inqurey = "SELECT image FROM `$table` WHERE bookid = '$vala'";
    $db = mysqli_connect("sql204.epizy.com", "epiz_33827072","robin123", "epiz_33827072_books");
    $img = $db->query($inqurey);



    $profile = mysqli_fetch_array(mysqli_query($db, $sql));
    $c = 1;
    foreach($key as $value){
      if($c%2 != 0){
        $r = "r1";
      }
      else{
        $r = "r2";
      }
      if($value=='image')
      {
        $img = 'images/book_images/'.$profile[$value];
        ?>
        <div id=r3>
          <font color='red' face="arial">Image: </font> <br>
        <img border="color: powderblue" src="<?php  echo $img; ?>" style="width: 40%; height: 55%">

</div> 
        <?php
      }
      else
      {
      echo "<div id = '".$r."' ><font face=cambria>";
      print_r($list[$c-1]);
      echo " : $profile[$value]</font></div>";
      }
      
      $c += 1;
    } 
  ?>
        </div>
      </div>
</body>
</html>

