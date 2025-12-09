<?php


function insert_getlist($arr){
global $db,$smarty,$prefix,$language,$root,$disk,$rturl;
$type=$arr['type'];
$pid=$arr['pid'];
$num=empty($arr['num'])?1000:$arr['num'];
$title_num=empty($arr['title_num'])?1000:$arr['title_num'];
$text_num=empty($arr['text_num'])?1000:$arr['text_num'];
$addon=$arr['addon'];


$showhid=empty($arr['showhid'])?0:$arr['showhid'];


//调用文章内容start
if($type=="article"){
if(!$showhid) $ctrl=" and passed=1 and available=1 ";
if(empty($addon)){
}else{
$p=" and $addon=1 ";
}
$n=toid($pid);
$re1s = $db->query("select *,CONCAT('".$rturl."',prefix,'p-',route) as myurl from {$prefix}_product where ".SELECTOR."!='' $ctrl $p and did in($n) order by ontop desc,compositor asc,time desc limit 0,$num");
while($re1r = $db->getarray($re1s)) {

$d=$re1r['did'];
if($d){
$re2s = $db->query("SELECT *,CONCAT('".$rturl."',prefix,route) as d_route FROM {$prefix}_product_dir where id=$d");
$re2r = $db->getarray($re2s);
$re1r['bid']=$re2r['did'];
$re2r['title']=$re2r[$language."_title"];
$re1r['d_title']=$re2r['title'];
$re1r['d_route']=$re2r['d_route'];
}
$re1r[$language.'_title']=makedesction($re1r[$language.'_title'],$title_num);
$re1r[$language.'_content'] = makedesction($re1r[$language.'_content'],$text_num);
$getname[]=HELPER::mak_array($re1r);
}
return $getname;
}
//调用文章内容end






//调用栏目内容start
if($type=="list"){
if(!$showhid) $ctrl=" and available=1 ";
$re1s = $db->query("select *,CONCAT('".$rturl."',prefix,route) as route from {$prefix}_product_dir where ".SELECTOR."!='' $ctrl and did=$pid order by compositor asc,id limit 0,$num");
while($re1r = $db->getarray($re1s)) {
$re1r[$language.'_title']=makedesction($re1r[$language.'_title'],$title_num);
$re1r[$language.'_content'] = makedesction($re1r[$language.'_content'],$text_num);
$getname[]=HELPER::mak_array($re1r);
}
return $getname;



}
//调用栏目内容end



}


//http://pcsearch.test.com/pcmobile.php?company=&precode=131&partten=&repnum=&sr=&ql=&fixnolike=&pricebet=&ordery=2/



