<?php

/**
 * 后台联系我们程序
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
 * create  创建联系我们
 * createsave  创建联系我们提交
 * edit  编辑列表
 * editsave  编辑联系我们提交
 * groupconfirm 批量处理确认
 * group 批量处理
 * delconfirm 确认删除
 * del 正式删除
 +-------------------------------------------------------------------
 */
$act = empty($_GET['act']) ? 'list' : $_GET['act'];

switch($act) {
	case 'deldup':

$dupsql="SELECT COUNT(*) as repetitions, id,mobile from {$prefix}_mobiles GROUP BY mobile HAVING repetitions > 1";

if($_GET['mod']=='process'){
        $delsql=array();
		$re1s = $db->query($dupsql);
		while($re1r = $db->getarray($re1s)) {
		  $delsql[$re1r['id']]=$re1r['id'];
		}
       $delsql=implode($delsql,","); 
	   $db->del("delete from {$prefix}_mobiles where id in($delsql)");
	   $db->del("delete from {$prefix}_tiny_mobiles where id in($delsql)");
		$message = '重复号码删除，正在返回.';
		$jumpurl = 'mobile.php?act=deldup'; // 跳转回路径
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();
}else{
	 if($_POST){
$tal     = $db->getarray($db->query("select COUNT(id) as total from ($dupsql) as dup"));
$total   = $tal['total'];
	 $time_end = get_microtime();
     $ptime = $time_end - $time_start;
	  die("花费 ".sprintf("%.2f", $ptime)." 秒执行完毕，共有".$total."个号码重复");
	 }
}

	break;
	
	
	
	
	case 'records':

$id=$_GET['id'];
if($id>0){
		$re1s = $db->query("select * from {$prefix}_csv_records where id = '$id'");
		$re1r = $db->getarray($re1s);
		die($re1r['failinfo']);
}

        $perpage = empty($_GET['pe']) ? 2 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据
		$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_csv_records order by id desc")); // 总记录条数
		$total   = $tal['total'];

		// - 输出列表

		$re1s = $db->query("select * from {$prefix}_csv_records order by id desc limit $pbegin,$perpage");
		while($re1r = $db->getarray($re1s)) {
		    $re1r['addtime']=date("Y-m-d H:i:s",$re1r['addtime']);
			$records_list[] = smarrayall($re1r);
		}
		$smarty->assign('records_list', $records_list);

		// - 分页

		$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
		$smarty->assign('page', $fpage->show(2)); // 输出分页
		$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回




	break;
	
	case 'recordsdel':
      $moderate  = $_POST['moderate'];
		foreach ($moderate as $val) {
			$db->del("delete from {$prefix}_csv_records where id='$val'");
		}
		$message = '上传日志删除成功，正在返回.';
		$jumpurl = base64_decode($_GET['url']); // 跳转回路径
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();
	break;
	case 'excle':
	 if($_POST){
	  
	  
			$upload = new UploadFile();
			$up = 1; // 上传状态 1 成功 0 失败
			$upload->maxSize  = -1 ; // 设置上传文件大小
			$upload->allowExts  = array('csv'); // 设置上传文件类型
			$upload->savePath =  '../upload/system/csv/'; // 设置附件上传目录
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

				$_POST['file']  = $uploadList['csvfile'];
				$_POST['addtime']  = time();
				$db->insert_list("{$prefix}_csv_records", $_POST, '|file|addtime');
				$id=$db->getid();


$fp = fopen($upload->savePath .$_POST['file'] , 'r') or die("can't open file"); 
$x=0;
$sql="";
$success=0;
$fail=0;
$failinfo="";
$b=array("mobile","price1","price2","price3","price4","detail","init","bewrite","supply","batch","islease");



while($csv_line = fgetcsv($fp)){
if(!get_magic_quotes_gpc()) $csv_line= array_map('addslashes', $csv_line);
$sqltext=array();
if($x>0){
 for($i=0, $j=count($csv_line); $i<$j; $i++){
    $sqltext[$i]=$b[$i]."='".mb_convert_encoding($csv_line[$i], "UTF-8", "GBK")."'";
 }

if(HELPER::not_mobile($csv_line[0])){
 $sqltext['addtime']="addtime=".time();
 mysql_query("insert into {$prefix}_mobiles SET ".implode($sqltext,","));
 

$value=$csv_line[0];
$_POST['id']=$db->getid();
$_POST['d1']=substr($value, 0,1);
$_POST['d2']=substr($value, 1,1);
$_POST['d3']=substr($value, 2,1);
$_POST['d4']=substr($value, 3,1);
$_POST['d5']=substr($value, 4,1);
$_POST['d6']=substr($value, 5,1);
$_POST['d7']=substr($value, 6,1);
$_POST['d8']=substr($value, 7,1);
$_POST['d9']=substr($value, 8,1);
$_POST['d10']=substr($value, 9,1);
$_POST['d11']=substr($value, 10,1);
$db->insert_list("{$prefix}_tiny_mobiles", $_POST, '|id|d1|d2|d3|d4|d5|d6|d7|d8|d9|d10|d11');
 $success++;
}else{
 $fail++;
 $failinfo.="第".$x."行号段暂不支持<Br>";
}
}
$x++;
}

$time_end = get_microtime();
$ptime = $time_end - $time_start;
$db->update("update {$prefix}_csv_records set success=$success,fail=$fail,usetime='".sprintf("%.5f", $ptime)."',total=".($x-1).",failinfo='".$failinfo."' where id = $id");



				$message = $cn_title.'已经添加成功,正在返回关于我们列表!';
				$jumpurl = 'about.php?act=list'; // 成功后跳转回
			} else {
				$message = $upload->getErrorMsg();
			}

$smarty->assign('message', "导入成功，正在转向计算运属，请稍候..."); // 跳转消息
$smarty->assign('jumpurl', "mobile.php?act=apilist"); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();


	 }
	break;


	case 'getdata':
