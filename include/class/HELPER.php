<?php
//中文
class HELPER{
 public static $qlrule = array("520"=>"我爱你", "530"=>"我想你","258"=>"爱我吧","885"=>"抱抱我","920"=>"就爱你", "335"=>"想想我","3399"=>"长长久久","9420"=>"就是爱你", "2013"=>"爱你一生","2014"=>"爱你一世","3344"=>"生生世世","5170"=>"我要娶你", "7731"=>"心心相印","3013"=>"想你一生","1314"=>"一生一世");
 public static $srrule = array("01"=>"一月", "02"=>"二月","03"=>"三月","04"=>"四月","05"=>"五月", "06"=>"六月","07"=>"七月","08"=>"八月", "09"=>"九月","10"=>"十月","11"=>"十一月","12"=>"十二月");
 public static $mulrule = array("n9"=>"9较多", "n8"=>"8较多","n7"=>"7较多","n6"=>"6较多","n5"=>"5较多", "n4"=>"4较多","n3"=>"3较多","n2"=>"2较多", "n1"=>"1较多", "n0"=>"0较多");
  
 public static function getRoute($route,$main,$secord,$after=".html"){
 if($route){
  $route=self::autoroute($route);
  return $route;
 }else{
   $main=self::isEnglish($main);
  $secord=self::isEnglish($secord);
  if($main && preg_match("/^[a-zA-Z0-9-_+\/]*$/",$main)){
   return $main.$after;
  }elseif($secord && preg_match("/^[a-zA-Z0-9-_+\/]*$/",$secord)){
   return $secord.$after;
  }else{
   return uniqid().$after;
  }
 }
  
 }


public static function payCalc($money,$percent,$maxpay) {
$paymoney=ceil($money*$percent/100);
 if($maxpay==0){
  return sprintf("%01.2f", $paymoney);
 }else{
  if($paymoney>$maxpay){
    return sprintf("%01.2f", $maxpay);
   }else{
    return sprintf("%01.2f", $paymoney);
   }
 }

}




public static function filtrfunction($arr){
        if($arr === '' || $arr === null){
            return false;
        }
        return true;
}


public static function getdomain($url) {
$host = strtolower ( $url );
if (strpos ( $host, '/' ) !== false) {
$parse = @parse_url ( $host );
$host = $parse ['host'];
}
$topleveldomaindb = array ('com', 'edu', 'gov', 'int', 'mil', 'net', 'org', 'biz', 'info', 'pro', 'name', 'museum', 'coop', 'aero', 'xxx', 'idv', 'mobi', 'cc', 'me' );
$str = '';
foreach ( $topleveldomaindb as $v ) {
$str .= ($str ? '|' : '') . $v;
}

$matchstr = "[^\.]+\.(?:(" . $str . ")|\w{2}|((" . $str . ")\.\w{2}))$";
if (preg_match ( "/" . $matchstr . "/ies", $host, $matchs )) {
$domain = $matchs ['0'];
} else {
$domain = $host;
}
return $domain;
}

 public static function mobDetail($mob){
  $mob=trim($mob);
  $dx="电信网络";$yd="移动网络";$lt="联通网络";
  $str170=array("1700"=>$dx,"1701"=>$dx,"1702"=>$dx,"1703"=>$yd,"1705"=>$yd,"1706"=>$yd,"1704"=>$lt,"1707"=>$lt,"1708"=>$lt,"1709"=>$lt);
  $str16X=array("165"=>$yd,"167"=>$lt,"162"=>$dx);
  $rt=$str170[substr($mob , 0 , 4)]?$str170[substr($mob , 0 , 4)]:$str16X[substr($mob , 0 , 3)];
  if($rt) return " (".$rt.")";
 }
 
 
 
 
 private static function isEnglish($str){
  $str=strtolower($str);
  $str=trim($str);
  $search = array(" ", "/","p-","\\",".","(",")",'*','$',',','/',"'",'"',"~","!","@","#","%","^","&","+","{","}","[","]",";");
  return str_replace($search,'_',$str);
 }
 
