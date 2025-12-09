<?php
require_once('include/config.php');             // 调用配置文件
require_once('include/db_mysql.php');           // 调用数据库类
require_once('include/common.inc.php');         // 调用公共配置文

if(is_numeric(stripos($_SERVER['HTTP_HOST'],"pcsearch"))){

}else{
require_once('include/smarty_con.php');         // 调用smarty文件
require_once('include/function.php');           // 调用基本函数库
require_once('include/page.class.php');         // 调用分页类
require_once('include/include_top.php');         // 调用公共配置文
}



$act=$_GET['act'];
if($act=='city'){
 $parentid=empty($_POST['parentid'])?0:$_POST['parentid'];
 $re1s = $db->query("select * from {$prefix}_citys where parentid=$parentid");
 $res=array();
 while($re1r = $db->getarray($re1s)) {
  $res[]=array('id'=>$re1r['id'],'text'=>$re1r['text'],'parentid'=>$re1r['parentid']);
 }
 exit(json_encode($res));
}



if($act=='area'){
 $parentid=empty($_POST['parentid'])?'':$_POST['parentid'];
 
 if($parentid) {
  $re1s = $db->query("select * from {$prefix}_area_count where super!=area and super='".$parentid."' order by count desc");
 }else{
  $re1s = $db->query("select * from {$prefix}_area_count where super='".$parentid."' order by count desc");
 }
 $res=array();
 while($re1r = $db->getarray($re1s)) {
  $res[]=array('id'=>$re1r['area'],'text'=>$re1r['area'],'parentid'=>$re1r['super']);
 }
 exit(json_encode($res));
}



require_once('include/patten.php');


//$forceindex=empty($_REQUEST['company'])?'':" FORCE INDEX ( company ) ";

	 if ($_REQUEST['price1_min']>0 or $_REQUEST['price1_max']>0){
	  $orderby=" order by m.price1 desc";
	 }

	 
     $orderbyqu=empty($_GET['orderby'])?0:$_GET['orderby'];
	 if($orderbyqu==0)  $orderby=" order by m.isrecom desc,m.id desc";
     if($orderbyqu==1)  $orderby=" order by m.price1 desc";
	 if($orderbyqu==2)  $orderby=" order by m.price1 asc";
	 if($orderbyqu==3)  $orderby=" order by m.mobile asc";
	 if($orderbyqu==4)  $orderby=" order by m.mobile desc";
	 if($orderbyqu==5)  $orderby=" order by id desc";
	 
	 
	// if($orderbyqu==3)  $orderby=" order by m.id desc";
//	 if($orderbyqu==3 and empty($orderby))  $orderby=" order by m.id desc";


	 if($partten){
     // $orderby=" order by t.".$preg." asc";
	 // if($orderbyqu==1)  $orderby=str_replace("asc","desc",$orderby)." , t.price1 desc";
	//  if($orderbyqu==2)  $orderby=$orderby." , t.price1 asc";
	   if($orderbyqu==1)  $orderby=" order by  m.price1 desc";
	   if($orderbyqu==2)  $orderby=" order by  m.price1 asc";
	   	  if($orderbyqu==1 or $orderbyqu==2 and ($_REQUEST['company'] or $_REQUEST['province'] or $_REQUEST['city'] or ($_REQUEST['price1_min']>0 or $_REQUEST['price1_max']>0))){
            if($orderbyqu==1)  $orderby=" order by  m.price1 desc";
            if($orderbyqu==2)  $orderby=" order by  m.price1 asc";
	      }

	 }

//	 if($moborder){
//      $orderby=$moborder;
//      if($orderbyqu==1)  $orderby=" order by  m.price1 desc";
//	  if($orderbyqu==2)  $orderby=" order by  m.price1 asc";
//	 }
	 
	 
	 $pages =$_GET['pages'];
	 $page =empty($_GET['page'])?1:$_GET['page'];
	 $perpage = empty($_GET['limit'])?30:$_GET['limit'];
	 $pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据




////旧的