$search_filter=array('province','city','company','price1_min','price1_max','supply','date','issale','isrecom','batch','price2_min','price2_max','islease','keyword','unfor');


foreach ($search_filter as $key => $value){

if($value=='price1_min' and $_GET['price1_min']>0){$addsql.=" and m.price1>=".$_GET['price1_min'];continue;}
if($value=='price1_max' and $_GET['price1_max']>0){$addsql.=" and m.price1<=".$_GET['price1_max'];continue;}

//规律开始

//规律结束

if($value=='date' and $_GET['date']){
$date=$_GET['date'];
$date=explode(" - ",$date);
$addsql.=" and m.addtime>=".strtotime($date[0])." and m.addtime<=".(strtotime($date[1])-1);continue;}
if($value=='issale' and is_numeric($_GET['issale'])){$addsql.=" and m.".$value."='".$_GET['issale']."'";continue;}
if($value=='isrecom' and is_numeric($_GET['isrecom'])){$addsql.=" and m.".$value."='".$_GET['isrecom']."'";continue;}
if($value=='price2_min' and $_GET['price2_min']>0){$addsql.=" and m.price2>=".$_GET['price2_min'];continue;}
if($value=='price2_max' and $_GET['price2_max']>0){$addsql.=" and m.price2<=".$_GET['price2_max'];continue;}
if($value=='islease' and is_numeric($_GET['islease'])){$addsql.=" and m.".$value."='".$_GET['islease']."'";continue;}
if($value=='unfor' and is_numeric($_GET['unfor'])){$addsql.=" and m.mobile not like '%4%'";continue;}


if($value=='keyword' and $_GET[$value]){
 if(is_numeric($_GET['lastkey'])){
  $len=mb_strlen($_GET[$value]);
  $addsql.=" and right(m.mobile,$len)='".$_GET[$value]."'";
 }else{
  $addsql.=" and m.mobile like '%".$_GET[$value]."%'"; 
 }
continue;
}


 if($_GET[$value]){
  $addsql.=" and m.".$value."='".$_GET[$value]."'";
 }


}


