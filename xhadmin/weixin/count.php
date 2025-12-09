<?php
include dirname(__FILE__).'/../../lanewechat/lanewechat.php';
use LaneWeChat\Core\CountManage;



$smarty->assign('url', base64_encode(request_uri())); // 记住url，以便返回






function export_csv($filename,$data)   
    {   
        header("Content-type:text/csv");   
        header("Content-Disposition:attachment;filename=".$filename);   
        header('Cache-Control:must-revalidate,post-check=0,pre-check=0');   
        header('Expires:0');   
        header('Pragma:public');   
        echo $data;   
}  





switch($act) {
case 'list':
		// - 参数设置
		$ser = $_GET['ser'];
		$perpage = empty($_GET['pe']) ? 30 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$groupid    = empty($_GET['groupid']) ? '-1' : $_GET['groupid']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据
		
		if($ser == 1) {
			$stime     = $_GET['stime']; // 开始时间
			$etime     = $_GET['etime']; // 结束时间
			$smarty->assign('stime', $stime);
			$smarty->assign('etime', $etime);
			$stime = strtotime($stime);
            $etime = strtotime($etime);
			
			if($stime-$etime>0){
					$message = '开始日期必须小于结束日期';
					$jumpurl = 'weixin.php?model=count'; // 跳转回路径
					$smarty->assign('message', $message); // 跳转消息
					$smarty->assign('jumpurl', base64_decode($_GET['url'])); // 跳转url
					$smarty->assign('jumptime', 2); // 跳转时间
					$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
					exit;
			}
			if($etime>strtotime(date("Y-m")."-".(date("d")-1))){
					$message = '结束日期不能大于等于今天';
					$jumpurl = 'weixin.php?model=count'; // 跳转回路径
					$smarty->assign('message', $message); // 跳转消息
					$smarty->assign('jumpurl', base64_decode($_GET['url'])); // 跳转url
					$smarty->assign('jumptime', 2); // 跳转时间
					$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
					exit;
			}
			
			
		}else{
		
            $stime   = date('Y-m-d', strtotime($date . ' -7 day')); // 开始时间
			$etime   = date('Y-m-d', strtotime($date . ' -1 day')); // 结束时间
			$smarty->assign('stime', $stime);
			$smarty->assign('etime', $etime);
			$stime = strtotime($stime);
			$etime = strtotime($etime);
		}


//$res=CountManage::getUserCumulate(date("Y-m-d",$stime),date("Y-m-d",$etime));
//if($res['errcode']>0){
//$message = mistake($res);
//$smarty->assign('message', $message); // 跳转消息
//$smarty->assign('jumpurl', "weixin.php?model=article"); // 跳转url
//$smarty->assign('jumptime', 2); // 跳转时间
//$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
//exit();
//}


$getusercumulate=array();
for ($x=$stime; $x<=$etime;) {
$e=($x+6*3600*24)>$etime?$etime:($x+6*3600*24);
$begin_date=date("Y-m-d",$x);
$end_date=date("Y-m-d",$e);
$list=CountManage::getUserCumulate($begin_date,$end_date);
$list=$list["list"];
$getusercumulate = array_merge($getusercumulate, $list);
$x=($x>$etime)?$etime:($x+7*3600*24);
}



$getusersummary=array();
for ($x=$stime; $x<=$etime;) {
$e=($x+6*3600*24)>$etime?$etime:($x+6*3600*24);
$begin_date=date("Y-m-d",$x);
$end_date=date("Y-m-d",$e);
$list=CountManage::getSummary($begin_date,$end_date);
$list=$list["list"];
$getusersummary = array_merge($getusersummary, $list);
$x=($x>$etime)?$etime:($x+7*3600*24);
}



foreach($getusersummary as $item) {
  if(! isset($getusersummary[$item['ref_date']])){
  $getusersummary[$item['ref_date']] = $item;
  }else{
  $getusersummary[$item['ref_date']]['new_user'] += $item['new_user'];
  $getusersummary[$item['ref_date']]['cancel_user'] += $item['cancel_user'];
  }
}

foreach ($getusercumulate as $key => $value){
$res[$key]['ref_date']=$value['ref_date'];
$res[$key]['cumulate_user']=$value['cumulate_user'];
$res[$key]['new_user']=empty($getusersummary[$value['ref_date']]['new_user'])?0:$getusersummary[$value['ref_date']]['new_user'];
$res[$key]['cancel_user']=empty($getusersummary[$value['ref_date']]['cancel_user'])?0:$getusersummary[$value['ref_date']]['cancel_user'];
$res[$key]['jing_user']=$res[$key]['new_user']-$res[$key]['cancel_user'];
}



$smarty->assign('rec_list', $res);

$output= $_GET['output']; 
if($output){

$str = "时间,新关注人数,取消关注人数,净增关注人数,累积关注人数\n";
$str = iconv('utf-8','gb2312',$str);



foreach ($res as $key => $value)
{   
$ref_date = iconv('utf-8','gb2312',$value['ref_date']);
$new_user = iconv('utf-8','gb2312',$value['new_user']);
$cancel_user = iconv('utf-8','gb2312',$value['cancel_user']);
$jing_user = iconv('utf-8','gb2312',$value['jing_user']);
$cumulate_user = iconv('utf-8','gb2312',$value['cumulate_user']);
$str .= $ref_date.",".$new_user.",".$cancel_user.",".$jing_user.",".$cumulate_user.","."\n"; //用引文逗号分开   
}
$filename = date("Y年m月d日",$stime)."至".date("Y年m月d日",$etime)."用户数据表".'.csv'; //设置文件名   
export_csv($filename,$str); //导出   

exit();
}

break;




}


$smarty->assign('ser', $ser);



$smarty->display('weixin/skins/count.html');
?>