//if($parttensql){
//
//if($forceindex) $tinyforce="";
////die("select m.* from {$prefix}_tiny_mobiles t inner join {$prefix}_mobiles m on t.id=m.id where ($parttensql) $addsql order by t.id desc limit $pbegin, $perpage");
// if(empty($_REQUEST['mod'])){
//$mysql="select m.* from {$prefix}_tiny_mobiles t inner join {$prefix}_mobiles m $forceindex on t.id=m.id where ($parttensql) $addsql  $orderby limit $pbegin, $perpage";
//
//
////$mysql="select m.* from {$prefix}_tiny_mobiles t inner join (select id,price1 from {$prefix}_mobiles where ".ltrim(str_replace("m.","",$addsql)," and").")m on m.id=t.id where ".ltrim($parttensql," 1=1 and")." $orderby limit $pbegin, $perpage";
////
////
////$addsql=ltrim($addsql," and");
////if($addsql) $addsql="where ".$addsql;
////$mysql="select m.* from {$prefix}_mobiles m $forceindex inner join (select id from {$prefix}_tiny_mobiles where ".str_replace("t.","",$parttensql)." limit 9999999)t on m.id=t.id ".ltrim($addsql," and")."  $orderby limit $pbegin, $perpage";
//
//
//if($_REQUEST['test']) die($mysql);
//
//
//
////$mysql="
////select * from {$prefix}_mobiles where id in(select m.id from {$prefix}_tiny_mobiles t inner join {$prefix}_mobiles m $forceindex on t.id=m.id where ($parttensql) $addsql) ".str_replace("m.","",$orderby)." limit $pbegin, $perpage
////";
////
////
////$ids = array();
////$mysql="select m.id from {$prefix}_tiny_mobiles t inner join {$prefix}_mobiles m $forceindex on t.id=m.id where ($parttensql) $addsql";
////if($_REQUEST['test']) echo $mysql;
////$re0s = $db->query($mysql);
////while($re0r = $db->getarray($re0s)) {
//// $ids[] = $re0r['id'];
////}
////$idstr = join(',',$ids);
////$mysql="
////select * from {$prefix}_mobiles where id in($idstr) ".str_replace("m.","",$orderby)." limit $pbegin, $perpage
////";
//
//
//
//
//
////echo "select m.* from {$prefix}_tiny_mobiles t inner join {$prefix}_mobiles m on t.id=m.id where ($parttensql) $addsql $orderby limit $pbegin, $perpage";
//	 $re1s = $db->query($mysql);
////	 echo "select m.* from {$prefix}_tiny_mobiles t inner join {$prefix}_mobiles m on t.id=m.id where ($parttensql) $addsql $orderby limit $pbegin, $perpage";
//	// echo "select m.* from {$prefix}_tiny_mobiles t inner join {$prefix}_mobiles m on t.id=m.id where ($parttensql) $addsql $orderby limit $pbegin, $perpage";
// }else{$upsql="select m.id from {$prefix}_tiny_mobiles t inner join {$prefix}_mobiles m on t.id=m.id where ($parttensql) $addsql";}
//  if(!is_numeric($pages)){
//   //$tal     = $db->getarray($db->query("select COUNT(t.id) as rows from {$prefix}_tiny_mobiles t inner join {$prefix}_mobiles m on t.id=m.id where ($parttensql) $addsql")); // 总记录条数
//   $tal     = $db->getarray($db->query("explain $mysql"));
//  // die("explain $mysql");
// }
// 
// 
//	 
//}else{
//
//
//
//
// if(empty($_REQUEST['mod'])){
//$mysql="select m.*,from_unixtime(m.addtime,'%Y-%m-%d') as addtime, IF(m.city='',m.province,m.city) as listcity from {$prefix}_mobiles m $forceindex $addsql $orderby limit $pbegin, $perpage";
////die($mysql);
//	 $re1s = $db->query($mysql);
// }else{$upsql="select m.id, IF(m.city='',m.province,m.city) as listcity from {$prefix}_mobiles m $addsql";}
// 
// if(!is_numeric($pages)){
// $tal     = $db->getarray($db->query("explain select * from {$prefix}_mobiles m  $addsql"));
////  $ret=$_REQUEST;unset($ret['page']);unset($ret['pages']);
////  if(sizeof($ret)>0){
////     $tal     = $db->getarray($db->query("select COUNT(m.id) as rows from {$prefix}_mobiles m  $addsql")); // 总记录条数
////  }else{
//// 	 $tal     = $db->getarray($db->query("explain select * from {$prefix}_mobiles m  $addsql"));
////  }
//
//
// }
// 
// 
// 
//
//	
//	 
//}
////旧的




 if(empty($_REQUEST['mod'])){
//$mysql="select m.*,from_unixtime(m.addtime,'%Y-%m-%d') as addtime, IF(m.city='',m.province,m.city) as listcity from {$prefix}_mobiles m $forceindex $addsql $orderby limit $pbegin, $perpage";
$idsql=0;
$mysql="select m.id from {$prefix}_mobiles m $forceindex $ignoreindex $addsql $orderby limit $pbegin, $perpage";
//$mysql="select id,mobile,addtime,city,province,company,price1 from {$prefix}_mobiles where id in (1,9,3,5,6) order by find_in_set(id,'1,9,3,5,6')";  
if($_REQUEST['test']) die($mysql);
$re1s = $db->query($mysql);
while($re1r = $db->getarray($re1s)) {
 $arr[]=$re1r['id'];
}
if(sizeof($arr)){
$idsql=implode(",",$arr);
}
$mysql="select m.id,m.mobile,m.addtime,m.city,m.province,m.company,m.price1,m.price3,m.face from {$prefix}_mobiles m where id in (".$idsql.") order by find_in_set(id,'".$idsql."')";
$re1s = $db->query($mysql);  
   
 }else{$upsql="select m.id, IF(m.city='',m.province,m.city) as listcity from {$prefix}_mobiles m $addsql";}
 
 
if(!is_numeric($pages)){
  if(!is_numeric($_REQUEST['lastkey']) and is_numeric(trim($_REQUEST['keyword']))){
  $tal     = $db->getarray($db->query("SELECT count( id ) AS rows FROM {$prefix}_mobiles m $addsql"));
 }else{
  $tal     = $db->getarray($db->query("explain select * from {$prefix}_mobiles m  $addsql"));
 }

}
 
 
 
 
$total   = $tal['rows'];

	 unset($res);
	 while($re1r = $db->getarray($re1s)) {
	  $r['id']=$re1r['id'];
	  


  if(!preg_match("/$valuematch/i",$re1r['mobile'])) continue;

  
  
  
  
	  
	  $r['mobile']=HELPER::fix_mobile($re1r['mobile']);
	  $r['addtime']=date("Y-m-d",'%Y-%m-%d');
	  $r['listcity']=empty($r['city'])?$r['province']:$r['city'];
	  $r['area']=$re1r['city'];
	  //$r['area']=$re1r['province'].$re1r['city'];
	  $r['company']=$re1r['company'];
	  $r['price1']="¥ ".ceil((100+$discount)/100*$re1r['price1']);
	  $r['price1']=empty($re1r['face'])?$r['price1']:'面议';
	  
	  $r['price3']=$re1r['price3'];
	  
	  $res['data'][]=$r;
	 }
	 $res['pages']=is_numeric($pages)?$pages:ceil($total/$perpage);
	 if(empty(sizeof($r))) $res['pages']=0;
	 exit(json_encode($res));

exit();
?>