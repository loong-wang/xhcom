<?php
function insert_get_extend($arr){
global $prefix,$db,$smarty,$disk,$skins,$app;
$did=$arr['did'];
$id=$arr['id'];$smarty->assign('id', $id);
$langs=$arr['langs'];$smarty->assign('langs', $langs);
$isadmin=$arr['isadmin'];
$ismenu=$arr['ismenu'];
$file=empty($arr['file'])?"product.html":$arr['file'];
$html=empty($arr['html'])?"common/option/default.html":$arr['html'];
$html=$disk."/".$html;

if($did>0){
$re1s = $db->query("select * from {$prefix}_extend_data where did=$did and langs='".$langs."' and exid=$id");
$re1r = $db->getarray($re1s);
$value=$re1r['value'];
$smarty->assign('option_vaule', $value);
}



$re1s = $db->query("select * from {$prefix}_extend where id=$id");
$re1r = $db->getarray($re1s);
$option=$re1r[$langs.'_option'];
$option=explode(',',$option);
$i=0;
while (list ($key, $val) = each ($option)){
$op[$i]['key']=$key;
$op[$i]['val']=$val;
$op[$i]['url']=$file."?exid=$id&language=$langs&keyword=".$val;
$i++;
}



$smarty->assign('option', $op);
$smarty->display($html);


//
//
//if($isadmin){
//if($did>0){
//$re1s = $db->query("select * from {$prefix}_extend_data where did=$did and langs='".$langs."' and exid=$id");
//$re1r = $db->getarray($re1s);
//$value=$re1r['value'];
//}
//$header='<select name="extend_'.$langs.'_'.$id.'"><option value="">Pleaes select</option>';
//while (list ($key, $val) = each ($option)){
//$header=$header.'<option value="'.$val.'"';
//if($value==$val) $header=$header.' selected="selected" ';
//$header=$header.'>'.$val.'</option>';
//}
//$footer="</select>";
//}else{
//if($ismenu){
////$header='<div class="rowA tMenuW">';
//while (list ($key, $val) = each ($option)){
//$header=$header.'<a href="product.html?exid='.$id.'&language='.$langs."&keyword=".rawurlencode($val).'">'.$val.'</a>';	
//}
////$footer="</div>";
//}else{
//$header='<table width="100%" border="0" cellspacing="0" cellpadding="0" style="margin-top:15px;">';
//while (list ($key, $val) = each ($option)){
//if($key%2==0) $header=$header.'<tr><td height="22"><a href="product.html?exid='.$id.'&language='.$langs."&keyword=".rawurlencode($val).'">'.$val.'</a></td>';
//if($key%2==1) $header=$header.'<td><a href="product.html?exid='.$id.'&language='.$langs."&keyword=".rawurlencode($val).'">'.$val.'</a></td></tr>';
//}
//$footer="</table>";
//}
//}
//$c=$header.$footer;
//return $c;
}
?>