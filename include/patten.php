<?php



if($discount>0 and $_REQUEST['price1_min']>0) $_REQUEST['price1_min']=$_REQUEST['price1_min']*(1-($discount/100));
if($discount>0 and $_REQUEST['price1_max']>0) $_REQUEST['price1_max']=$_REQUEST['price1_max']*(1-($discount/100));

$search_filter=array('city','province','company','price1_min','price1_max','supplysum','sr','ql','mulnum','supply','date','issale','batch','price2_min','price2_max','islease','keyword','unfor','nolike','free');


$onlymodset=array("isrecom","sr","ql","fengshui");


if($_REQUEST['modset'] and in_array($_REQUEST['modset'],$onlymodset)){
$addsql.=" and m.".$_REQUEST['modset']." > 0 ";
}
if(trim($_REQUEST['precode'])>0){
 $addsql.=" and m.precode like '".$_REQUEST['precode']."%' ";
}
if(trim($_REQUEST['repnum'])){
 $repnum=$_REQUEST['repnum'];
 if(is_numeric($repnum)){
   $repnum=substr(trim($_REQUEST['repnum']),-1);
   $addsql.=" and m.d9=$repnum and m.d10=$repnum and m.d11=$repnum";
  }
}

if(sizeof($_REQUEST['ids'])>0){
 $ids=implode(",",$_REQUEST['ids']);
}



if(is_numeric($_REQUEST['xf'])){
 $addsql.=" and m.xf=".$_REQUEST['xf'];
}


if(is_numeric($_REQUEST['contract'])){
 $addsql.=" and m.contract=".$_REQUEST['contract'];
}



if(is_numeric($_REQUEST['precode'])){

  $_REQUEST['d2'] = substr($_REQUEST['precode'],1,1);
  $_REQUEST['d3'] = substr($_REQUEST['precode'],2,1);
  $_REQUEST['precode']="";
// $addsql.=" and m.contract=".$_REQUEST['contract'];
}


if(trim($_REQUEST['fixnolike'])){

 $fixnolike=explode("|",$_REQUEST['fixnolike']);
 $fixnolike=array_filter($fixnolike,'HELPER::filtrfunction');
 foreach($fixnolike as $key=>$val){
   $addsql.=" and m.mobile not like '%".$val."%'";
 } 
}



if(trim($_REQUEST['morefilter'])){
 $morefilter=explode("|",$_REQUEST['morefilter']);
 $morefilter=array_filter($morefilter,'HELPER::filtrfunction');
 if (in_array("contract", $morefilter)) $addsql.=" and m.contract=1 ";
 if (in_array("free", $morefilter)){$addsql.=" m.price1=0 ";$free=1;}
 if (in_array("fengshui", $morefilter)) $addsql.=" and m.fengshui=1 ";
 if (in_array("isrecom", $morefilter)) $addsql.=" and m.isrecom=1 ";
}





if(trim($_REQUEST['pricebet'])){
 $pricebet=trim($_REQUEST['pricebet']);
 $pricebet=explode("-",$pricebet);
 $price1_min=trim($pricebet[0]);
 $price1_max=trim($pricebet[1]);
 if($price1_min>0)  $_REQUEST['price1_min']=$price1_min;
 if($price1_max>0)  $_REQUEST['price1_max']=$price1_max;
}








foreach ($search_filter as $key => $value){

if($value=='price1_min' and $_REQUEST['price1_min']>0){$addsql.=" and m.price1>=".$_REQUEST['price1_min'];continue;}
if($value=='price1_max' and $_REQUEST['price1_max']>0){$addsql.=" and m.price1<=".$_REQUEST['price1_max'];continue;}



if($value=='supply' and $_REQUEST['supply']){$addsql.=" and m.supply like '".$_REQUEST['supply']."%'";continue;}
if($value=='supplysum' and $_REQUEST['supplysum']){$addsql.=" and m.supply ='".$_REQUEST['supplysum']."'";continue;}


if($value=='city' and $_REQUEST['city']){
$onlycity=array("北京","上海","天津","重庆");
if(in_array($_REQUEST['city'],$onlycity)){
 $_REQUEST['province']=$_REQUEST['city'];
 $_REQUEST['city']='';
}else{
 $_REQUEST['province']='';
}




}

//规律开始

//规律结束

if($value=='date' and $_REQUEST['date']){
$date=$_REQUEST['date'];
$date=explode(" - ",$date);
$addsql.=" and m.addtime>=".strtotime($date[0])." and m.addtime<=".(strtotime($date[1])-1);continue;}
if($value=='issale' and is_numeric($_REQUEST['issale'])){$addsql.=" and m.".$value."='".$_REQUEST['issale']."'";continue;}
if($value=='isrecom' and is_numeric($_REQUEST['isrecom'])){$addsql.=" and m.".$value."='".$_REQUEST['isrecom']."'";continue;}
if($value=='price2_min' and $_REQUEST['price2_min']>0){$addsql.=" and m.price2>=".$_REQUEST['price2_min'];continue;}
if($value=='price2_max' and $_REQUEST['price2_max']>0){$addsql.=" and m.price2<=".$_REQUEST['price2_max'];continue;}
if($value=='islease' and is_numeric($_REQUEST['islease'])){$addsql.=" and m.".$value."='".$_REQUEST['islease']."'";continue;}
if($value=='unfor' and is_numeric($_REQUEST['unfor'])){$addsql.=" and m.mobile not like '%4%'";continue;}



if($value=='nolike' and $_REQUEST[$value]){
 $nolike=$_REQUEST[$value];
 $nolike= array_filter($nolike);
 foreach ($nolike as $key_unlike => $info_unlike) {
   if(is_numeric($key_unlike) and $key_unlike>=0){
     $addsql.=" and m.mobile not like '%".$key_unlike."%'";
   }elseif($key_unlike=='best'){
   //  $addsql.=" and m.mobile not like '%0%' and m.mobile not like '%2%' and m.mobile not like '%5%' and m.mobile not like '%6%' and m.mobile not like '%7%' and m.mobile not like '%8%'";
   }
 }
continue;
}


if($value=='keyword' and is_numeric(trim($_REQUEST[$value]))){
  $len=mb_strlen(trim($_REQUEST[$value]));
  
  
 if(is_numeric($_REQUEST['lastkey'])){

  //$addsql.=" and right(m.mobile,$len)='".$_REQUEST[$value]."'";
  
if($_REQUEST['lastkey']==1){
  $t=0;
  $_REQUEST['d1']=1;
  for($p=$len;$p>0;$p--){
   $va=12-$p;
   $_REQUEST['d'.$va]=substr($_REQUEST[$value],$t,1);
   $t++;   
  }
  $_REQUEST['keyword']='';
}
  
if($_REQUEST['lastkey']==2){ 
 $addsql.=" and m.mobile like '".$_REQUEST['keyword']."%'";
}
  
  
 }else{
 
//  $addsql.=" and MATCH(m.fullarea) AGAINST('".$_REQUEST[$value]."')"; 
  
  if($len==11){
    $addsql.=" and m.mobile = '".trim($_REQUEST[$value])."' ";
  }elseif($len>4){
    $addsql.=" and MATCH(`fullarea`) AGAINST('".trim($_REQUEST[$value])."')";
  }else{
    $addsql.=" and m.mobile like '%".$_REQUEST[$value]."%' ";
  }

  
  
 }
continue;
}


 if($_REQUEST[$value]){
  $addsql.=" and m.".$value."='".$_REQUEST[$value]."'";
 }


}