function insert_mobRes($arrparm){
 global $prefix,$db,$discount,$smarty,$root;
 $showpage=$arrparm['showpage'];
 $perpage = empty($arrparm['num'])?60:$arrparm['num'];
 foreach($arrparm as $key => $val){
  $_REQUEST[$key]=$val;
 }
 
 
 require(__DIR__.'/patten.php');
 $pages =$_GET['pages'];
 $page =empty($_GET['page'])?1:$_GET['page'];
 	 if ($_REQUEST['price1_min']>0 or $_REQUEST['price1_max']>0){
	  $orderby=" order by m.price1 desc";
	 }
     $orderbyqu=empty($_REQUEST['orderby'])?0:$_REQUEST['orderby'];
	 
	 
	// if($orderbyqu==0)  $orderby=" order by m.isrecom desc,m.id desc";
	 if($orderbyqu==0)  $orderby=" ";
     if($orderbyqu==1)  $orderby=" order by m.price1 desc";
	 if($orderbyqu==2)  $orderby=" order by m.price1 asc";
	 if($orderbyqu==3)  $orderby=" order by m.mobile asc";
	 if($orderbyqu==4)  $orderby=" order by m.mobile desc";
	 if($orderbyqu==5)  $orderby=" order by id desc";
 $pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据

if($ids){
 $idsql=$ids;
}else{
 $mysql="select m.id from {$prefix}_mobiles m $forceindex $ignoreindex $addsql $orderby limit $pbegin, $perpage";
 if($showpage){
  $tal     = $db->getarray($db->query("explain select m.id from {$prefix}_mobiles m $forceindex $ignoreindex $addsql"));
  $page = new PAGE_LINK();$page->init($tal['rows'], $perpage);
  $mober['btpage']=$page->show();
 }
 $re1s = $db->query($mysql);
while($re1r = $db->getarray($re1s)) {
 $arr[]=$re1r['id'];
}
if(sizeof($arr)){
$idsql=implode(",",$arr);
}

}



$mysql="select m.id,m.mobile,m.addtime,m.city,m.province,m.company,m.price1,m.price3,m.face,m.issale from {$prefix}_mobiles m where id in (".$idsql.") order by find_in_set(id,'".$idsql."')";
$re1s = $db->query($mysql);
$i=0;
while($re1r = $db->getarray($re1s)) {
  $price1=ceil((100+$discount)/100*$re1r['price1']);
  $re1r['mkprice1']="¥ ".($price1>=10000 ? $price1/10000 .'万' : $price1);
  $re1r['price1']="¥ ".$price1;
  $re1r['price1']=empty($re1r['face'])?$re1r['price1']:'面议';
  $re1r['area']=$re1r['province'].$re1r['city'];
  $re1r['myurl']=$root."/viewmobile/".$re1r['id'].".html";
  $re1r['truemobile']=$re1r['mobile'];
  $re1r['mobile']=HELPER::fix_mobile($re1r['mobile']);
  $mober['data'][$i] = smarrayall($re1r);
  $i++;
}


//if($i<$perpage){
// $mober['hidnext']=true;
//}


return $mober;



}


function insert_getID($arr){
global $language,$root,$disk,$rturl,$db,$prefix;
$prodir=$arr['prodir'];
$pid=$arr['pid'];
$re1s = $db->query("select *,CONCAT('".$rturl."',prefix,route) as route from {$prefix}_product_dir where ".SELECTOR."!=''  and id=$pid");;
$re1r = $db->getarray($re1s);
return HELPER::mak_array($re1r);
}




function insert_gettags($arr){
global $db,$smarty,$prefix,$language,$root,$disk,$rturl;
$prodir=$arr['prodir'];
$pid=$arr['pid'];
$id=$arr['id'];
$num=empty($arr['num'])?120:$arr['num'];
$title_num=empty($arr['title_num'])?1000:$arr['title_num'];
$text_num=empty($arr['text_num'])?1000:$arr['text_num'];
$tags=$arr['tags'];
if(empty($tags)) return;

$ids='';
if(!empty($pid)){
  $pid=explode(",",$pid);
  foreach ($pid as $key => $value){
  if($value){
   $ids.=TREE::getMenuTree($prodir, $value);
  }
 }
 if($ids){
 $ids=explode(",",$ids);
 $ids=array_unique($ids);
 $ids=implode(",",$ids);
 $ids=" and did in($ids)";
 }
 TREE::delAge();
}



$sql=array();
if($tags) $tags=explode(",",$tags);
if(is_array($tags) && sizeof($tags)>0){
 foreach ($tags as $key => $value){
  if($value) $sql[]=" ".$language."_tag LIKE '%".$value."%'";
 }
 if(is_array($sql) && sizeof($sql)>0){
 
  $sql=implode(" or ",$sql);
  $re1s = $db->query("select *,CONCAT('".$rturl."',prefix,'p-',route) as route from {$prefix}_product  where ".SELECTOR."!='' and id!=$id $ids and passed=1 and ($sql) order by ontop desc,compositor asc,time desc limit 0,".$num);
  while($re1r = $db->getarray($re1s)) {
$tags_data[]=HELPER::mak_array($re1r);
  }
  return $tags_data;
 }
}






}



?>