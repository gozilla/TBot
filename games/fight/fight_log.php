<!DOCTYPE html>
<html>
<body>
<?php
$f_name=$_GET['type'].'/'.$_GET['name'].".txt";
$fd = fopen($f_name,'r') or die("Не удалось открыть лог!");
while(!feof($fd))
{
    $str = fgets($fd);
	$array = json_decode($str);
	//var_dump($array);
	foreach ($array as $i => $value) 
	{
		echo $value.'</br>';
	}
}
fclose($fd);
?>
</body>
</html>