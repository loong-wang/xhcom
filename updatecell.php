<?php
require_once('include/config.php');             // 调用配置文件
require_once('include/db_mysql.php');           // 调用数据库类
require_once('include/common.inc.php');         // 调用公共配置文

function resetcol($val){
 if($val=='移动') return 'yd';
 if($val=='联通') return 'lt';
 if($val=='电信') return 'dx';
 if($val=='虚商') return 'xs';
}


$dupsql="SELECT province as area, Count(id) as count FROM {$prefix}_mobiles where province!='' and province!='未知'  GROUP BY area";
$tal     = $db->getarray($db->query("select COUNT(area) as total from ($dupsql) as dup"));


$total   = $tal['total'];
        $re1s = $db->query("$dupsql");
		$i=0;
		while($re1r = $db->getarray($re1s)){
		 if($area){$msg.='<tr><td>'.$re1r['area'].'</td><td>'.$re1r['count'].'</td></tr>';}
           $res['data'][$i]['area']=$re1r['area'];
		   $res['data'][$i]['count']=$re1r['count'];
		   $res['data'][$i]['super']="";
		   
		   $susql="select city as area,count(id) as count from {$prefix}_mobiles where province='".$re1r['area']."' group by area";
		   $talsub     = $db->getarray($db->query("select COUNT(area) as total from ($susql) as sub"));
		   $re2s = $db->query("$susql");
		   $r=0;
		   while($re2r = $db->getarray($re2s)){
		    $res['data'][$i]['citys'][$r]['area']=$re2r['area'];
			$res['data'][$i]['citys'][$r]['count']=$re2r['count'];
			$res['data'][$i]['citys'][$r]['super']=$re1r['area'];
			
		     $comsql="select company as area, count(id) as count from {$prefix}_mobiles where city='".$re2r['area']."' and company!='' and company!='未知' group by area";
		     $talcom     = $db->getarray($db->query("select COUNT(area) as total from ($comsql) as com"));
		     $re3s = $db->query("$comsql");
			 $x=0;
			 while($re3r = $db->getarray($re3s)){
			  $res['data'][$i]['citys'][$r][resetcol($re3r['area'])]=$re3r['count'];
			  $x++;
			 }
			
			$r++;
		   }
		   
		   
		   $i++;
         }


mysql_query("TRUNCATE TABLE {$prefix}_area_count");
foreach($res['data'] as $key=>$val){
 mysql_query("insert into {$prefix}_area_count  SET area='".$val['area']."',count='".$val['count']."'");
 foreach($val['citys'] as $keyed=>$valed){
   mysql_query("insert into {$prefix}_area_count  SET area='".$valed['area']."',count='".$valed['count']."',super='".$val['area']."',yd='".$valed['yd']."',lt='".$valed['lt']."',dx='".$valed['dx']."',xs='".$valed['xs']."'");
 }
}

exit("Success");
?>