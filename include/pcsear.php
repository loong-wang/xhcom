<?php

$parttentype=$_GET['parttentype'];
$parttentype=empty($parttentype)?"L":$parttentype;
$_GET['parttentype']=$parttentype;

foreach($partten_db as $key => $value){
if(substr($key, 0, 1 )=="L") $newL[$key]=array($value);
if(substr($key, 0, 1 )=="C") $newC[$key]=array($value);
}

if($parttentype=="L") $newpar=$newL;
if($parttentype=="C") $newpar=$newC;


foreach($newpar as $key =>$val){

 $newparfix[str_replace("+","plus",$key)]=$val;
}
$newpar=$newparfix;

//print_r($newL);

foreach( HELPER::$srrule as $key => $value){
 $newsratt[$key]=array($value);
}
foreach( HELPER::$qlrule as $key => $value){
 $newqlatt[$key]=array($value);
}
foreach( HELPER::$mulrule as $key => $value){
 $newmulatt[$key]=array($value);
}


$company=$_REQUEST['company'];

$comcode=array(
 "移动"=>array("134"=>array("134"),"135"=>array("135"),"136"=>array("136"),"137"=>array("137"),"138"=>array("138"),"139"=>array("139"),"147"=>array("147"),"150"=>array("150"),"151"=>array("151"),"152"=>array("152"),"157"=>array("157"),"158"=>array("158"),"159"=>array("159"),"165"=>array("165"),"178"=>array("178"),"182"=>array("182"),"183"=>array("183"),"184"=>array("184"),"187"=>array("187"),"188"=>array("188"),"198"=>array("198")),
 "联通"=>array("130"=>array("130"),"131"=>array("131"),"132"=>array("132"),"145"=>array("145"),"155"=>array("155"),"156"=>array("156"),"166"=>array("166"),"175"=>array("175"),"176"=>array("176"),"185"=>array("185"),"186"=>array("186")),
 "电信"=>array("133"=>array("133"),"153"=>array("153"),"173"=>array("173"),"177"=>array("177"),"180"=>array("180"),"181"=>array("181"),"189"=>array("189"),"191"=>array("191"),"199"=>array("199")),
 "虚商"=>array("162"=>array("162"),"167"=>array("167"),"1700"=>array("1700"),"1701"=>array("1701"),"1702"=>array("1702"),"1703"=>array("1703"),"1704"=>array("1704"),"1705"=>array("1705"),"1706"=>array("1706"),"1707"=>array("1707"),"1708"=>array("1708"),"1709"=>array("1709"),"171"=>array("171"))
);

$comsql=array();
if($company){
 $comsql=$comcode[$company];
}else{
 foreach($comcode as $key => $val){
  $comsql = array_merge($comsql,$val);
 }
sort($comsql);
}
 foreach($comsql as $key => $val){
  $comsqlfix[$val[0]]=array($val[0]);
 }
//"precode"=>array("name"=>"号段","keyvalue"=>array("130"=>array("130"),"131"=>array("131"),"132"=>array("132"),"133"=>array("133"),"134"=>array("134"),"135"=>array("135"),
//"153"=>array("153"),"155"=>array("155"),"156"=>array("156"),"157"=>array("157"),"158"=>array("158"),"159"=>array("159"),"162"=>array("162"),"165"=>array("165"),"166"=>array("166"),"167"=>array("167"),"1700"=>array("1700"),"1701"=>array("1701"),"1702"=>array("1702"),"1703"=>array("1703"),"1704"=>array("1704"),"1705"=>array("1705"),"1706"=>array("1706"),"1707"=>array("1707"),"1708"=>array("1708"),"1709"=>array("1709"),"171"=>array("171"),"173"=>array("173"),"175"=>array("175"),"176"=>array("176"),"177"=>array("177"),"178"=>array("178"),"180"=>array("180"),"181"=>array("181"),"182"=>array("182"),"183"=>array("183"),"184"=>array("184"),"185"=>array("185"),"186"=>array("186"),"187"=>array("187"),"188"=>array("188"),"189"=>array("189"),"191"=>array("191"),"198"=>array("198"),"199"=>array("199"))),
$comsqlfix=array("name"=>"号段","keyvalue"=>$comsqlfix);

$pricebet=$_GET['pricebet'];
if($pricebet){
 $pricebet=explode("-",$pricebet);
 $price1min=$pricebet[0];
 $price1max=$pricebet[1];
}

