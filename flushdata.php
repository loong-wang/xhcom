<?php

ob_end_flush();
ob_implicit_flush(1);
	echo 'begin...<br>';
//flush();  //直接推送到浏览器
for($i=0;$i<10;$i++)
{
    echo 'loading '.$i.'0%<br>';
    // 如果浏览器已关闭
    if ( connection_aborted() )
    {
        exit;  //如果希望关了浏览器后程序继续执行，把这行去掉即可
    }
    //flush();
    sleep(1);
}


exit();
require_once('include/config.php');             // 调用配置文件
require_once('include/db_mysql.php');           // 调用数据库类
//require_once('include/common.inc.php');         // 调用公共配置文

require_once 'php-pinyin/PinYin/PinYin.class.php';


$re1s = $db->query("select * from php_citys");
while($re1r = $db->getarray($re1s)) {
 mysql_query("UPDATE php_citys set pinyin='".join('', PinYin::toPinyin($re1r['text']))."' where id='".$re1r['id']."'");
}




exit();


function fixdata($fixstr,$type) {
 if($type=='company'){
   $str="未知";
   if(is_numeric(strpos($fixstr,"移动"))) $str='移动';
   if(is_numeric(strpos($fixstr,"联通"))) $str='联通';
   if(is_numeric(strpos($fixstr,"电信"))) $str='电信';
   if(is_numeric(strpos($fixstr,"虚拟"))) $str='虚商';
   if(is_numeric(strpos($fixstr,"虚商"))) $str='虚商';
 }
 if($type=='province'){
  $str=str_replace("省","",$fixstr);
  $str=empty($str)?"未知":$str;
 }
 if($type=='city'){
  $str=str_replace("市","",$fixstr);
  $str=empty($str)?"未知":$str;
 }
 return $str;
}





$redis = new Redis();  
$redis->connect('127.0.0.1', 6379);//serverip port
$redis->auth('PNTb8jLNSc');//my redis password 



$i=0;
$all=100;
echo '30分钟未完成自动刷新<head><meta http-equiv="refresh" content="1800;url=flushdata.php"></head>';
//$re1s = $db->query("select count(id) as count,precode from php_mobiles where city='' group by precode,city order by count asc limit 0,10");
$re1s = $db->query("select count(id) as count,precode from php_mobiles where city = '' GROUP BY precode,city limit 0,$all");
while($re1r = $db->getarray($re1s)) {
$i++;
$precode=$re1r['precode'];
mysql_query("UPDATE php_mobiles as m INNER JOIN php_mobiles as b ON m.id = b.id set m.company='".fixdata($redis->hGet($precode, 'isp'),"company")."',m.province='".fixdata($redis->hGet($precode, 'province'),"province")."',m.city='".fixdata($redis->hGet($precode, 'city'),"city")."' where m.precode = $precode and m.company='未知'");
echo $precode." 完成修复 (".$i."/".$all.")<br>";
sleep(1);
}
echo '<head><meta http-equiv="refresh" content="3;url=flushdata.php"></head>';
	

//for($i=0;$i<10;$i++)
//{
//    echo 'loading '.$i.'0%<br>';
//    sleep(1);
//}
?>