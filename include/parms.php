<?php

function insert_get_parms($arr){


global $prefix,$db,$smarty,$root;

$did=$arr['did'];
$langs=$arr['langs'];
$exid=$arr['exid'];
$istitle=$arr['istitle'];
$isfix=$arr['isfix'];
if(empty($did) or empty($langs) or empty($exid)) return false;

if($istitle==true){
$re1s = $db->query("select * from {$prefix}_extend where id=$exid");
$re1r = $db->getarray($re1s);
return $re1r[$langs.'_value'];
}else{
$re1s = $db->query("select * from {$prefix}_extend_data where did=$did and langs='".$langs."' and exid=$exid");
$re1r = $db->getarray($re1s);

$re2s = $db->query("select typeof from {$prefix}_extend where id=$exid");
$re2r = $db->getarray($re2s);
if($re2r['typeof']=='file' and $re1r['value']){
 if(!$isfix){
  $re1r['value']=$root."/upload/system/".$re1r['value'];
 }
}

return $re1r['value'];
}
}




?>