 private static function autoroute($str){
  $str=strtolower($str);
  $str=trim($str);
  $search = array(" ","-","\\","(",")",'*','$',',',"'",'"',"~","!","@","#","%","^","&","+","{","}","[","]",";");
  return str_replace($search,'_',$str);
 }
 



public static function is_https() {
    if ( !empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off') {
        return "https://";
    } elseif ( isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https' ) {
        return "https://";
    } elseif ( !empty($_SERVER['HTTP_FRONT_END_HTTPS']) && strtolower($_SERVER['HTTP_FRONT_END_HTTPS']) !== 'off') {
        return "https://";
    }
    return "http://";
}



public static function makedesc($body,$lengh){
	$description = stripslashes(msubstr(SpHtml2Text($body), 0, $lengh, 'utf-8', ''));
	$description = trim(preg_replace("/#p#|#e#/","",$description));
	return $description;
}

public static function remove_slashs( $var )
{
	if ( is_array( $var ) )
	{
		return array_map( "remove_slashs", $var );
	}
	return stripslashes( $var );
}

 
 
  public static function mak_array($re1r){
   global $language,$root,$keyword,$phoneflag,$setup;
$re1r = @array_map( "self::remove_slashs", $re1r );
if(strpos($re1r['route'], 'http://') === false){
}else{
$re1r['myurl']=$re1r['route'];
}

if(strpos($re1r['route'], 'https://') === false){
}else{
$re1r['myurl']=$re1r['route'];
}
		$re1r['myurl']=empty($re1r['myurl'])?$re1r['route']:$re1r['myurl'];
        if(!empty($re1r['url'])) $re1r['route']=$re1r['url'];
		$re1r['mydownurl']=$root."/getfile.php?id=".$re1r['id'];
		$re1r['orgtime']=$re1r['time'];
		$re1r['datetime']=date(">m/d",$re1r['time']);
		$re1r['time_y']=date("Y",$re1r['time']);
		$re1r['time_m']=date("m",$re1r['time']);
		$re1r['time_d']=date("d",$re1r['time']);
		$re1r['time']=date("Y-m-d",$re1r['time']);
		$re1r['truepic']=$re1r['pic'];
		$re1r['pic']=empty($re1r['pic'])?$root."/upload/system/default.png":$root."/upload/system/".$re1r['pic'];
		
		
		
		
		
		$bigpic=empty($re1r['bigpic'])?"":$_SERVER['DOCUMENT_ROOT']."/upload/system/".$re1r['bigpic'];
		if($bigpic && file_exists($bigpic)){
		$re1r['filesize']=filesize($bigpic);
		if($re1r['filesize']) $re1r['filesize']=sprintf("%.2f", $re1r['filesize']/1024/1024)."M";
		$info = pathinfo($bigpic);
		$re1r['filetype']=strtoupper($info['extension']);
		$a=filemtime($bigpic);
		$re1r['filetime']=date("Y-m-d",$a);
		}
		$re1r['bigpic']=empty($re1r['bigpic'])?$root."/upload/system/default.png":$root."/upload/system/".$re1r['bigpic'];

		$re1r['smpic']=empty($re1r['smpic'])?$root."/upload/system/default.png":$root."/upload/system/".$re1r['smpic'];
		$re1r['phonepic']=empty($re1r['phonepic'])?$root."/upload/system/default.png":$root."/upload/system/".$re1r['phonepic'];
		$re1r['title']=empty($re1r['title'])?$re1r[$language."_title"]:$re1r['title'];
		$re1r['content']=$re1r[$language."_content"];
		$re1r['bewrite']=$re1r[$language."_bewrite"];
		$re1r['author']=$re1r[$language."_author"];
		$re1r['serial']=$re1r[$language."_serial"];
		$re1r['descrition'] = self::makedesc($re1r[$language.'_content'],1000);
		$re1r['title']=str_replace($keyword,"<font color='red'>$keyword</font>",$re1r['title']);
		$re1r['bewrite']=str_replace($keyword,"<font color='red'>$keyword</font>",$re1r['bewrite']);
		$re1r['descrition']=str_replace($keyword,"<font color='red'>$keyword</font>",$re1r['descrition']);
		$re1r['d_title']=empty($re1r['d_title'])?$re1r[$language."_d_title"]:$re1r['d_title'];

		$re1r['seo_title']=$re1r[$language."_seo_title"];
		$re1r['seo_keyword']=$re1r[$language."_seo_keyword"];
		$re1r['seo_desc']=$re1r[$language."_seo_desc"];
		$re1r['city']=$re1r[$language."_city"];
		$re1r['title']=$re1r[$language."_title"];
		$re1r['content']=$re1r[$language."_content"];
		$re1r['mob_content']=$re1r[$language."_mob_content"];
		$re1r['bewrite']=$re1r[$language."_bewrite"];
		$re1r['author']=$re1r[$language."_author"];
if($phoneflag && $setup['phone'] && $re1r['mob_content']){
$mob_content=$re1r['mob_content'];
}else{
$mob_content=$re1r['content'];
}
//$mob_content=preg_replace("/style=.+?['|\"]/i","",$mob_content); 
$mob_content= preg_replace( '/(<img.*?)(style=.+?[\'|"])|((width)=[\'"]+[0-9]+[\'"]+)|((height)=[\'"]+[0-9]+[\'"]+)/i', '$1' ,$mob_content);
$re1r['mob_content']=$mob_content;


$tel_content=$re1r[$language."_mob_content"];
if($phoneflag && $setup['phone'] && $tel_content){
$tel_content=$tel_content;
}else{
$tel_content=$re1r['content'];
}
//$tel_content=preg_replace("/style=.+?['|\"]/i","",$tel_content); 
$tel_content= preg_replace( '/(<img.*?)(style=.+?[\'|"])|((width)=[\'"]+[0-9]+[\'"]+)|((height)=[\'"]+[0-9]+[\'"]+)/i', '$1' ,$tel_content);
$re1r['tel_content']=$tel_content;


        return $re1r;
 }
 
public static function not_mobile($val){
 if(preg_match("/^1[3456789]\d{9}$/", $val)){
  return true;
 }
}


 
public static function array_to_object($arr) {
	if (gettype($arr) != 'array') {
		return;
	}
	foreach ($arr as $k => $v) {
		if (gettype($v) == 'array' || gettype($v) == 'object') {
			$arr[$k] = (object)self::array_to_object($v);
		}
	}

	return (object)$arr;
}

public static function fix_mobile($arr) {
	return "<span class='bigmore'>".mb_substr($arr,0,3)."<span class='layui-text-red'>".mb_substr($arr,3,4)."</span><span class='layui-text-blue'>".mb_substr($arr,7,4)."</span></span>";
}

public static function partten($v) {
 foreach ($v as $key => $info){
  $res.= "($info)";
  if($info != end($v)) $res.=" or ";
 }
 return $res;
}



public static function csv_get_lines($csvfile, $lines, $offset = 0) {
    if(!$fp = fopen($csvfile, 'r')) {
     return false;
    }
    $i = $j = 0;
 while (false !== ($line = fgets($fp))) {
  if($i++ < $offset) {
   continue;
  }
  break;
 }
 $data = array();
 while(($j++ < $lines) && !feof($fp)) {
  $data[] = fgetcsv($fp);
 }
 fclose($fp);
    return $data;
}



public static function retcoding($str) {
 $encode = mb_detect_encoding($str, array("ASCII","UTF-8","GB2312","GBK","BIG5"));
 if ($encode == "UTF-8"){
  return iconv('gb2312','utf-8',$str); 
 }else{
  return mb_convert_encoding($str, "UTF-8", $encode);
 }
}

public static function getlast($hm){
 $hm=trim($hm);
 $center=substr($hm,1);
 $center=substr($center, 0, -1);
 
$rule["CAAA"] = "000|111|222|333|444|555|666|777|888|999";
$rule["LABC"]  = "012|123|234|345|456|567|678|789";
$rule["LAAA"] = "000|111|222|333|444|555|666|777|888|999";




$rule["CABCD"] = "0123|1234|2345|3456|4567|5678|6789";
$rule["CABAB"]="([0-9])((?!\\1).)\\1\\2";
$rule["CAABB"] = "([0-9])\\1((?!\\1).)\\2"; //
$rule["CAAAA"] = "0000|1111|2222|3333|4444|5555|6666|7777|8888|9999";

$rule["LABCD"] = "0123|1234|2345|3456|4567|5678|6789";
$rule["LABAB"]="([0-9])((?!\\1).)\\1\\2";
$rule["LAABB"] = "([0-9])\\1((?!\\1).)\\2"; //
$rule["LDCBA"]="9876|8765|7654|6543|5432|4321|3210";   //DCBA
$rule["LAAAB"]="([0-9])\\1{2}((?!\\1).)";   //AAAB



$rule["CABCDE"]  = "01234|12345|23456|34567|45678|56789";
$rule["CAABBB"] = "([0-9])\\1((?!\\1).)\\2{2}"; //
$rule["CAAABB"] = "([0-9])\\1{2}((?!\\1).)\\2";  //
$rule["CAAAAA"] = "00000|11111|22222|33333|44444|55555|66666|77777|88888|99999";
$rule["LABCDE"]  = "01234|12345|23456|34567|45678|56789";
$rule["LAABBB"] = "([0-9])\\1((?!\\1).)\\2{2}"; //
$rule["LAAAAB"]="([0-9])\\1{3}((?!\\1).)";   //AAAAB  



$rule["CABABAB"]="((?:0(?!0)|1(?!1)|2(?!2)|3(?!3)|4(?!4)|5(?!5)|6(?!6)|7(?!7)|8(?!8)|9(?!9)){1}\d)\\1{2}";
$rule["CAABBCC"] = "([0-9])\\1((?!\\1).)\\2((?!(\\1|\\2)).)\\3";  //
$rule["CAAABBB"]="([0-9])\\1{2}((?!\\1).)\\2\\2";   //AAABBB  020jt
$rule["CAAAAAA+"] = "([0-9])\\1{5}";
$rule["LAAAAAA+"] = "([0-9])\\1{5}";




$rule["LABCDEF"]  = "012345|123456|234567|345678|456789";
$rule["LABABAB"]="((?:0(?!0)|1(?!1)|2(?!2)|3(?!3)|4(?!4)|5(?!5)|6(?!6)|7(?!7)|8(?!8)|9(?!9)){1}\d)\\1{2}";
$rule["LABCABC"]="([0-9])((?!\\1).)((?!(\\1|\\2)).)(\\1)(\\2)(\\3)";
$rule["LAABBCC"] = "([0-9])\\1((?!\\1).)\\2((?!(\\1|\\2)).)\\3";  //

$rule["LABCDDD"]="(?:(0)(1)(2)((?!0|1|2).)(\\4)(\\4))|(?:(1)(2)(3)((?!1|2|3).)(\\10)(\\10))|(?:(2)(3)(4)((?!2|3|4).)(\\16)(\\16))|(?:(3)(4)(5)((?!3|4|5).)(\\22)(\\22))|(?:(4)(5)(6)((?!4|5|6).)(\\28)(\\28))|(?:(5)(6)(7)((?!5|6|7).)(\\34)(\\34))|(?:(6)(7)(8)((?!6|7|8).)(\\40)(\\40))|(?:(7)(8)(9)((?!7|8|9).)(\\46)(\\46))"; //ABCDDD


$rule["LAAABBB"]="([0-9])\\1{2}((?!\\1).)\\2\\2";   //AAABBB  
$rule["LAAAABB"]="([0-9])\\1{3}((?!\\1).)\\2";   //AAAABB
$rule["LAAAAAB"]="([0-9])\\1{4}((?!\\1).)";   //AAAAAB  



$rule["CABCDEF+"]  = "012345|123456|234567|345678|456789|0123456|1234567|2345678|3456789|01234567|12345678|23456789|012345678|123456789";
$rule["CAAABBBB"]="([0-9])\\1{2}((?!\\1).)\\2\\2\\2";   //AAABBBB  
$rule["LAAAAAAB"]="([0-9])\\1{5}((?!\\1).)";   //AAAAAAB 
$rule["LABABCCC"]="([0-9])((?!\\1).)(\\1)(\\2)((?!(\\1|\\2)).)(\\5)(\\5)";
$rule["LAAAA"] = "0000|1111|2222|3333|4444|5555|6666|7777|8888|9999";
$rule["LAAAAA"] = "00000|11111|22222|33333|44444|55555|66666|77777|88888|99999";



$rule["LABCDEFG+"] = "0123456|1234567|2345678|3456789|01234567|12345678|23456789|012345678|123456789";
$rule["LABBBCDDD"] = "([0-9])((?!\\1).)(\\2)(\\2)((?!(\\1|\\2)).)((?!(\\1|\\2|\\5)).)(\\7)(\\7)";
$rule["LAABBCCDD"]="([0-9])\\1((?!\\1).)\\2((?!(\\1|\\2)).)\\3((?!(\\1|\\2|\\3)).)\\5"; //
$rule["LABCDABCD"]="([0-9])((?!\\1).)((?!(\\1|\\2)).)((?!(\\1|\\2|\\3)).)(\\1)(\\2)(\\3)(\\5)";
$rule["LAAABCCCD"]="([0-9])\\1\\1((?!\\1).)((?!(\\1|\\2)).)\\3\\3((?!(\\1|\\2|\\3)).)";   //AAABCCCD  -020jt
$rule["LABABABAB"]="([0-9])((?!\\1).)\\1\\2\\1\\2\\1\\2";   //ABABABAB
$rule["LABABABBB"]="([0-9])((?!\\1).)\\1\\2\\1\\2\\2\\2";   //ABABABBB
$rule["LABACADAE"]="([0-9])((?!\\1).)\\1((?!(\\1|\\2)).)\\1((?!(\\1|\\2|\\3)).)\\1((?!(\\1|\\2|\\3|\\4)).)";   //ABACADAE
$rule["LABABCCCC"]="([0-9])((?!\\1).)(\\1)(\\2)((?!(\\1|\\2)).)(\\5)(\\5)(\\5)";
$rule["LAABBCCCC"]="([0-9])\\1((?!\\1).)\\2((?!(\\1|\\2)).)\\3\\3\\3";
$rule["LABCDAABB"]="([0-9])((?!\\1).)((?!(\\1|\\2)).)((?!(\\1|\\2|\\3)).)\\1\\1\\2\\2";   //ABCDAABB
$rule["LAABBABCD"]="([0-9])\\1((?!\\1).)\\2\\1\\2((?!(\\1|\\2)).)((?!(\\1|\\2|\\3)).)";   //AABBABCD   



$rule["LAAAAABBBB"] ="([0-9])\\1{4}((?!\\1).)\\2\\2\\2"; //AAAAABBBB  
$rule["LAAAABBBBB"] ="([0-9])\\1{3}((?!\\1).)\\2\\2\\2\\2"; //AAAABBBBB  

foreach( $rule as $key => $value){
 if(substr($key,0,1)=='C'){
  if( preg_match("/$value/i",$center) )  {$ruleed  = $key;}
 }else{
  if( preg_match("/$value/i",substr($hm, 1-strlen(str_replace("+","",$key))))){$ruleed  = $key;}
 }
 
  
}
return $ruleed;
}

public static function getmulnum($str) {
$str=trim($str);
$str=str_split($str);
$str=array_count_values($str);
if(max($str)>=5){
 return "n".array_search(max($str),$str);
}
}





public static function getru($hm,$last=0) {
$hm=trim($hm);

if(empty($last)){
$hm=substr($hm,1);
$hm=substr($hm, 0, -1);
}



$aa["AAA"] = "000|111|222|333|444|555|666|777|888|999";
$aa["AAAA"] = "0000|1111|2222|3333|4444|5555|6666|7777|8888|9999";
$aa["AAAAA"] = "00000|11111|22222|33333|44444|55555|66666|77777|88888|99999";
$aa["AAAAAA"] = "000000|111111|222222|333333|444444|555555|666666|777777|888888|999999";
$aa["AAAAAAA"] = "0000000|1111111|2222222|3333333|4444444|5555555|6666666|7777777|8888888|9999999";
$aa["AAAABBBB"] = "([0-9])\\1{3}([0-9])\\2{3}";
$aa["AAAAAAAA"] = "00000000|11111111|22222222|33333333|44444444|55555555|66666666|77777777|88888888|99999999";
$aa["AAAAAAAAA"] = "000000000|111111111|222222222|333333333|444444444|555555555|666666666|777777777|888888888|999999999";

foreach( $aa as $key => $value){
 if(empty($last)){
  if( preg_match("/$value/i",$hm)){$is_aa  = $key;}
 }else{
  if( preg_match("/$value/i",substr($hm, -strlen($key)))){$is_aa  = $key;}
 }
}

$abc["ABC"]  = "012|123|234|345|456|567|678|789|987|876|765|654|543|432|321|210";
$abc["ABCD"] = "0123|1234|2345|3456|4567|5678|6789|9876|8765|7654|6543|5432|4321|3210";
$abc["ABCDE"]  = "01234|12345|23456|34567|45678|56789|98765|87654|76543|65432|54321|43210";
$abc["ABCDDD"]="(012|123|234111|345|456|567|678|987|876|765|654|543|432|321|210)"; //
$abc["ABCDEF"]  = "012345|123456|234567|345678|456789|987654|876543|765432|654321|543210";
$abc["ABCDEFG"] = "0123456|1234567|2345678|3456789|9876543|8765432|7654321|6543210";
$abc["ABCDEFGH"] = "01234567|12345678|23456789|98765432|87654321|76543210";
$abc["ABCDEFGHI"] = "012345678|123456789|987654321|876543210";

foreach( $abc as $key => $value){
 if(empty($last)){
  if( preg_match("/$value/i",$hm) )  {$is_abc  = $key;}
 }else{
  if( preg_match("/$value/i",substr($hm, -strlen($key)))){$is_abc  = $key;}
 }

}

$ab["ABAB"]="((?:0(?!0)|1(?!1)|2(?!2)|3(?!3)|4(?!4)|5(?!5)|6(?!6)|7(?!7)|8(?!8)|9(?!9))\d)\\1{1}";
$ab["AABB"] = "([0-9])\\1((?!\\1).)\\2"; //
$ab["AABBB"] = "([0-9])\\1((?!\\1).)\\2{2}"; //
$ab["AAABB"] = "([0-9])\\1{2}((?!\\1).)\\2";  //
$ab["ABABAB"]="((?:0(?!0)|1(?!1)|2(?!2)|3(?!3)|4(?!4)|5(?!5)|6(?!6)|7(?!7)|8(?!8)|9(?!9)){1}\d)\\1{2}";
$ab["ABCABC"]="([0-9])((?!\\1).)((?!(\\1|\\2)).)(\\1)(\\2)(\\3)";
$ab["AABBCC"] = "([0-9])\\1((?!\\1).)\\2((?!(\\1|\\2)).)\\3";  //
$ab["AABBBB"] = "([0-9])\\1((?!\\1).)\\2\\2\\2"; //
$ab["ABBBCDDD"] = "([0-9])((?!\\1).)(\\2)(\\2)((?!(\\1|\\2)).)((?!(\\1|\\2|\\5)).)(\\7)(\\7)";  //
$ab["AABBCCDD"]="([0-9])\\1((?!\\1).)\\2((?!(\\1|\\2)).)\\3((?!(\\1|\\2|\\3)).)\\5"; //
$ab["ABCDABCD"]="([0-9])((?!\\1).)((?!(\\1|\\2)).)((?!(\\1|\\2|\\3)).)(\\1)(\\2)(\\3)(\\5)";
$ab["ABABCC"]="([0-9])((?!\\1).)(\\1)(\\2)((?!(\\1|\\2)).)(\\5)";
$ab["ABABCCC"]="([0-9])((?!\\1).)(\\1)(\\2)((?!(\\1|\\2)).)(\\5)(\\5)";
$ab["ABABCCCC"]="([0-9])((?!\\1).)(\\1)(\\2)((?!(\\1|\\2)).)(\\5)(\\5)(\\5)";
$ab["AABBCCCC"]="([0-9])\\1((?!\\1).)\\2((?!(\\1|\\2)).)\\3\\3\\3";

foreach( $ab as $key => $value){
 if(empty($last)){
  if( preg_match("/$value/i",$hm) )  {$is_ab  = $key;}
 }else{
  if( preg_match("/$value/i",substr($hm, -strlen($key))))  {$is_ab  = $key;}
 }
}



$ret=array(
 'preg_1' => $is_aa,
 'preg_2' => $is_abc,
 'preg_3' => $is_ab
);
return $ret;
}



function getnumbs($hm){
$value=trim($hm);
$tiny['d1']=substr($value, 0,1);
$tiny['d2']=substr($value, 1,1);
$tiny['d3']=substr($value, 2,1);
$tiny['d4']=substr($value, 3,1);
$tiny['d5']=substr($value, 4,1);
$tiny['d6']=substr($value, 5,1);
$tiny['d7']=substr($value, 6,1);
$tiny['d8']=substr($value, 7,1);
$tiny['d9']=substr($value, 8,1);
$tiny['d10']=substr($value, 9,1);
$tiny['d11']=substr($value, 10,1);
return $tiny;
} 
 
 
 
public static function redisscan($str,$n=0,$id){
global $n,$redis;
 $len=strlen($str);
 for($i=1;$i<=$len-$n;$i++){
  if(strlen(substr($str,$n,$i))>=5 and strlen(substr($str,$n,$i))<11){
  
  
   $strings=substr($str,$n,$i);
   $stred=preg_split('//',$strings);
   $stred=array_filter($stred);
   if(sizeof($stred)){
    $iurl=implode("/",$stred);
    $path=$_SERVER["DOCUMENT_ROOT"]."/datacache/".$iurl;
    if(!is_dir($path)) $flag = mkdir($path,0777,true);
    file_put_contents($path."/q.php",$id.PHP_EOL,FILE_APPEND);
   }



  }
 }
$n++;
if($n<$len){
 self::redisscan($str,$n,$id);
}else{
 $n=0;
}
}

public static function fixdata($fixstr,$type) {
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


public static function checkDateTime($data){
  $data=substr(trim($data),-8);
  if(date('Ymd',strtotime($data))==$data and date('Y',strtotime($data))>=date('Y',time())-80 and date('Y',strtotime($data))<=date('Y',time())){
   return substr($data,4,2);
  }else{
   return 0;
  }
}
 
 
 
function checkQL($data){
  $data=trim($data);
foreach( self::$qlrule as $key => $value){
 if( preg_match("/$key/i",substr($data, -strlen($key)))){ return $key;}
}
}


 
 
public static function fengshui($hm) {
$hm=trim($hm);
$pattern_url = "/^((?!0|2|5|6|7|8).)*$/is";
if (preg_match($pattern_url, $hm)){
 return 1;
}else{
 return 0;
}
}

 
}
?>