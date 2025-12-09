<?php
$client = new GuzzleHttp\Client(['headers' => ['Authorization' => 'APPCODE 8383a4a4d0a94a6d977122e8abe48ca0']]);
//$re1s = $db->query("select * from {$prefix}_mobiles where company='' or province='' order by id desc limit 0,$perpage");
$re1s = $db->query("select * from {$prefix}_mobiles where company='' limit 0,$perpage");
while($re1r = $db->getarray($re1s)) {
$mobile[$re1r['id']]=$client->getAsync('http://apis.juhe.cn/mobile/get?'.rand(10000, 99999).'&phone='.trim($re1r['mobile']).'&key=64ed7a1c13116be1ea29241908adfcfb');
$m[$re1r['id']]=trim($re1r['mobile']);
}


// 等待所有请求完成
$promises=$mobile;
//$results = GuzzleHttp\Promise\unwrap($promises);
$results = GuzzleHttp\Promise\settle($promises)->wait();

$setname=array(1=>"移动",2=>"电信",3=>"联通");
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

  $r=$r['result'];
  
  $r['company']=empty($r['company'])?$company:$r['company'];
  $r['province']=empty($r['province'])?$province:$r['province'];
  
  if($r['company']!='移动' and $r['company']!='联通' and $r['company']!='电信' and $r['company']!='未知') $r['company']='虚商';

  
 }else{
  $r['company']=$company;
  $r['province']=$province;
 }
 if(preg_match("/^(170|171|162|145|146|172|165|167)/i",$m[$key])) $r['company']='虚商';
 $db->update("update {$prefix}_mobiles set company='".$r['company']."',province='".$r['province']."',city='".$r['city']."' where id=".$key);
}
?>