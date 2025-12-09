<?php

$client = new GuzzleHttp\Client(['headers' => ['Authorization' => 'APPCODE e67283f3ac8b436aafb37173eb28b1e6']]);
//$re1s = $db->query("select * from {$prefix}_mobiles where company='' or province='' order by id desc limit 0,$perpage");
$re1s = $db->query("select * from {$prefix}_mobiles where company='' limit 0,$perpage");


while($re1r = $db->getarray($re1s)) {
$mobile[$re1r['id']]=$client->getAsync('http://aiphone.market.alicloudapi.com/ai_mobile_number_belong_to_china/v1?MOBILE_NUMBER='.trim($re1r['mobile']));
//$mobile[$re1r['id']]=$client->getAsync('https://tel.market.alicloudapi.com/getPhone?phoneNO='.trim($re1r['mobile']));
$m[$re1r['id']]=trim($re1r['mobile']);
}



// 等待所有请求完成
$promises=$mobile;
//$results = GuzzleHttp\Promise\unwrap($promises);
$results = GuzzleHttp\Promise\settle($promises)->wait();

// 查看请求结果
$i=0;
$company=$province='未知';
foreach($mobile as $key=>$value)
{

 $i++;
 $res=$results[$key];


 if($res['state']=='fulfilled'){
  
  $r=$res['value']->getBody();


  $r=json_decode($r,true);
 
 



$r['company']=$r['ENTITY']['ISP'];
$r['address']=array($r['ENTITY']['PROVINCE'],$r['ENTITY']['CITY']);



if(strpos($r['type'],"移动")) $r['company']='移动';
if(strpos($r['type'],"联通")) $r['company']='联通';
if(strpos($r['type'],"电信")) $r['company']='电信';
$address=$r['address'];
if($address){
 $address=explode(" ",$address);
 $r['province']=$address[0];
 $city=$address[1];
  if($city){
    $city=explode("/",$city);
	$r['city']=empty($city[1])?$city[0]:$city[1];
  }
}
$r['province']=str_replace("省","",$r['province']);
$r['city']=str_replace("市","",$r['city']);


  $r['company']=empty($r['company'])?$company:$r['company'];
  $r['province']=empty($r['province'])?$province:$r['province'];

  if($r['company']!='移动' and $r['company']!='联通' and $r['company']!='电信' and $r['company']!='未知') $r['company']='虚商';

  
 }else{
  $r['company']=$company;
  $r['province']=$province;
 }
 if(preg_match("/^(170|171|162|145|146|172|165|167)/i",$m[$key])) $r['company']='虚商';
 $db->update("update {$prefix}_mobiles set company='".$r['company']."',province='".$r['province']."',city='".$r['city']."' where id=".$key);
 echo "update {$prefix}_mobiles set company='".$r['company']."',province='".$r['province']."',city='".$r['city']."' where id=".$key."<br>";
 
}
?>