if($_GET['partten']){
 $pararray=array();
 $partten=$_GET['partten'];
 for($x=0;$x<mb_strlen($partten);$x++){
  $pararray[$x]=mb_substr($partten,$x,1);
 }
 $newpar=array_unique($pararray);
 $sizepar=sizeof($pararray);
 if(sizeof($newpar)==$sizepar){
  //梯增
  for($x=1;$x<=(12-$sizepar);$x++){
   for($z=0;$z<$sizepar;$z++){
    $rest[$x][$z]= "t.d".($x+$z);
   }
  }
   foreach ($rest as $key => $info) {
    foreach ($info as $key_1 => $info_1) {
	 if($key_1 < sizeof($info)-1) $res[$key][$key_1]=$info_1."=".next($info)."-1";
	}
   }
   foreach ($res as $key => $info) {
    foreach ($info as $key_1 => $info_1) {
	 $resc[$key][$key_1]="(".$info_1.")";
	}
   }
   foreach ($resc as $key => $info) {
    $rebc[$key]="(".implode($info," and ").")";
   }



if($_GET['partten_fix']==1) array_pop($rebc);
if($_GET['partten_fix']==2) {$bs[0]=$rebc[sizeof($rebc)];unset($rebc);$rebc=$bs;}

$parttensql = implode($rebc," or ");

unset($rebc);
  //梯减
  for($x=1;$x<=(12-$sizepar);$x++){
   for($z=0;$z<$sizepar;$z++){
    $rest[$x][$z]= "t.d".($x+$z);
   }
  }
   foreach ($rest as $key => $info) {
    foreach ($info as $key_1 => $info_1) {
	 if($key_1 < sizeof($info)-1) $res[$key][$key_1]=$info_1."=".next($info)."+1";
	}
   }
   foreach ($res as $key => $info) {
    foreach ($info as $key_1 => $info_1) {
	 $resc[$key][$key_1]="(".$info_1.")";
	}
   }
   foreach ($resc as $key => $info) {
    $rebc[$key]="(".implode($info," and ").")";
   }
   


if($_GET['partten_fix']==1) array_pop($rebc);
if($_GET['partten_fix']==2) {$bs[0]=$rebc[sizeof($rebc)];unset($rebc);$rebc=$bs;}


$parttensql = $parttensql." or ".implode($rebc," or ");


 }else{


if($_GET['partten_fix']==0){
for($b=12;$b>$sizepar;$b--){
   foreach ($pararray as $key => $info) {
    $result[$b][$info['a']][$key] = "t.d".($b-$sizepar+$key);
   }
}
}

if($_GET['partten_fix']==1){
for($b=11;$b>$sizepar;$b--){
   foreach ($pararray as $key => $info) {
    $result[$b][$info['a']][$key] = "t.d".($b-$sizepar+$key);
   }
}
}


//



if($_GET['partten_fix']==2){
   foreach ($pararray as $key => $info) {
    $result[$info['a']][$key] = "t.d".(12-$sizepar+$key);
   }
}


//if($_GET['partten_fix']==2){
//   foreach ($pararray as $key => $info) {
//    if($key < sizeof($pararray)-1) $result[$info['a']][$key] = "t.d".(12-$sizepar+$key)."="."t.d".(13-$sizepar+$key);
//   }
//}

if($_GET['partten_fix']==2){
  foreach ($result as $key => $info) {
   if(sizeof($info)>1){
     if(sizeof($info)>2){
	    foreach ($info as $key_1 => $info_1) {
		   if($key_1 < sizeof($info)-1) $info[$key_1]="(".$info_1."=". next($info).")";
		}
		array_pop($info);
		$parttensql[$key]=implode($info," and "); 
	 }else{
	  $parttensql[$key]=implode($info," = "); 
	 }
   }
  }
  $parttensql=implode($parttensql," and ");
}elseif($_GET['partten_fix']==0 or $_GET['partten_fix']==1){


  foreach ($result as $key => $info) {
  
   foreach ($info as $key_1 => $info_1){
    if(sizeof($info_1)>2){
		foreach ($info_1 as $key_2 => $info_2) {
		   $infoed[$key_2]="(".$info_2."=". next($info_1).")";
		}
		array_pop($infoed);
		$r[$key_1]=implode($infoed," and "); 
		
		
		
	}else{
     $r[$key_1]=implode($info_1,"=");
	}
   }
   
   
   
   $parttensql[$key]=implode($r," and ");
  }
  $parttensql=HELPER::partten($parttensql);
}
 }
}


//,'partten_fix','partten'






$mob=$_GET['d2'].$_GET['d3'].$_GET['d4'].$_GET['d5'].$_GET['d6'].$_GET['d7'].$_GET['d8'].$_GET['d9'].$_GET['d10'].$_GET['d11'];
if($mob){
$mob=$_GET['d1'].$mob;
$addsql=" and m.mobile='".$mob."'";
}

if($addsql){
 $addsql=empty($parttensql)?("where 1=1".$addsql):$addsql;
}





