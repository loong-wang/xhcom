<?php

function UnicodeEncode($str){
$r='';
$str=str_split($str);
foreach($str as $key => $val){
 $r.="&#".base_convert(bin2hex(iconv('UTF-8',"UCS-4",$val)),16,10).";";
}
return $r;
}
//char chr  


function inject_check($string) {
//$pattaern = "/((chr(\s*+)(?:\())|(char(\s*+)(?:\())|select |insert |and |or |update |delete |\/\*|\*|\.\.\/|\.\/|union |into |load_file |outfile |declare |truncate |(?:<)(\s*+)(?:\/*+)(\s*+)script|javascript|vbscript|expression|applet|meta|xml|blink|link|style|embed|object|frame|layer|title|bgsound|base|onload|onunload|onchange|onsubmit|onreset|onselect|onblur|onfocus|onabort|onkeydown|onkeypress|onkeyup|onclick|ondblclick|onmousedown|onmousemove|onmouseout|onmouseover|onmouseup|onunload)+/i";


$pattaern = "/((chr(\s*+)(?:\())|(char(\s*+)(?:\())|select |insert |and |or |update |delete |\/\*|\*|\.\.\/|\.\/|union |into |load_file |outfile |declare |truncate )+/i";

$pattaern_html = "/((?:<)(\s*+)(?:\/*+)(\s*+)html|(?:<)(\s*+)(?:\/*+)(\s*+)head|(?:<)(\s*+)(?:\/*+)(\s*+)meta|(?:<)(\s*+)(?:\/*+)(\s*+)title|(?:<)(\s*+)(?:\/*+)(\s*+)link|(?:<)(\s*+)(?:\/*+)(\s*+)script|(?:<)(\s*+)(?:\/*+)(\s*+)body|(?:<)(\s*+)(?:\/*+)(\s*+)style|(?:<)(\s*+)(?:\/*+)(\s*+)xml|(?:<)(\s*+)(?:\/*+)(\s*+)frame|(?:<)(\s*+)(?:\/*+)(\s*+)layer|(?:<)(\s*+)(?:\/*+)(\s*+)bgsound|(?:<)(\s*+)(?:\/*+)(\s*+)base)+/i";


preg_match_all($pattaern,$string,$matches);
if($matches[0]){
 foreach($matches[0] as $key => $val){
  $string = str_ireplace($val,UnicodeEncode($val),$string);
 }
}

preg_match_all($pattaern_html,$string,$matches);
if($matches[0]){
 foreach($matches[0] as $key => $val){
  $string = str_ireplace($val,UnicodeEncode($val),$string);
 }
}


return $string;
}




if (!defined("IGONESQL")){
$_POST   = array_map('daddslashes_front', $_POST);
$_GET    = array_map('daddslashes_front', $_GET);
$_COOKIE = array_map('daddslashes_front', $_COOKIE);
$_REQUEST = array_map('daddslashes_front', $_REQUEST);
}


function daddslashes_front($string, $force = 0) {
if(!$GLOBALS['magic_quotes_gpc'] || $force) {
if(is_array($string)) {
foreach($string as $key => $val) {
$string[$key] = daddslashes_front($val, $force);
}
} else {
$string = inject_check(mysql_real_escape_string($string));
//$string = inject_check(htmlspecialchars($string,ENT_QUOTES));
}
}

return $string;
} 




?>
