<!DOCTYPE html>
<html>
<body>
<?php
$f_name=$_GET['name'].".txt";

$fh=fopen($f_name,"w");
fwrite($fh,$_GET['data']);
fclose($fh);
//echo 'saved'.'</br>';
//echo $f_name.'</br>';
//echo $_GET['data'].'</br>';
?>
</body>
</html>