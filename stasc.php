<html>
<head>
<title>Students</title>
<style>
body {
 background:lightpink; 
 text-align:center; 
 font-family:Arial; }
</style>
</head>
<body>
<div class="container">
<?php
$a=array("miya","fiya","riya","liya","siya");
echo "<h3>Original</h3>"; print_r($a);
asort($a);
echo "<h3>Ascending</h3>"; print_r($a);
arsort($a);
echo "<h3>Descending</h3>"; print_r($a);
?>
</div>
</body>
</html>
