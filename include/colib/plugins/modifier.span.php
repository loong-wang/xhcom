<?php
/**
 * Smarty plugin
 * @package Smarty
 * @subpackage plugins
 */


/**
 * Smarty upper modifier plugin
 *
 * Type:     modifier<br>
 * Name:     upper<br>
 * Purpose:  convert string to uppercase
 * @link http://smarty.php.net/manual/en/language.modifier.upper.php
 *          upper (Smarty online manual)
 * @author   Monte Ohrt <monte at ohrt dot com>
 * @param string
 * @return string
 */
function smarty_modifier_span($string,$format)
{
$ofset=$format;
if(empty($format)) $format="span";
$len=mb_strlen($string,"utf-8");
if($len==11){
return "<".$format." class='".$ofset."01'>".substr($string,0,3)."</".$format.">"."<".$format." class='".$ofset."02'>".substr($string,3,4)."</".$format.">"."<".$format." class='".$ofset."03'>".substr($string,7,4)."</".$format.">";
}else{
return "<".$format." class='".$ofset."01'>".substr($string,0,ceil($len/2))."</".$format.">"."<".$format." class='".$ofset."02'>".substr($string,ceil($len/2),($len-ceil($len/2)))."</".$format.">";
}




}

?>
