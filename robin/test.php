<div id = "search_box">
          <form action="search_result.php"  method = "GET">
            
<input type="ala" name="oka" placeholder="Search" id="sb" >
            <input type="submit" name="submit"   style = "background-color: white;"></form></div>
<script>

  var arr = ["Hello world!", "Search a xx"];
  var x = Math.floor(Math.random() * 2);

  var i = 0;
  var text = arr[x];
  function animSearchBox(){
    i+=1;
    var subText = text.slice(0, i);
    var d = document.getElementById('sb').placeholder  = subText;
    if(i>=text.length){
      text = arr[x];
       i = 0;
    }
}
setInterval(animSearchBox, 200);
</script>