//exit($addsql);

	 $page =empty($_GET['page'])?1:$_GET['page'];
	 $perpage = empty($_GET['limit'])?20:$_GET['limit'];
	 $pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据

if($parttensql){
//die("select m.* from {$prefix}_tiny_mobiles t inner join {$prefix}_mobiles m on t.id=m.id where ($parttensql) $addsql order by t.id desc limit $pbegin, $perpage");
	 $re1s = $db->query("select m.* from {$prefix}_tiny_mobiles t inner join {$prefix}_mobiles m on t.id=m.id where ($parttensql) $addsql order by t.id desc limit $pbegin, $perpage");
	 $tal     = $db->getarray($db->query("select COUNT(t.id) as total from {$prefix}_tiny_mobiles t inner join {$prefix}_mobiles m on t.id=m.id where ($parttensql) $addsql")); // 总记录条数
}else{

	 $re1s = $db->query("select m.*,from_unixtime(m.addtime,'%Y-%m-%d') as addtime, IF(m.city='',m.province,m.city) as listcity from {$prefix}_mobiles m $addsql order by m.id desc limit $pbegin, $perpage");
	 $tal     = $db->getarray($db->query("select COUNT(m.id) as total from {$prefix}_mobiles m  $addsql")); // 总记录条数
}



	 $total   = $tal['total'];
	 
	 
	 
	 
if($_GET['mod']=="modall") exit('共有 <span style="font-size:2em;" class="layui-text-red"><strong id="modnum">'.$total.'</strong></span> 符合上述查询条件，你可以接着执行下列指操作');






unset($res);
	 while($re1r = $db->getarray($re1s)) {
	  $re1r['mobile']=HELPER::fix_mobile($re1r['mobile']);
	  //"<h3><span class='layui-text-red'>".$re1r['mobile']."</span></h3>";
	  $res['data'][]=$re1r;
	 }
	 $res['code']=0;
	 $res['count']=$total;
	 $res['msg']='';
	 exit(json_encode($res));
	break;
	
case 'batch':
 $mod=$_POST['mod'];
 $id=$_POST['id'];
if(empty($mod) or empty($id)) die();
$id=implode(",",$id);
switch($mod){
 case 'del':
   $db->del("delete from {$prefix}_mobiles where id in($id)");
   $db->del("delete from {$prefix}_tiny_mobiles where id in($id)");
 break;
 case 'sale':
   $db->update("update {$prefix}_mobiles set issale=1 where id in($id)");
 break;
 case 'nosale':
   $db->update("update {$prefix}_mobiles set issale=0 where id in($id)");
 break;
 case 'recom':
   $db->update("update {$prefix}_mobiles set isrecom=1 where id in($id)");
 break;
 case 'norecom':
   $db->update("update {$prefix}_mobiles set isrecom=0 where id in($id)");
 break;
}
$msg['code']=0;
$msg['msg']='操作成功';
exit(json_encode($msg));
 
break;

	case 'apilist':


$total=$_GET['total'];
$perpage=9;
$page=empty($_GET['page'])?1:$_GET['page'];
$finised=$perpage*$page;



if(empty($total) or ($finised>=$total)){
 $tal = $db->getarray($db->query("select COUNT(id) as total from {$prefix}_mobiles where company='' or province=''"));
 $total   = $tal['total'];
if(empty($total)){
$smarty->assign('message', "已经完成所有号码运属计算"); // 跳转消息
$smarty->assign('jumpurl', "mobile.php?act=list"); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
}
}



$client = new GuzzleHttp\Client();
$re1s = $db->query("select * from {$prefix}_mobiles where company='' or province='' order by id desc limit 0,$perpage");
while($re1r = $db->getarray($re1s)) {
$mobile[$re1r['id']]=$client->getAsync('http://apis.juhe.cn/mobile/get?phone='.trim($re1r['mobile']).'&key=64ed7a1c13116be1ea29241908adfcfb');
}
// 等待所有请求完成
$promises=$mobile;
$results = GuzzleHttp\Promise\unwrap($promises);
// 查看请求结果
foreach($mobile as $key=>$value)
{
 $res=$results[$key];
 if($res->getStatusCode()==200){
  $r=$res->getBody();
  $r=json_decode($r,true);
  if(empty($r['error_code'])){
   $r=$r['result'];
   if($r['company']!='移动' and $r['company']!='联通' and $r['company']!='电信') $r['company']='虚商';
   $db->update("update {$prefix}_mobiles set company='".$r['company']."',province='".$r['province']."',city='".$r['city']."' where id=".$key);
  }
 }
}

