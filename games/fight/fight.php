<!DOCTYPE html>
<html>
<body>
<?php

$f_name=$_POST['type'].'/'.$_POST['name'].".txt";
$data = $_POST['data'];
$fh=fopen($f_name,"w");
fwrite($fh,$data);
fclose($fh);
//echo $f_name.'</br>';
//echo $data .'</br>';
echo 'saved'.'</br>';
//echo $f_name.'</br>';
//echo $_GET['data'].'</br>';

?>
</body>
</html>