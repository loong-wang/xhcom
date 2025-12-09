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


$smarty->assign('order_st', $order_st);
$smarty->assign('feedback_st', $feedback_st);

$act = empty($_GET['act']) ? 'list' : $_GET['act'];
			$stime   = (date("Y")-10)."-".date("m-d"); // 开始时间
			$etime   = date("Y-m-d"); // 结束时间
			$smarty->assign('stime', $stime);
			$smarty->assign('etime', $etime);

$allow=array("dz","jb","ts","hs","pr");
$act=$_GET['act'];
$smarty->assign('act', $act);
in_array($act,$allow) or die('ERROR');

$smarty->assign('title', $title[$act]);
$title=array("dz"=>"号码定制","jb"=>"举报有奖","ts"=>"投诉建议","hs"=>"靓号回收","pr"=>"号码预定");
$smarty->assign('title', $title[$act]);


$keywordplace=array("dz"=>"姓名/电话/QQ/定制要求","jb"=>"微信名称/客服电话或微信号/顾客电话","ts"=>"业务员姓名/投诉内容/顾客诉求","hs"=>"待出售号码/联系电话","pr"=>"顾客姓名/顾客联系电话/订单号/交易号/预定号码/来源");
$smarty->assign('keywordplace', $keywordplace[$act]);



$dbset=array("dz"=>"{$prefix}_dzorder","jb"=>"{$prefix}_jborder","ts"=>"{$prefix}_tsorder","hs"=>"{$prefix}_hsorder","pr"=>"{$prefix}_prorder");
$dbinfo=$dbset[$act];


//修改订单
$id=$_GET['id'];
if($id>0){
 $status=$_POST['status'];
 $processed="操作员：".$_SESSION['username']." 行为：".$order_st[$status]." 时间：".date("Y-m-d H:i",time()).'\r';
 $db->query("UPDATE $dbinfo SET status=$status,processed=concat(processed,'$processed') where id=$id");
 if($act=='pr' and $status==2){
  		$re1s = $db->query("select * from $dbinfo where id=$id");
  		$re1r = $db->getarray($re1s);
		$listmob=explode("<Br>",$re1r['mobile']);
  		$listmob=array_filter($listmob);
  		foreach($listmob as $key => $val){
  		  mysql_query("update {$prefix}_mobiles set issale=0 where mobile='".trim($val)."'");
  		}
 }
 header('Location:'.$_SERVER['HTTP_REFERER']);
}




$where="where 1=1";
$stime=$_GET['stime'];
$etime=$_GET['etime'];
$keyword=$_GET['keyword'];

$status=$_GET['status'];

if(is_numeric($status)){$where.=" and status=$status ";$smarty->assign('status', $status);}


if($stime){$where.=" and o.addtime>=".strtotime($stime);$smarty->assign('stime', $_GET['stime']);}
if($etime){$where.=" and o.addtime<".(strtotime($etime) + 24*3600);$smarty->assign('etime', $_GET['etime']);}
if($keyword){ 
 if($act=='dz') $where.=" and (o.name like '%$keyword%' or o.telphone like '%$keyword%' or o.qq like '%$keyword%' or o.request like '%$keyword%')";
 if($act=='jb') $where.=" and (o.name like '%$keyword%' or o.wechat like '%$keyword%' or o.phone like '%$keyword%')";
 if($act=='ts') $where.=" and (o.name like '%$keyword%' or o.remark like '%$keyword%' or o.request like '%$keyword%')";
 if($act=='hs') $where.=" and (o.mobile like '%$keyword%' or o.phone like '%$keyword%')";
 if($act=='pr') $where.=" and (o.name like '%$keyword%' or o.phone like '%$keyword%' or o.tradeno like '%$keyword%' or o.tradenopay like '%$keyword%' or o.mobile like '%$keyword%' or o.form like '%$keyword%')";
 $smarty->assign('keyword', $keyword);
}



		// - 参数设置
		$perpage = empty($_GET['pe']) ? 20 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据
		$tal     = $db->getarray($db->query("select COUNT(*) as total from $dbinfo o $where")); // 总记录条数
		$total   = $tal['total'];



		$re1s = $db->query("select * from $dbinfo o $where order by o.addtime desc limit $pbegin,$perpage");
		

		while($re1r = $db->getarray($re1s)) {
		    if (substr($re1r['tradeno'] , 0 , 5)=='wxpay') $re1r['pt']='微信支付';
			if (substr($re1r['tradeno'] , 0 , 6)=='alipay') $re1r['pt']='支付宝';
			$re1r['statustext']=$order_st[$re1r['status']];
			$re1r['feedtext']=$feedback_st[$re1r['status']];
			
			if($re1r['mid']>0){
			 $re2s = $db->query("select face from {$prefix}_mobiles where id=".$re1r['mid']);
			 $re2r = $db->getarray($re2s);
			 $re1r['face']=$re2r['face'];
			}
			
			$order_list_array[] = smarrayall($re1r);
		}
		$smarty->assign('order_list', $order_list_array);

		// - 分页

		$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
		$smarty->assign('page', $fpage->show(2)); // 输出分页
		$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回


/**
 +-------------------------------------------------------------------
 * 调用友情链接文件
 +-------------------------------------------------------------------
 */
// 程序结束时间
$smarty->assign('ptime', ptime($time_start));
$smarty->assign('act', $act);
$smarty->display('skins/'.$b_skins.'/zt_adorder.html');
?>