<?php


$new_message = array('type'=>'account');
$account=http_post_json(APIURL, json_encode($new_message));
$account = json_decode($account,true);
$smarty->assign('account', $account);
$smarty->display('sms/skins/account.html');
?>