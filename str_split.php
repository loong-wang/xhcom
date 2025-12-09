
<?php

$str="18702312111";
$str=str_split($str);
$str=array_count_values($str);
if(max($str)>=5){
 echo array_search(max($str),$str);
}

?>

