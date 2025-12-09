<?php
/**
 * 后台配置程序
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-05-22
 */
//error_reporting(0);


//$new_message = array('type'=>'histroy','type'=>'histroy','type'=>'histroy');
//
//
//
//$listmoban=http_post_json(APIURL, json_encode($new_message));
//$listmoban = json_decode($listmoban,true);
//
//
//$maxsize=10;
//$smarty->assign('maxsize', $maxsize);
//$sizeof=sizeof($listmoban['data']);
//$smarty->assign('size', $sizeof);



switch($act) {
    case 'list':
      $perpage = empty($_GET['pe']) ? 20 : $_GET['pe'];
      $page    = empty($_GET['page']) ? 1 : $_GET['page'];
	  $typeof    = empty($_GET['typeof']) ? 0 : $_GET['typeof'];
      $pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage;
      $stime     = $_GET['stime'];
      $etime     = $_GET['etime'];
      $stime=empty($stime)?strtotime("-31 day"):strtotime($stime);
      $etime=empty($etime)?mktime(23,59,59,date("m",time()),date("d",time()),date("Y",time())):strtotime($etime." 23:59:59");
      $smarty->assign('stime', date("Y-m-d",$stime));
      $smarty->assign('etime', date("Y-m-d",$etime));
	  $smarty->assign('typeof', $typeof);
	  
$new_message = array('type'=>'histroy','stime'=>$stime,'etime'=>$etime,'pbegin'=>$pbegin,'perpage'=>$perpage,'typeof'=>$typeof);

$history_list=http_post_json(APIURL, json_encode($new_message));

$history_list = json_decode($history_list,true);
$smarty->assign('history', $history_list);
$smarty->assign('history_list', $history_list['data']);

if($_GET['ser'] and sizeof($history_list['data'])==0){
showMsg('暂时未收到运营商报告','sms.php?');
}


$total=$history_list['total'];
$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
$smarty->assign('page', $fpage->show(2)); // 输出分页
$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回
	break;
	
	case 'view':
	$id   = f_int($_GET['id']);
	$new_message = array('type'=>'histroy_view','id'=>$id);
	$histroy_view=http_post_json(APIURL, json_encode($new_message));
	$histroy_view = json_decode($histroy_view,true);
	$data=$histroy_view['data'];
	$smarty->assign('histroy_view',$data);
	
	
	
	$okmsg=0;
	$count=0;
	foreach ($data as $key => $value) {
     if($value['errmsg']=="DELIVRD") $okmsg++;
	 $count=$count+$value['fee'];
	}
	$smarty->assign('sizeof',sizeof($data));
    $smarty->assign('okmsg',$okmsg);
	$smarty->assign('count',$count);
	break;
}

$smarty->display('sms/skins/history.html');
?>