$page=$page+1;
$smarty->assign('message', "马上进行次轮入库，已完成 $finised/$total "); // 跳转消息
$smarty->assign('jumpurl', "mobile.php?act=apilist&total=$total&page=$page"); // 跳转url
$smarty->assign('jumptime', 5); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		
		

		break;
		

		
		
	case 'list':

		$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_mobiles")); // 总记录条数
		$total   = $tal['total'];
        $smarty->assign('total', $total);
		break;

	case 'dopost':

$id=$_GET['id'];
if($id>0){
 		$re1s = $db->query("select * from {$prefix}_mobiles where id = '$id'");
		$re1r = $db->getarray($re1s);
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组

}

		$cn   = $_POST['tj']==1 ? $_POST['cn'] : $_SESSION['cn'];
		$tk   = $_POST['tj']==1 ? $_POST['tk'] : $_SESSION['tk'];
		$en   = $_POST['tj']==1 ? $_POST['en'] : $_SESSION['en'];
		$html = $_POST['tj']==1 ? $_POST['html'] : $_SESSION['html'];

		$smarty->assign('cn', $cn); // 简
		$smarty->assign('tk', $tk); // 繁
		$smarty->assign('en', $en); // 英
		$smarty->assign('html', $html); // 用来控制可视化编辑器

		break;

case 'checkmob':

$str="";
$res['code']=0;
$res['msg']="";
$mobile = $_POST['mobile'];
$mobile = explode("\n", $mobile);
$mobile=array_filter($mobile);
//$mobile = explode(PHP_EOL, $mobile);


$unique_arr = array_unique ($mobile);
    // 获取重复数据的数组   
$repeat_arr = array_diff_assoc( $mobile, $unique_arr );
$repeat_arr = array_unique($repeat_arr);
$repeat_arr = array_values($repeat_arr);

if(sizeof($repeat_arr)>0){
 $str="以下手机号码重复了：".implode(" , ",$repeat_arr);
 $res['code']=1;
 $res['msg']=$str;
exit(json_encode($res));
}


	
foreach ($mobile as $key => $value) {
 if(!HELPER::not_mobile($value)){
  $str=$str.$value." . ";
 }
}

if($str){
 $str="不是有效的电话号码：".$str;
 $res['code']=1;
 $res['msg']=$str;
}

exit(json_encode($res));



break;

	case 'dopostsave':
//13751713244
//13751713241
//13751713242
//13751713243

$id=$_POST['id'];
if($id>0){
$condition = 'id='.$id; // 条件
$db->update_list("{$prefix}_mobiles", $_POST, $condition, '|mobile|price1|price2|price3|price4|detail|init|bewrite|supply|batch|islease|company|province|city');
$jumpurl="mobile.php?act=list";
}else{
$_POST['addtime'] = time();
$mobile = $_POST['mobile'];
$mobile = explode("\n", $mobile);
$mobile=array_filter($mobile);
foreach ($mobile as $key => $value) {
$_POST['mobile']=trim($value);
$db->insert_list("{$prefix}_mobiles", $_POST, '|mobile|price1|price2|price3|price4|detail|init|bewrite|supply|batch|islease|addtime');
$_POST['id']=$db->getid();
$_POST['d1']=substr($value, 0,1);
$_POST['d2']=substr($value, 1,1);
$_POST['d3']=substr($value, 2,1);
$_POST['d4']=substr($value, 3,1);
$_POST['d5']=substr($value, 4,1);
$_POST['d6']=substr($value, 5,1);
$_POST['d7']=substr($value, 6,1);
$_POST['d8']=substr($value, 7,1);
$_POST['d9']=substr($value, 8,1);
$_POST['d10']=substr($value, 9,1);
$_POST['d11']=substr($value, 10,1);
$db->insert_list("{$prefix}_tiny_mobiles", $_POST, '|id|d1|d2|d3|d4|d5|d6|d7|d8|d9|d10|d11');
}
$jumpurl="mobile.php?act=apilist";
}
		$smarty->assign('message', "手机号码录入成功"); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		
		
		

