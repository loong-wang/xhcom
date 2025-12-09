<?php
require_once('include/config.php');             // 调用配置文件
require_once('include/db_mysql.php');           // 调用数据库类
require_once('include/common.inc.php');         // 调用公共配置文


function getscan($str,$n=0){
global $n;
 $len=strlen($str);
 for($i=1;$i<=$len-$n;$i++){
  if(strlen(substr($str,$n,$i))>=5 and strlen(substr($str,$n,$i))<11)  $res.= substr($str,$n,$i)." ";
 }
$n++;
if($n<$len) $res.=getscan($str,$n);
 return rtrim($res," ");
}





$step=10;

$re0s = $db->query("select * from {$prefix}_setup where id=1");
$re0r = $db->getarray($re0s);
$currentid=$re0r['currentid'];

$cutid=$currentid+$step;

$re1s = $db->query("select max(id) as lastid from {$prefix}_mobiles");
$re1r = $db->getarray($re1s);


if($cutid>$re1r['lastid']) die('已完成所有任务');
$k=0;
$re1s = $db->query("select id,mobile from {$prefix}_mobiles where id > $currentid limit $step");

while($re1r = $db->getarray($re1s)) {
 $sqltext[$k]['id']="'".$re1r['id']."'";
 $lid=$re1r['id'];
 $n=0;
 $sqltext[$k]['fullarea']="'".getscan(trim($re1r['mobile']))."'";
 $k++;
}
foreach($sqltext as $key=>$value){
 $mainsql=$mainsql."(".implode($value,",")."),";
}
$mainsql=rtrim($mainsql,",");

die("INSERT INTO {$prefix}_fullarea (id,fullarea) VALUES ".$mainsql);
mysql_query("INSERT INTO {$prefix}_fullarea (id,fullarea) VALUES ".$mainsql);
$db->update("update {$prefix}_setup set currentid=".$lid." where id=1");
echo 'okay';
//echo '<head><meta http-equiv="refresh" content="10"><meta http-equiv="refresh" content="3;url=upnewfull.php"></head>';




?>