if($_REQUEST['nolike']['best']){
$addsql.=" and m.fengshui=1 ";
//$parttensql="t.fengshui=1";
}

if($_REQUEST['isrecom']){
$addsql.=" and m.isrecom=1 ";
//$parttensql="t.fengshui=1";
}





$mob=$_REQUEST['d2'].$_REQUEST['d3'].$_REQUEST['d4'].$_REQUEST['d5'].$_REQUEST['d6'].$_REQUEST['d7'].$_REQUEST['d8'].$_REQUEST['d9'].$_REQUEST['d10'].$_REQUEST['d11'];
if(is_numeric($mob)){

$addsql.=empty(is_numeric($_REQUEST['d2']))?"":" and d2=".$_REQUEST['d2'];
$addsql.=empty(is_numeric($_REQUEST['d3']))?"":" and d3=".$_REQUEST['d3'];
$addsql.=empty(is_numeric($_REQUEST['d4']))?"":" and d4=".$_REQUEST['d4'];
$addsql.=empty(is_numeric($_REQUEST['d5']))?"":" and d5=".$_REQUEST['d5'];
$addsql.=empty(is_numeric($_REQUEST['d6']))?"":" and d6=".$_REQUEST['d6'];
$addsql.=empty(is_numeric($_REQUEST['d7']))?"":" and d7=".$_REQUEST['d7'];
$addsql.=empty(is_numeric($_REQUEST['d8']))?"":" and d8=".$_REQUEST['d8'];
$addsql.=empty(is_numeric($_REQUEST['d9']))?"":" and d9=".$_REQUEST['d9'];
$addsql.=empty(is_numeric($_REQUEST['d10']))?"":" and d10=".$_REQUEST['d10'];
$addsql.=empty(is_numeric($_REQUEST['d11']))?"":" and d11=".$_REQUEST['d11'];


if(is_numeric($_REQUEST['d11'])) $for=$forceindex=" force index(d11) ";
if(is_numeric($_REQUEST['d10'])) $for=$forceindex=" force index(d10) ";
if(is_numeric($_REQUEST['d9'])) $for=$forceindex=" force index(d9) ";
if(is_numeric($_REQUEST['d8'])) $for=$forceindex=" force index(d8) ";
if(is_numeric($_REQUEST['d7'])) $for=$forceindex=" force index(d7) ";
if(is_numeric($_REQUEST['d6'])) $for=$forceindex=" force index(d6) ";
if(is_numeric($_REQUEST['d5'])) $for=$forceindex=" force index(d5) ";
if(is_numeric($_REQUEST['d4'])) $for=$forceindex=" force index(d4) ";
if(is_numeric($_REQUEST['d3'])) $for=$forceindex=" force index(d3) ";
if(is_numeric($_REQUEST['d2'])) $for=$forceindex=" force index(d2) ";

if(strlen($mob)==1 or $_REQUEST['company'] or $_REQUEST['province'] or $_REQUEST['city']) $forceindex='';

if(strlen($mob)>1 and ($_REQUEST['orderby'] or is_numeric($_REQUEST['price1_min']) or is_numeric($_REQUEST['price1_max']))) $forceindex=$for;

//$ignoreindex=" IGNORE index(price1) ";
}

//if(is_numeric($_REQUEST['orderby']) or is_numeric($_REQUEST['price1_min']) or is_numeric($_REQUEST['price1_max']) or is_numeric($free)){
// $addsql.=" and m.face=0 ";
//}



if($_REQUEST['partten']){
$addsql.=" and m.rule='".str_replace("plus","+",$_REQUEST['partten'])."'";
$forceindex=" FORCE INDEX (rule) ";
}


if($_REQUEST['sr']){
$forceindex=" FORCE INDEX (sr) ";
}
if($_REQUEST['ql']){
$forceindex=" FORCE INDEX (ql) ";
}





if($addsql){
 $addsql=ltrim(ltrim($addsql),'and');
 $addsql="where ".$addsql;
}

return $addsql;


?>