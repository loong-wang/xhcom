<?php
function isMobile() { 
  // 如果有HTTP_X_WAP_PROFILE则一定是移动设备
  if (isset($_SERVER['HTTP_X_WAP_PROFILE'])) {
    return true;
  } 
  // 如果via信息含有wap则一定是移动设备,部分服务商会屏蔽该信息
  if (isset($_SERVER['HTTP_VIA'])) { 
    // 找不到为flase,否则为true
    return stristr($_SERVER['HTTP_VIA'], "wap") ? true : false;
  } 
  // 脑残法，判断手机发送的客户端标志,兼容性有待提高。其中'MicroMessenger'是电脑微信
  if (isset($_SERVER['HTTP_USER_AGENT'])) {
    $clientkeywords = array('nokia','sony','ericsson','mot','samsung','htc','sgh','lg','sharp','sie-','philips','panasonic','alcatel','lenovo','iphone','ipod','blackberry','meizu','android','netfront','symbian','ucweb','windowsce','palm','operamini','operamobi','openwave','nexusone','cldc','midp','wap','mobile','MicroMessenger'); 
    // 从HTTP_USER_AGENT中查找手机浏览器的关键字
    if (preg_match("/(" . implode('|', $clientkeywords) . ")/i", strtolower($_SERVER['HTTP_USER_AGENT']))) {
      return true;
    } 
  } 
  // 协议法，因为有可能不准确，放到最后判断
  if (isset ($_SERVER['HTTP_ACCEPT'])) { 
    // 如果只支持wml并且不支持html那一定是移动设备
    // 如果支持wml和html但是wml在html之前则是移动设备
    if ((strpos($_SERVER['HTTP_ACCEPT'], 'vnd.wap.wml') !== false) && (strpos($_SERVER['HTTP_ACCEPT'], 'text/html') === false || (strpos($_SERVER['HTTP_ACCEPT'], 'vnd.wap.wml') < strpos($_SERVER['HTTP_ACCEPT'], 'text/html')))) {
      return true;
    } 
  } 
  return false;
}


function isWeixin() { 
  if (strpos($_SERVER['HTTP_USER_AGENT'], 'MicroMessenger') !== false) { 
    return true; 
  } else {
    return false; 
  }
}




function getAPIURL($fileurl){
$path_parts = pathinfo($fileurl);
return HELPER::is_https().$_SERVER['HTTP_HOST'].str_replace($_SERVER['DOCUMENT_ROOT'],"",$path_parts['dirname']);
}


define("KEYINNER","aidufio789708970#$**");
function encryptDecrypt($key, $string, $decrypt){
if($decrypt){
$decrypted = rtrim(mcrypt_decrypt(MCRYPT_RIJNDAEL_256, md5($key), base64_decode($string), MCRYPT_MODE_CBC, md5(md5($key))), "12");
return $decrypted;
}else{
$encrypted = base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, md5($key), $string, MCRYPT_MODE_CBC, md5(md5($key))));
return $encrypted;
}
} 

function getGet($eml){
$count = count($_GET);  
$i = 0;  
foreach ($_GET as $key => $value)
{
if($key==$eml) continue;
    if ($i == $count - 1)
    {  
        $str .= $key . "=" . $value;  
    }
    else
    {  
        $str .= $key . "=" . $value . "&";  
    }  
    $i ++;  
}  
return $str;
}



function order_num(){
//订购日期
$order_date = date('Y-m-d'); 
//订单号码主体（YYYYMMDDHHIISSNNNNNNNN）
$order_id_main = date('YmdHis') . rand(10000000,99999999); 
//订单号码主体长度
$order_id_len = strlen($order_id_main);
$order_id_sum = 0; 
for($i=0; $i<$order_id_len; $i++){    
    $order_id_sum += (int)(substr($order_id_main,$i,1));
}
//唯一订单号码（YYYYMMDDHHIISSNNNNNNNNCC）
$order_id = $order_id_main . str_pad((100 - $order_id_sum % 100) % 100,2,'0',STR_PAD_LEFT);
return $order_id;
}


function paystatus($tradeno,$tradenopay,$amount){
 global $db,$prefix;
 $db->query("UPDATE {$prefix}_prorder set paystatus=1,tradenopay='".$tradenopay."',total_amount='".$amount."' where tradeno='".$tradeno."' and paystatus=0");
}




?>