exit();


		$cn_title = $_POST['cn_title']; // 简体标题
		$tk_title = $_POST['tk_title']; // 繁体标题
		$en_title = $_POST['en_title']; // 英文标题
		$jumpurl = 'contact.php?act=create'; // 跳转链接，默认返回
		if (empty($cn_title) && empty($tk_title) && empty($en_title)) {
			$message = '标题不能为空';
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

				// - 插入数据表
				$db->insert_list("{$prefix}_contact", $_POST, '|cn_title|tk_title|en_title|link|aid|compositor|available|cn_content|tk_content|en_content|cn_pic|tk_pic|en_pic|cn_other|tk_other|en_other|cn_pic|tk_pic|en_pic');
				$message = $cn_title.'已经添加成功,正在返回联系我们列表!';
				$jumpurl = 'contact.php?act=list'; // 成功后跳转回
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
		$re1s = $db->query("select * from {$prefix}_contact where id = '$id'");
		$re1r = $db->getarray($re1s);
		$re1r['timed'] = date("Y-m-d",$re1r[time]);
		$re1r['timet'] = date("H:i:s",$re1r[time]);
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组

		break;

	case 'editsave':

		// - 安全检查、变量设置
		$id       = f_int($_POST['id']);
		$cn_title = $_POST['cn_title']; // 简体标题
		$tk_title = $_POST['tk_title']; // 繁体标题
		$en_title = $_POST['en_title']; // 英文标题
		$jumpurl = 'contact.php?act=create'; // 跳转链接，默认返回
		if (empty($cn_title) && empty($tk_title) && empty($en_title)) {
			$message = '标题不能为空';
		} else {

			// - 上传文件
			$upload = new UploadFile();
			$up = 1; // 上传状态 1 成功 0 失败
			$upload->maxSize  = -1 ; // 设置上传文件大小
			$upload->allowExts  = array('gif','jpg','png','jpeg'); // 设置上传文件类型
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
				$_POST['time'] = time();
				$condition = 'id='.$id; // 条件
				
				
				// - 编辑数据
				$db->update_list("{$prefix}_contact", $_POST, $condition, '|cn_title|tk_title|en_title|link|aid|compositor|available|cn_content|tk_content|en_content|cn_other|tk_other|en_other|cn_pic|tk_pic|en_pic');
				$message = $cn_title.'已经编辑成功,正在返回!';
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
		$re1s = $db->query("select * from {$prefix}_contact where id = '$id'");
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
			$re1s         = $db->query("select * from {$prefix}_contact where id = '$val'");
			$re1r         = $db->getarray($re1s);
			$message     .= '确认要'.$operationtxt.$re1r['cn_title'].'吗..<br>';
		}
		$moderatelist = substr($moderatelist, 0, -1);

		$action  = 'contact.php?act=group&operation='.$operation.'&moderatelist='.$moderatelist.'&url='.$url;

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
				$re1s = $db->query("select * from {$prefix}_contact where id = '$val'");
				$re1r = $db->getarray($re1s);
				if ($re1r['available'] == 0) {
					$db->update("update {$prefix}_contact set available=1 where id='$val'");
				} else {
					$db->update("update {$prefix}_contact set available=0 where id='$val'");
				}
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
		} elseif ($operation == 'del') { // 选择删除操作
			$operationtxt = '<font color=#FF5B5B>删除</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select * from {$prefix}_contact where id = '$val'");
				$re1r = $db->getarray($re1s);
				$db->del("delete from {$prefix}_contact where id='$val'");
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
		$re1s    = $db->query("select * from {$prefix}_contact where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$action  = 'contact.php?act=del&id='.$id.'&page='.$page.'&url='.$url;
		$message = '确认要删除'.$re1r['cn_title'].'吗';

		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();

		break;

	case 'del':

		// 提交示例contact.php?act=del&id=5
		$id      = f_int($_GET['id']);
		$re1s    = $db->query("select * from {$prefix}_contact where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$message = $re1r['cn_title'].'已经被删除,正在返回!';
		$jumpurl = base64_decode($_GET['url']);
		// 删除操作
		$db->del("delete from {$prefix}_contact where id='$id'");

		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;
}

/**
 +-------------------------------------------------------------------
 * 调用联系我们文件
 +-------------------------------------------------------------------
 */
// 程序结束时间
$smarty->assign('ptime', ptime($time_start));
$smarty->assign('act', $act);
$smarty->display('skins/'.$b_skins.'/zt_mobile.html');
?>