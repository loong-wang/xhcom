<?php 
header("Content-Type: text/html; charset=UTF-8");
require_once('purview.php'); // 后台安全权限文件
require_once('../include/function.php'); // 调用函数库
require_once('../include/page.class.php'); // 调用分页类
require_once('../include/uploadfile.class.php'); // 调用上传类

$_POST['cn_title']='营销地图';
$_POST['extend']='map.html';
$_POST['type']='news';
$_POST['route']=md5(time()).".html";
$_POST['compositor']='99999';
$_POST['available']='1';
$_POST['pagesize']='999';



$db->insert_list("{$prefix}_product_dir", $_POST, '|cn_title|extend|type|route|compositor|available|pagesize');
$iid=$db->getid();

$i=0;

$doc = new DOMDocument(); 
$doc->load('install_map.xml'); //读取xml文件 
$humans = $doc->getElementsByTagName( "php_product" ); //取得humans标签的对象数组 
foreach( $humans as $human ) 
{ 
$names = $human->getElementsByTagName( "cn_title" ); //取得name的标签的对象数组 
$name = $names->item(0)->nodeValue; //取得node中的值，如<name> </name> 
$sexs = $human->getElementsByTagName( "value" ); 
$sex = $sexs->item(0)->nodeValue; 
$array[$i]['cn_title']=$name;
$array[$i]['value']=$sex;
$i++;
} 

$r=0;
foreach($array as $ar){
if($obj==$ar['cn_title']){
$x[$r-1]['pinying']=$ar['value'];
}else{
$x[$r]['cn_title']=$ar['cn_title'];
$x[$r]['coordinate']=$ar['value'];
}
$obj=$ar['cn_title'];
$r++;
}

$_POST['did']=$iid;
foreach($x as $b){

$_POST['cn_title']=$b['cn_title'];
$_POST['coordinate']=$b['coordinate'];
$_POST['pinying']=$b['pinying'];
$_POST['time']=time();

$db->insert_list("{$prefix}_product", $_POST, '|did|cn_title|coordinate|pinying|time');
}


?>
安装成功！