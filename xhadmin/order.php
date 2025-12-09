<?php
/**
 * 后台友情链接程序
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-04-20
 */
require_once('purview.php'); // 后台安全权限文件
require_once('../include/function.php'); // 调用函数库
require_once('page.system.php'); // 调用分页类
require_once('../include/uploadfile.class.php'); // 调用上传类
/**
 +-------------------------------------------------------------------
 * 主体处理程序 $act
 +-------------------------------------------------------------------
 * list  数据列表
 * view  详细资料
 * create  创建友情链接
 * createsave  创建友情链接提交
 * edit  编辑列表
 * editsave  编辑友情链接提交
 * groupconfirm 批量处理确认
 * group 批量处理
 * delconfirm 确认删除
 * del 正式删除
 +-------------------------------------------------------------------
 */
$act = empty($_GET['act']) ? 'list' : $_GET['act'];
			$stime   = (date("Y")-10)."-".date("m-d"); // 开始时间
			$etime   = date("Y-m-d"); // 结束时间
			$smarty->assign('stime', $stime);
			$smarty->assign('etime', $etime);
switch($act) {

	case 'list':

		$re1s = $db->query("select uid,username from {$prefix}_members where uid in(SELECT uid FROM {$prefix}_order GROUP BY uid)");
		while($re1r = $db->getarray($re1s)) {
			$adminlist[] = smarrayall($re1r);
		}
		$smarty->assign('adminlist', $adminlist);
	
$where="where 1=1";
$stime=$_GET['stime'];
$etime=$_GET['etime'];
$keyword=$_GET['keyword'];
$order_status=$_GET['order_status'];
$speuid=$_GET['speuid'];
$payway=$_GET['payway'];
$ordertype=$_GET['ordertype'];
$uid=$_GET['uid'];
$speuid=$_GET['speuid'];
$verify=$_GET['verify'];

if($stime){$where.=" and o.addtime>=".strtotime($stime);$smarty->assign('stime', $_GET['stime']);}
if($etime){$where.=" and o.addtime<".(strtotime($etime) + 24*3600);$smarty->assign('etime', $_GET['etime']);}
if($keyword){ $where.=" and (o.shopname like '%$keyword%' or o.taobao_order like '%$keyword%' or o.deal_price=$keyword or o.agent_money=$keyword)";$smarty->assign('keyword', $keyword);}
if($order_status){$where.=" and o.order_status=$order_status";$smarty->assign('order_status', $order_status);}



if($payway){$where.=" and o.payway=$payway";$smarty->assign('payway', $payway);}
if($ordertype){$where.=" and o.ordertype=$ordertype";$smarty->assign('ordertype', $ordertype);}

if($speuid){
$uid="";
$where.=" and o.uid=(select uid from {$prefix}_members where username like '%$speuid%')";$smarty->assign('speuid', $speuid);
}

if($uid){$where.=" and o.uid=$uid";$smarty->assign('uid', $uid);}
if(is_numeric($verify)){$where.=" and o.verify=$verify-1";$smarty->assign('verify', $verify);}


if($_SESSION['groupid']==1){
 $where.="";
}else{
 $where.=" and uid=".$_SESSION['userid'];
}




		// - 参数设置
		$perpage = empty($_GET['pe']) ? 20 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据
		$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_order o $where")); // 总记录条数
		$total   = $tal['total'];

		// - 输出列表
$ordertype=array("1"=>"追踪中","2"=>"收定金","3"=>"收全款","4"=>"代收货款");

   


$payway=array("1"=>"淘宝店","2"=>"支付宝","3"=>"工作微信","4"=>"银行卡","5"=>"企业收款码");
$order_status=array("1"=>"追踪中","2"=>"办理中","3"=>"交易成功","4"=>"交易失败");



$is_agent_money=array("0"=>"否","1"=>"是");


		$re1s = $db->query("select 
		v.id as vid,
		v.shopname as vshopname,
		v.taobao_order as vtaobao_order,
		v.payway as vpayway,
		v.deal_price as vdeal_price,
		v.agent_money as vagent_money,
		v.bewrite as vbewrite,
		v.ordertype as vordertype,
		v.addtime as vaddtime,
		o.*,(select username from {$prefix}_members m where o.uid=m.uid) as adminname,IF(o.order_status=100,'-',IF((o.payway=1 or o.payway=6),o.deal_price*0.97-o.agent_money,o.deal_price-o.agent_money)) as liyun,
		  IF(o.order_status=100,'-',IF((v.payway=1 or v.payway=6),v.deal_price*0.97-v.agent_money,v.deal_price-v.agent_money)) as vliyun
		 from {$prefix}_order o
		left join {$prefix}_order_verify v on o.id=v.id 
		left join {$prefix}_mobiles e on e.mobile=o.shopname 
		 $where order by o.verify desc, o.editime desc,id desc limit $pbegin,$perpage");
		
		
		
		
		while($re1r = $db->getarray($re1s)) {
		    $re1r['order_status']=$order_status[$re1r['order_status']];
		    $re1r['is_agent_money']=$is_agent_money[$re1r['is_agent_money']];
		  //  $re1r['ordertype']=$ordertype[$re1r['ordertype']];
			$re1r['vordertype']=$ordertype[$re1r['vordertype']];
		   // $re1r['payway']=$payway[$re1r['payway']];
			// $re1r['vpayway']=$payway[$re1r['vpayway']];
			$order_list_array[] = smarrayall($re1r);
		}
		$smarty->assign('order_list', $order_list_array);

		// - 分页

		$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
		$smarty->assign('page', $fpage->show(2)); // 输出分页
		$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回

		break;
	case 'toverify':
	$mod=$_REQUEST['mod'];
	if($_SESSION['groupid']==1){
	  $id   = f_int($_GET['id']);

if($mod=='success'){
 mysql_query("update {$prefix}_order o left join {$prefix}_order_verify v on o.id=v.id set o.shopname=v.shopname,o.taobao_order=v.taobao_order,o.payway=v.payway,o.deal_price=v.deal_price,o.agent_money=v.agent_money,o.bewrite=v.bewrite,o.ordertype=v.ordertype,o.addtime=v.addtime where o.id=v.id");
}
      $db->del("delete from {$prefix}_order_verify where id='$id'");
	  $db->update("update {$prefix}_order set verify=0 where id='$id'");
	  
	  $message="操作成功，正在返回...";
	  $jumpurl = base64_decode($_GET['url']); // 成功后跳转回
	  $smarty->assign('message', $message); // 跳转消息
	  $smarty->assign('jumpurl', $jumpurl); // 跳转url
	  $smarty->assign('jumptime', 2); // 跳转时间
	  $smarty->display('skins/'.$b_skins.'/zt_messjump.html');
	  exit();
	}
	 
	break;
	case 'person':
$smarty->assign('thism', date("m",time()));



if($_SESSION['groupid']==1){
 $where.="";
}else{
 $where.=" and uid=".$_SESSION['userid'];
}



$condi=array(
 "lastmonth"=>"addtime>=".strtotime(date('Y-m-01 00:00:00',strtotime('-1 month')))." and addtime<=".strtotime(date("Y-m-d 23:59:59", strtotime(-date('d').'day'))),
 "thismonth"=>"addtime>=".strtotime(date('Y-m-01 00:00:00',time()))." and addtime<=".strtotime(date("Y-m-d 23:59:59", time())),
 "lastday"=>"addtime>=".(mktime(0,0,0,date('m'),date('d')-1,date('Y')))." and addtime<=".(mktime(0,0,0,date('m'),date('d'),date('Y'))-1),
 "thisday"=>"addtime>=".(mktime(0,0,0,date('m'),date('d'),date('Y')))." and addtime<=".(mktime(0,0,0,date('m'),date('d')+1,date('Y'))-1),
);
foreach($condi as $key=>$val){
 		$tal     = $db->getarray($db->query("select SUM(IF(order_status=100,0,IF((payway=1 or payway=6),deal_price*0.97-agent_money,deal_price-agent_money))) as total from {$prefix}_order where order_status!=4 $where and $val")); // 总记录条数
		
		$total   = $tal['total'];
		$smarty->assign($key, $total); // 用来控制可视化编辑器
}


$condi=array(
 "thismonth_taoao"=>"payway=1 and addtime>=".strtotime(date('Y-m-01 00:00:00',time()))." and addtime<=".strtotime(date("Y-m-d 23:59:59", time())),
 "thismonth_wechat"=>"payway=3 and addtime>=".strtotime(date('Y-m-01 00:00:00',time()))." and addtime<=".strtotime(date("Y-m-d 23:59:59", time())),
 "thismonth_alipay"=>"payway=2 and addtime>=".strtotime(date('Y-m-01 00:00:00',time()))." and addtime<=".strtotime(date("Y-m-d 23:59:59", time())),
 "thismonth_bank"=>"payway=4 and addtime>=".strtotime(date('Y-m-01 00:00:00',time()))." and addtime<=".strtotime(date("Y-m-d 23:59:59", time())),
 "thismonth_qiyeback"=>"payway=5 and addtime>=".strtotime(date('Y-m-01 00:00:00',time()))." and addtime<=".strtotime(date("Y-m-d 23:59:59", time())),
 "thismonth_tmall"=>"payway=6 and addtime>=".strtotime(date('Y-m-01 00:00:00',time()))." and addtime<=".strtotime(date("Y-m-d 23:59:59", time())),
);

foreach($condi as $key=>$val){
 		$tal     = $db->getarray($db->query("select SUM(deal_price) as total from {$prefix}_order where order_status!=4 $where and $val")); // 总记录条数
		$total   = $tal['total'];
		$smarty->assign($key, $total); // 用来控制可视化编辑器
}

	

$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_order where  order_status!=4 $where")); // 总记录条数
$total   = $tal['total'];
$smarty->assign('allcount', $total);


$newcondi=array(
 "lastmonthcount"=>"addtime>=".strtotime(date('Y-m-01 00:00:00',strtotime('-1 month')))." and addtime<=".strtotime(date("Y-m-d 23:59:59", strtotime(-date('d').'day'))),
 "thismonthcount"=>"addtime>=".strtotime(date('Y-m-01 00:00:00',time()))." and addtime<=".strtotime(date("Y-m-d 23:59:59", time())),
);
foreach($newcondi as $key=>$val){
 		$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_order where  order_status!=4 $where and $val")); // 总记录条数
		$total   = $tal['total'];
		$$key=$total;
		$smarty->assign($key, $total); // 用来控制可视化编辑器
}


foreach($newcondi as $key=>$val){
  		$tal     = $db->getarray($db->query("select sum(IF(a.order_status=100,0,IF((a.payway=1 or a.payway=6),a.deal_price*0.97-a.agent_money,a.deal_price-a.agent_money))) as total from {$prefix}_order a where  order_status!=4 $where and $val")); // 总记录条数

		$total   = ceil($tal['total']/$$key);
		$smarty->assign($key."arg", $total); // 用来控制可视化编辑器
}


$sql="SELECT a.uid,sum(IF(a.order_status=100,0,IF((a.payway=1 or a.payway=6),a.deal_price*0.97-a.agent_money,a.deal_price-a.agent_money))) as allmoney,m.username,m.truename FROM {$prefix}_order a inner join {$prefix}_members m on a.uid=m.uid where a.order_status!=4 "."and a.addtime>=".strtotime(date('Y-m-01 00:00:00',time()))." and a.addtime<=".strtotime(date("Y-m-d 23:59:59", time()))." group by a.uid order by allmoney desc limit 1";

$tal     = $db->getarray($db->query($sql)); // 总记录条数
$total   = $tal['username'];
$smarty->assign('topcount', $total);







		break;
		
case 'history':	

$stime   = date("Y")."-".date("m")."-01";
$etime   = date("Y-m-d"); // 结束时间

$stime=$_GET['stime']?$_GET['stime']:$stime;
$etime=$_GET['etime']?$_GET['etime']:$etime;
if($stime){$where.=" and addtime>=".strtotime($stime);}
if($etime){$where.=" and addtime<".(strtotime($etime) + 24*3600);}




			$smarty->assign('stime', $stime);
			$smarty->assign('etime', $etime);
			
			

$condi=array(
 "alldate"=>"1=1 and addtime>=".strtotime($stime)." and addtime<=".strtotime($etime." 23:59:59"),
 "thisday"=>"addtime>=".(mktime(0,0,0,date('m'),date('d'),date('Y')))." and addtime<=".(mktime(0,0,0,date('m'),date('d')+1,date('Y'))-1),
 "lastday"=>"addtime>=".(mktime(0,0,0,date('m'),date('d')-1,date('Y')))." and addtime<=".(mktime(0,0,0,date('m'),date('d'),date('Y'))-1)
);

foreach($condi as $key=>$val){
 		$tal     = $db->getarray($db->query("select SUM(IF((payway=1 or payway=6),deal_price*0.97-agent_money,deal_price-agent_money)) as total from {$prefix}_order where order_status!=4 and $val")); // 总记录条数
		$total   = sprintf("%.2f",empty($tal['total'])?0:$tal['total']);
		$smarty->assign($key, $total); // 用来控制可视化编辑器
}

$condi=array(
 "alldate_count"=>"1=1 and addtime>=".strtotime($stime)." and addtime<=".strtotime($etime." 23:59:59"),
 "thisday_count"=>"addtime>=".(mktime(0,0,0,date('m'),date('d'),date('Y')))." and addtime<=".(mktime(0,0,0,date('m'),date('d')+1,date('Y'))-1),
 "lastday_count"=>"addtime>=".(mktime(0,0,0,date('m'),date('d')-1,date('Y')))." and addtime<=".(mktime(0,0,0,date('m'),date('d'),date('Y'))-1)
);

foreach($condi as $key=>$val){
 		$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_order where order_status!=4 and $val")); // 总记录条数
		
		$total   = $tal['total'];
		$smarty->assign($key, $total); // 用来控制可视化编辑器
}





$sql="SELECT a.uid,sum(IF((a.payway=1 or a.payway=6),a.deal_price*0.97-a.agent_money,a.deal_price-a.agent_money)) as allmoney,m.username,m.truename FROM {$prefix}_order a inner join {$prefix}_members m on a.uid=m.uid where a.order_status!=4 $where and a.addtime<=".strtotime(date("Y-m-d 23:59:59", time()))." group by a.uid order by allmoney desc";

$re1s = $db->query($sql);
while($re1r = $db->getarray($re1s)) {
 $re1r['allmoney']=sprintf("%.2f",$re1r['allmoney']);
 $historylist[] = smarrayall($re1r);
}

$smarty->assign('historylist', $historylist);


break;
case 'savenotice':
            $condition    = 'id=1'; // 条件
			$db->update_list("{$prefix}_setup", $_POST, $condition, '|allnotice');
			$message = $cn_title.'已经编辑成功,正在返回!';
			$jumpurl = $_SERVER['HTTP_REFERER']; // 成功后跳转回
		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
		
break;
	case 'create':

		$cn   = $_POST['tj']==1 ? $_POST['cn'] : $_SESSION['cn'];
		$tk   = $_POST['tj']==1 ? $_POST['tk'] : $_SESSION['tk'];
		$en   = $_POST['tj']==1 ? $_POST['en'] : $_SESSION['en'];
		$html = $_POST['tj']==1 ? $_POST['html'] : $_SESSION['html'];

		$smarty->assign('cn', $cn); // 简
		$smarty->assign('tk', $tk); // 繁
		$smarty->assign('en', $en); // 英
		$smarty->assign('html', $html); // 用来控制可视化编辑器

		break;


	case 'createsave':

		$shopname = $_POST['shopname']; // 简体标题
		$jumpurl = 'order.php?act=create'; // 跳转链接，默认返回
		if (empty($shopname)) {
			$message = '商品名称不能为空';
		} else {


// - 设定参数
			$upload = new UploadFile();
			$up = 1; // 上传状态 1 成功 0 失败
			$upload->maxSize  = -1 ; // 设置上传文件大小
			$upload->allowExts  = array('gif', 'jpg', 'png', 'jpeg'); // 设置上传文件类型
			$upload->savePath =  '../upload/system/'; // 设置附件上传目录
			$upload->saveRule =  'create_guid'; // 上传文件命名规则

			// - 执行上传操作
			if (!$upload->upload()) { // 捕获上传异常
				if ($upload->nerror!=4) { // 上传文件如果不为空
					$up = 0; // 上传状态 1 成功 0 失败
				}
			} else {
				$uploadList = $upload->getUploadFileInfo();	// 取得成功上传的文件信息
			}

			if($up == 1) { // 如果上传成功
$_POST['uid']=$_SESSION['userid'];
$_POST['addtime']=$_POST['editime']=time();
$_POST['taobao_order']=date("ymd").rand(100000,999999);

			// - 插入数据表
			$db->insert_list("{$prefix}_order", $_POST, '|shopname|taobao_order|payway|deal_price|agent_money|bewrite|order_status|uid|addtime|ordertype|supply|editime');
			
            mysql_query("update {$prefix}_mobiles set issale=1 where mobile='".$shopname."'");
 
 
			$message = $cn_title.'已经添加成功,正在返回订单列表!';
			$jumpurl = 'order.php?act=list'; // 成功后跳转回
} else {
				$message = $upload->getErrorMsg();
			}

		}
		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;

	case 'edit':

		// - 安全检查、变量设置

		$id   = f_int($_GET['id']);
		$url = $_GET['url'];
		$smarty->assign('id', $id); // 定义显示url
		$smarty->assign('url', $url); // 定义显示url

		$cn   = $_POST['tj']==1 ? $_POST['cn'] : $_SESSION['cn'];
		$tk   = $_POST['tj']==1 ? $_POST['tk'] : $_SESSION['tk'];
		$en   = $_POST['tj']==1 ? $_POST['en'] : $_SESSION['en'];
		$html = $_POST['tj']==1 ? $_POST['html'] : $_SESSION['html'];

		$smarty->assign('cn', $cn); // 简
		$smarty->assign('tk', $tk); // 繁
		$smarty->assign('en', $en); // 英
		$smarty->assign('html', $html); // 用来控制可视化编辑器

		// - 输出编辑列表
		$re1s = $db->query("select * from {$prefix}_order where id = '$id'");
		$re1r = $db->getarray($re1s);
		$re1r['timed'] = date("Y-m-d",$re1r[time]);
		$re1r['timet'] = date("H:i:s",$re1r[time]);
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组

		break;

	case 'editsave':

		// - 安全检查、变量设置
		$id       = f_int($_POST['id']);
		$shopname = $_POST['shopname']; // 简体标题
		$jumpurl = 'order.php?act=create'; // 跳转链接，默认返回
		if (empty($shopname)) {
			$message = '商品名称';
		} else {

			// - 设定参数
			$_POST['time'] = time();
			

if($_SESSION['groupid']==1){
 $condition = 'id='.$id; // 条件
}else{
 $condition = 'uid='.$_SESSION['userid'].' and id='.$id; // 条件
 


}


	// - 设定参数
			$upload = new UploadFile();
			$up = 1; // 上传状态 1 成功 0 失败
			$upload->maxSize  = -1 ; // 设置上传文件大小
			$upload->allowExts  = array('gif', 'jpg', 'png', 'jpeg'); // 设置上传文件类型
			$upload->savePath =  '../upload/system/'; // 设置附件上传目录
			$upload->saveRule =  'create_guid'; // 上传文件命名规则

			// - 执行上传操作
			if (!$upload->upload()) { // 捕获上传异常
				if ($upload->nerror!=4) { // 上传文件如果不为空
					$up = 0; // 上传状态 1 成功 0 失败
				}
			} else {
				$uploadList = $upload->getUploadFileInfo();	// 取得成功上传的文件信息
			}
			if($up == 1) { // 如果上传成功

				// - 设定参数
				$condition    = 'id='.$id; // 条件
$_POST['editime']=time();

if($_POST['order_status']==5) {
 mysql_query("update {$prefix}_mobiles set issale=0 where mobile='".$_POST['shopname']."'");
}else{
 mysql_query("update {$prefix}_mobiles set issale=1 where mobile='".$_POST['shopname']."'");
}


if($_SESSION['groupid']==1){	
			// - 编辑数据
 $db->update_list("{$prefix}_order", $_POST, $condition, '|shopname|payway|deal_price|agent_money|bewrite|order_status|uid|editime|ordertype|verify|supply');
 $message = $cn_title.'已经编辑成功,正在返回!';
}else{
 

$message = $cn_title.'已经编辑成功，请耐心等待!';
$re1s = $db->query("select * from {$prefix}_order where id='".$id."' and uid='".$_SESSION['userid']."'");
$re1r = $db->getarray($re1s);
if($re1r['shopname']!=$_POST['shopname'] or $re1r['taobao_order']!=$_POST['taobao_order'] or $re1r['deal_price']!=$_POST['deal_price'] or $re1r['agent_money']!=$_POST['agent_money'] or $re1r['payway']!=$_POST['payway'] or $re1r['ordertype']!=$_POST['ordertype'] or $re1r['bewrite']!=$_POST['bewrite']){

 $_POST['verify']=1;
 mysql_query("insert into {$prefix}_order_verify(id,shopname,taobao_order,payway,deal_price,agent_money,bewrite,ordertype,editime) values($id,'".$_POST['shopname']."','".$_POST['taobao_order']."','".$_POST['payway']."','".$_POST['deal_price']."','".$_POST['agent_money']."','".$_POST['bewrite']."','".$_POST['ordertype']."','".$_POST['addtime']."') on duplicate key update id ='".$id."', shopname ='".$_POST['shopname']."', taobao_order ='".$_POST['taobao_order']."', payway ='".$_POST['payway']."', deal_price ='".$_POST['deal_price']."', agent_money ='".$_POST['agent_money']."', bewrite ='".$_POST['bewrite']."', ordertype ='".$_POST['ordertype']."', editime ='".$_POST['editime']."'");
 
 
$message = $cn_title.'已经提交审核，请耐心等待!';
}



 $db->update_list("{$prefix}_order", $_POST, $condition, '|verify|order_status');
 
 
 
 

 
}
			$jumpurl = base64_decode($_GET['url']); // 成功后跳转回
			} else {
				$message = $upload->getErrorMsg();
			}

		}
		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;

	case 'view':

		// - 安全检查
		$id = f_int($_GET['id']);

		// - 输出列表
		$re1s = $db->query("select * from {$prefix}_order where id = '$id'");
		$re1r = $db->getarray($re1s);
		$re1r['time'] = date("Y-m-d H:s" ,$re1r['time']);
		$viewlist = smarrayall($re1r);
		$smarty->assign('view', $viewlist); // 定义显示数组

		break;

	case 'groupconfirm':

		// - 设定参数
		$url       = $_GET['url'];
		$operation = $_POST['operation'];
		$moderate  = $_POST['moderate'];
		if ($operation == 'available') {
			$operationtxt = '<font color=#0066ff>显示</font>';
		} elseif ($operation == 'del') {
			$operationtxt = '<font color=#FF5B5B>删除</font>';
		}
		if (empty($moderate)) {
			$smarty->assign('message', '您没有选择任选项,请返回重新选择!'); // 跳转消息
			$smarty->assign('jumpurl', base64_decode($_GET['url'])); // 跳转url
			$smarty->assign('jumptime', 2); // 跳转时间
			$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
			exit();
		}
		foreach ($moderate as $val) {
			$moderatelist = $moderatelist.$val.',';
			$re1s         = $db->query("select * from {$prefix}_order where id = '$val'");
			$re1r         = $db->getarray($re1s);
			$message     .= '确认要'.$operationtxt.$re1r['cn_title'].'吗..<br>';
		}
		$moderatelist = substr($moderatelist, 0, -1);

		$action  = 'order.php?act=group&operation='.$operation.'&moderatelist='.$moderatelist.'&url='.$url;

		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();

		break;

	case 'group':

		// - 设定参数
		$operation    = $_GET['operation'];
		$moderatelist = $_GET[moderatelist];
		$moderate     = explode(",",$moderatelist);

		// - 操作
		if ($operation == 'available') { // 选择可用操作
			$operationtxt = '<font color=#0066ff>显示</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select * from {$prefix}_order where id = '$val'");
				$re1r = $db->getarray($re1s);
				if ($re1r['available'] == 0) {
					$db->update("update {$prefix}_order set available=1 where id='$val'");
				} else {
					$db->update("update {$prefix}_order set available=0 where id='$val'");
				}
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
		} elseif ($operation == 'del') { // 选择删除操作
			$operationtxt = '<font color=#FF5B5B>删除</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select * from {$prefix}_order where id = '$val'");
				$re1r = $db->getarray($re1s);
				$db->del("delete from {$prefix}_order where id='$val'");
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
		}

		// 跳转
		$jumpurl = base64_decode($_GET['url']); // 跳转回路径
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;

	case 'delconfirm':

		$id      = f_int($_GET['id']);
		$url     = $_GET['url'];
		$re1s    = $db->query("select * from {$prefix}_order where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$action  = 'order.php?act=del&id='.$id.'&page='.$page.'&url='.$url;
		$message = '确认要删除'.$re1r['cn_title'].'吗';

		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();

		break;

	case 'del':


if($_SESSION['groupid']==1){
 $where.="";
}else{
 $where.=" and uid=".$_SESSION['userid'];
}


		// 提交示例order.php?act=del&id=5
		$id      = f_int($_GET['id']);
		// 删除操作
		
		$re1s = $db->query("select * from {$prefix}_order where id = '$id'");
		$re1r = $db->getarray($re1s);
        mysql_query("update {$prefix}_mobiles set issale=0 where mobile='".$re1r['shopname']."'");
		
		
		
		$db->del("delete from {$prefix}_order where id='$id' $where");
		
		

         
$jumpurl = base64_decode($_GET['url']); // 跳转回路径
header('Location:'.$jumpurl);
		break;
}

/**
 +-------------------------------------------------------------------
 * 调用友情链接文件
 +-------------------------------------------------------------------
 */
// 程序结束时间
$smarty->assign('ptime', ptime($time_start));
$smarty->assign('act', $act);
$smarty->display('skins/'.$b_skins.'/zt_order.html');
?>