<?php 
$file = "default.png"; 
$pic = file_get_contents($file); 
header("Content-type: image/*"); 
echo $pic; 

?> 