$webpc=array(
"company"=>array("name"=>"运营商","exclue"=>array('precode'),"keyvalue"=>array("移动"=>array("中国移动"),"联通"=>array("中国联通"),"电信"=>array("中国电信"),"虚商"=>array("虚拟运营商"))),
"precode"=>$comsqlfix,
"parttentype"=>array("name"=>"规律","hideall"=>1,"keyvalue"=>array("L"=>array("尾数规律"),"C"=>array("中间规律"))),

"partten"=>array("name"=>"","keyvalue"=>$newpar),
"repnum"=>array("name"=>"尾数","keyvalue"=>array("999"=>array("999"),"888"=>array("888"),"777"=>array("777"),"666"=>array("666"),"555"=>array("555"),"444"=>array("444"),"333"=>array("333"),"222"=>array("222"),"111"=>array("111"),"000"=>array("000"))),
"mulnum"=>array("name"=>"数字","keyvalue"=>$newmulatt),
"sr"=>array("name"=>"生日","keyvalue"=>$newsratt),
"ql"=>array("name"=>"情侣","keyvalue"=>$newqlatt),
"fixnolike"=>array("name"=>"排除","typei"=>"multi","keyvalue"=>array("0|"=>array("不带0"),"2|"=>array("不带2"),"3|"=>array("不带3"),"4|"=>array("不带4"),"5|"=>array("不带5"),"6|"=>array("不带6"),"7|"=>array("不带7"),"8|"=>array("不带8"),"9|"=>array("不带9"))),
"pricebet"=>array("name"=>"价格","addhtml"=>'<form class="pricesub" method="post" action=""><input class="betprice" placeholder="最低价" name="price1_min" value="'.$price1min.'"> 至 <input class="betprice"  placeholder="最高价" name="price1_max" value="'.$price1max.'"> <input type="submit" value="确定" /></form>',"keyvalue"=>array("0-100"=>array("0-100"),"101-300"=>array("101-300"),"301-600"=>array("301-600"),"601-1000"=>array("601-1000"),"1001-3000"=>array("1001-3000"),"3001-6000"=>array("3001-6000"),"6001-10000"=>array("6001-10000"),"10001-30000"=>array("1万至3万"),"30001-0"=>array("3万以上"))),
"morefilter"=>array("name"=>"更多","keyvalue"=>array("isrecom|"=>array("特价号"),"fengshui|"=>array("风水号"),"free|"=>array("免费号"),"contract|"=>array("有合约(卡费便宜)"))),
);

$appendsql="";
for($x=1;$x<=11;$x++){
 if($_REQUEST['d'.$x]>0) $appendsql.="d".$x."=".$_REQUEST['d'.$x]."&";
}
if(is_numeric(trim($_REQUEST['keyword']))){
 $appendsql.="keyword=".$_REQUEST['keyword']."&";
}
if(is_numeric(trim($_REQUEST['lastkey']))){
 $appendsql.="lastkey=".$_REQUEST['lastkey']."&";
}



$searurl="";
foreach($webpc as $key => $value){
   $searurl=$searurl.$key."=&";
   if(isset($_GET[$key])) $searurl=str_replace($key."=",$key."=".$_GET[$key],$searurl);
}



$searurl=$root."/pcmobile.php?".$searurl;
foreach($webpc as $key => $value){
 $name=$value['name'];
 $typei=($value['typei']=='multi')?"multi":"";
  if($typei=='multi'){
     $webpc[$key]['allurl']=preg_replace("/$key=[-a-zA-Z0-9\x{4e00}-\x{9fa5}0-9|0-9]*&/u",$key."=&",$searurl).$appendsql;
     $webpc[$key]['url']=preg_replace("/$key=[-a-zA-Z0-9\x{4e00}-\x{9fa5}]*&/u",$key."=&",$searurl).$appendsql;
  }else{
     $webpc[$key]['url']=preg_replace("/$key=[-a-zA-Z0-9\x{4e00}-\x{9fa5}0-9|0-9]*&/u",$key."=&",$searurl).$appendsql;
  }

 foreach($value['keyvalue'] as $key1 => $value1){
  if($typei=='multi'){
   $spkey=str_replace($key1,"",$_GET[$key]).$key1;
  }else{
   $spkey=$key1;
  }
  
     $webpc[$key]['keyvalue'][$key1]['url']=preg_replace("/$key=[-a-zA-Z0-9\x{4e00}-\x{9fa5}0-9|0-9]*&/u",$key."=".$spkey."&",$searurl).$appendsql;
	 $webpc[$key]['keyvalue'][$key1]['topurl']=preg_replace("/isrecom=[-a-zA-Z0-9\x{4e00}-\x{9fa5}0-9|0-9]*&/u","",$webpc[$key]['keyvalue'][$key1]['url']);
	 
	 if($value['exclue']){
	  $exclue=$value['exclue'];
	   foreach($exclue as $ekey =>$evalue ){
		 $webpc[$key]['keyvalue'][$key1]['url']=preg_replace("/$evalue=[-a-zA-Z0-9\x{4e00}-\x{9fa5}0-9|0-9]*&/u","",$webpc[$key]['keyvalue'][$key1]['url']);
	   }
	 }
	 
 }
}





$smarty->assign('webpc', $webpc);


//PC搜索
$topsearch=array(array("1390老号","precode=1390"),array("豹子号","partten=LAAA"),array("AABB","partten=LAABB"),array("888发财大号","repnum=888"),array("顺子号","partten=LABCD"));
$smarty->assign('topsearch', $topsearch);

?>