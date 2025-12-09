<?php
function export_csv($filename,$data)   
    {   
        header("Content-type:text/csv");   
        header("Content-Disposition:attachment;filename=".$filename);   
        header('Cache-Control:must-revalidate,post-check=0,pre-check=0');   
        header('Expires:0');   
        header('Pragma:public');   
        echo $data;   
}  

function showMsg($str,$url="",$jumptime=2,$action='link'){
global $smarty,$b_skins;
 $smarty->assign('message', $str);
 $smarty->assign('jumpurl', empty($url)?$_SERVER['HTTP_REFERER']:$url);
 $smarty->assign('action', empty($url)?$_SERVER['HTTP_REFERER']:$url);
 $smarty->assign('jumptime', $jumptime);
 if($action=='link') $smarty->display('skins/'.$b_skins.'/zt_messjump.html');
 if($action=='confirm') $smarty->display('skins/'.$b_skins.'/zt_confirm.html');
 exit();
}



function http_post_json($url, $jsonStr)
{
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_REFERER,top_domain($_SERVER['HTTP_HOST']));
	curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonStr);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_HTTPHEADER, array(
			'Content-Type: application/json; charset=utf-8',
			'Content-Length: ' . strlen($jsonStr)
		)
	);
	$actcode=$response = curl_exec($ch);
	$httpCode=curl_getinfo($ch, CURLINFO_HTTP_CODE);
	curl_close($ch);
	if($httpCode==200){}else{
		showMsg('远程服务器网络出错，错误码：'.$httpCode."<Br>请稍后重试！",'sms.php?');
	}
	$actcode=json_decode($actcode,true);
    if($actcode['ckact']=='account_error') showMsg('权限不足，原因：'.$actcode['ckact_error'],$url="sms.php?");
	return $response;
}




function chckAPI($json){
if($json['type']=='apierror') showMsg('网络出错了，错误信息：'.$json['error'],$url="sms.php?");
}







?>