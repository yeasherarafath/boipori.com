<!DOCTYPE html>
<html>
<title>Movie Search</title>
   

<link rel="stylesheet" type="text/css" href="style.css" />
<form action="gldrivedl.php" method="post">
  
  <input type="text" class="yaa-project" name="gdriveid" placeholder="Taitanic">
    <input name="gldirvedl" class = "yaaprojectbtn" type="submit" value="Search Movie" />
</form>
<body>
    
    <?php
if(isset($_POST['gldirvedl']))
{
    $gdriveid = $_POST['gdriveid'];
    if($gdriveid != Null)
    {
        echo '<div id="Result">You are searching '.$gdriveid. ' in ';
        $final_link = 'https://drive.google.com/uc?id=$id&export=download'
        #echo $final_link. '<br>';
        #echo " ".$final_link;
        echo"Redirecting To Southfreak Site for <font color=white face=Arial><b> $item</b> </u> </font> Within <img src=img/timmer.gif width=1%> Sec<br>";
         #header("Refresh:5; url=$final_link" );
         



        }
        }
?>
</div>
</body>
</html>
