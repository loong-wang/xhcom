<?php
/**
 * 后台产品目录程序
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-06-05
 */

require_once('purview.php'); // 后台安全权限文件
require_once('../include/function.php'); // 调用函数库
require_once('../include/page.class.php'); // 调用分页类
require_once('../include/uploadfile.class.php'); // 调用上传类
$type=array("info"=>"单页","news"=>"新闻","pic"=>"图片","down"=>"下载");
$smarty->assign('disk', $disk);

$userid=$_SESSION['userid'];
$groupid=$_SESSION['groupid'];

/**
 +-------------------------------------------------------------------
 * 主体处理程序 $act
 +-------------------------------------------------------------------
 * list  数据列表
 * view  详细资料
 * create  创建产品目录
 * createsave  创建产品目录提交
 * edit  编辑列表
 * editsave  编辑产品目录提交
 * groupconfirm 批量处理确认
 * group 批量处理
 * delconfirm 确认删除
 * del 正式删除
 +-------------------------------------------------------------------
 */

if($groupid==6){
 $where=" where uid=".$userid;
}else{
$where=" where uid=0";
}

$re1s = $db->query("select id,did,cn_title,compositor,available,type from {$prefix}_product_dir $where order by compositor asc,id asc");
$prodir=array();
while($re1r = $db->getarray($re1s)) {
 $prodir[]=array('id'=>$re1r['id'], 'parent'=>$re1r['did'], 'name' => $re1r['cn_title'],'compositor'=> $re1r['compositor'],'available'=> $re1r['available'],'type'=> $re1r['type']);
}

function updatae_route($tree){
global $db,$prefix;

foreach($tree as $key_1 => $value_1){
$db->update("update {$prefix}_product_dir a,(SELECT CONCAT(prefix,route) as route FROM {$prefix}_product_dir WHERE id='".$value_1['parent']."') b set a.prefix= REPLACE(CONCAT(REPLACE(REPLACE(REPLACE(REPLACE(b.route,'.html',''),'.htm',''),'.shtml',''),'.php',''),'/'),'//','/') where a.id='".$value_1['id']."'");



$db->update("update {$prefix}_product c,(SELECT CONCAT(prefix,route) as route FROM {$prefix}_product_dir WHERE id='".$value_1['id']."') d set c.prefix= REPLACE(CONCAT(REPLACE(REPLACE(REPLACE(REPLACE(d.route,'.html',''),'.htm',''),'.shtml',''),'.php',''),'/'),'//','/') where c.did='".$value_1['id']."'");





 if(is_array($value_1['children']) && sizeof($value_1['children'])>0){
  updatae_route($value_1['children']);
 }
}
  

}


function assoc_unique($arr, $key) {
    $tmp_arr = array();
    foreach($arr as $k => $v) {
        if(in_array($v[$key], $tmp_arr)) {
            unset($arr[$k]);
        } else {
            $tmp_arr[] = $v[$key];
        }
    }
    sort($arr);
    return $arr;
}


$smarty->register_block("setconf", "do_config",false);
$r=0;
function do_config($params, $content, &$smarty, &$repeat) {
global $set,$r;
$title = $params['title'];
$pic = $params['pic'];
$filename = $params['filename'];
if($title or $pic){
$set[$r]['title']=$title;
$set[$r]['pic']=$pic;
$set[$r]['filename']=basename($filename);
}
$r++;
}

 
$re1s = $db->query("select * from {$prefix}_moo_form where display=1  order by addtime asc");
while($re1r = $db->getarray($re1s)) {
$form_list[] = smarrayall($re1r);
}
$smarty->assign('form_list', $form_list);




$act = empty($_GET['act']) ? 'list' : $_GET['act'];
$smarty->assign('admin', $admin);
$thisyear=date("Y-m-d",time());$smarty->assign('thisyear', $thisyear);
$lastyear=(date("Y")-10)."-".date("m-d");$smarty->assign('lastyear', $lastyear);
switch($act) {




case 'tempalte':
$type=$_GET['type'];
$offset=$_GET['offset'];
if(empty($type)) exit;
$dir="../moudel/".$type;
$filesnames = scandir($dir);

foreach ($filesnames as $name) {
if(is_file($dir."/".$name)){
$output = $smarty->fetch($dir."/".$name);
}
}

if($set){
$newArr = assoc_unique($set,'filename');
foreach ($newArr as $value) {
echo "<div class=\"listimg\"><a target=\"_blank\" href=\"../moudel/".$value['pic']."\"><img src=\"../moudel/".$value['pic']."\" onerror=\"this.src='./resource/images/nopic.jpg'; this.title='图片未找到.'\" class=\"\" width=\"200\"  height=\"150\" /></a><span><label><input onclick=\"fill_input(this,'".$offset."');\" name=\"".$offset."audio"."\" type=\"radio\" value=\"".$value['filename']."\" />&nbsp;".$value['title']."</label></span></div>";
}
}

exit;
break;



	case 'list':
	
$smarty->assign('product_dir_list', TREE::get_tree_ul($prodir,0));
//print_r(TREE::getMenuTree($prodir,0,2));
		break;

	case 'create':

		$cn   = $_POST['tj']==1 ? $_POST['cn'] : $_SESSION['cn'];
		$tk   = $_POST['tj']==1 ? $_POST['tk'] : $_SESSION['tk'];
		$en   = $_POST['tj']==1 ? $_POST['en'] : $_SESSION['en'];
		$html = $_POST['tj']==1 ? $_POST['html'] : $_SESSION['html'];

		$smarty->assign('cn', $cn); // 简
		$smarty->assign('tk', $tk); // 繁
		$smarty->assign('en', $en); // 英
		$smarty->assign('html', $html); // 用来控制可视化编辑

$did = $_REQUEST['did'];
if($did>0){
setcookie('showid', $did, 0, '/');
$re1s = $db->query("select id,route,prefix from {$prefix}_product_dir where id='$did'");
$re1r = $db->getarray($re1s);
$re1r['route']=str_ireplace(".html","",$re1r['route']);
$re1r['route']=str_ireplace(".htm","",$re1r['route']);
$re1r['route']=str_ireplace(".shtml","",$re1r['route']);
$re1r['route']=str_ireplace(".php","",$re1r['route']);
$_POST['prefix']= $re1r['prefix'].$re1r['route']."/";
$_POST['prefix']=str_ireplace("//","/",$_POST['prefix']);
}
		$smarty->assign('prefix', $_POST['prefix']); // 用来控制可视化编辑
		$re1s = $db->query("select * from {$prefix}_product_dir where id='$did'");
		$re1r = $db->getarray($re1s);
		$smarty->assign('did', $did); // 上级目录
		$smarty->assign('cn_title', $re1r['cn_title']); // 简体上级目录
		$smarty->assign('type', $re1r['type']); // 简体上级目录
		$smarty->assign('csvparm', $re1r['csvparm']); // 简体上级目录
		$smarty->assign('ispics', $re1r['ispics']); // 简体上级目录
		$re1r['pagesize']=empty($re1r['pagesize'])?$setup['pagesize']:$re1r['pagesize'];
		$smarty->assign('pagesize', $re1r['pagesize']); // 简体上级目录
		$smarty->assign('extend', $re1r['extend']); // 简体上级目录
		$smarty->assign('pagepage', $re1r['pagepage']); // 简体上级目录
		$smarty->assign('product_dir_top', TREE::get_tree_option($prodir,0,1));
		$smarty->assign('product_dir_addons', TREE::get_tree_option($prodir,0,1));
		break;


	case 'createsave':

		$cn_title = $_POST['cn_title']; // 简体标题
		$tk_title = $_POST['tk_title']; // 繁体标题
		$en_title = $_POST['en_title']; // 英文标题
		$jumpurl = 'product_dir.php?act=create'; // 跳转链接，默认返回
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


$did = $_REQUEST['did'];
if($did>0){
$re1s = $db->query("select id,route,prefix from {$prefix}_product_dir where id='$did'");
$re1r = $db->getarray($re1s);

$re1r['route']=str_ireplace(".html","",$re1r['route']);
$re1r['route']=str_ireplace(".htm","",$re1r['route']);
$re1r['route']=str_ireplace(".shtml","",$re1r['route']);
$re1r['route']=str_ireplace(".php","",$re1r['route']);
$_POST['prefix']= $re1r['prefix'].$re1r['route']."/";
$_POST['prefix']=str_ireplace("//","/",$_POST['prefix']);
}



if($groupid==6){
 $_POST['uid']=$userid;
}



				// - 插入数据表
$db->insert_list("{$prefix}_product_dir", $_POST, '|did|cn_title|tk_title|en_title|url|pic|smpic|phonepic|extend|compositor|available|cn_bewrite|tk_bewrite|en_bewrite|cn_content|tk_content|en_content|cn_mob_content|tk_mob_content|en_mob_content|cn_seo_title|cn_seo_keyword|cn_seo_desc|en_seo_title|en_seo_keyword|en_seo_desc|type|pagepage|showsub|pagesize|tk_seo_title|tk_seo_keyword|tk_seo_desc|addons|password|addform|ispics|prefix|pic|smpic|phonepic|csvparm|uid');
				
$_POST['route']=HELPER::getRoute($_POST['route'],$_POST['cn_title'],$_POST['en_title'],"/");
$id=$db->getid();



$condition    = 'id='.$db->getid(); // 条件
$db->update_list("{$prefix}_product_dir", $_POST, $condition, '|route');







$compositor=$_POST['compositor'];
if(empty($compositor)){
$compositor=1000000+$id*1000;
$_POST['compositor']=$compositor;
$db->update_list("{$prefix}_product_dir", $_POST, $condition, '|compositor');
}


$value=$root."/mip/".$_POST['prefix'].$_POST['route'];
$value=array($value);
$success=mip_save($value);









       $message = $cn_title."已经添加成功,正在返回产品目录列表!";
	   if($success>0) $message = $message."并成功推送了".$success."条。";
				$jumpurl = 'product_dir.php?act=list'; // 成功后跳转回
			} else {
				$message = $upload->getErrorMsg();
			}
		}
		// 跳转


if($did>0){
$re10s = $db->query("select * from {$prefix}_extend");
while($re10r = $db->getarray($re10s)) {
 if($re10r['applyto']){
  $applyto=explode(",",$re10r['applyto']);
   if(in_array($did, $applyto)){
     $newapp=$re10r['applyto'].",".$id;
     mysql_query("UPDATE {$prefix}_extend SET applyto = '".$newapp."' where id=".$re10r['id']);
   }
 }
}
}
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;

	case 'edit':

		// - 安全检查、变量设置

		$id   = f_int($_GET['id']);
		setcookie('showid', $id, 0, '/');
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
		$re1s = $db->query("select * from {$prefix}_product_dir where id = '$id'");
		$re1r = $db->getarray($re1s);
		$re1r['timed'] = date("Y-m-d",$re1r[time]);
		$re1r['timet'] = date("H:i:s",$re1r[time]);
		$re1r['pagesize']=empty($re1r['pagesize'])?$setup['pagesize']:$re1r['pagesize'];
		
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组
		
		// - 输出目录列表
		$smarty->assign('product_dir_top', TREE::get_tree_option($prodir,0,0,$re1r['did']));
		$smarty->assign('product_dir_addons', TREE::get_tree_option($prodir,0,1,$re1r['addons']));


$csvparm=$re1r['csvparm'];
if($csvparm) $csvparm=explode(",",$csvparm);
$q=csvfun();
foreach ($q as $key => $value) {
$q[$key]['allow']=0;
if (in_array($value['name'], $csvparm)) $q[$key]['allow']=1;
}
$smarty->assign('csvtitle', $q); // 定义显示数组





		break;

	case 'editsave':


		// - 安全检查、变量设置
		$id       = f_int($_POST['id']);
		$cn_title = $_POST['cn_title']; // 简体标题
		$tk_title = $_POST['tk_title']; // 繁体标题
		$en_title = $_POST['en_title']; // 英文标题
		$jumpurl = 'product_dir.php?act=create'; // 跳转链接，默认返回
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

				// - 设定参数
				$condition    = 'id='.$id; // 条件
//				$_POST['pic'] = $uploadList['pic'];
//				$_POST['smpic'] = $uploadList['smpic'];
//				$_POST['phonepic'] = $uploadList['phonepic'];
//				// - 处理图片
//				$re1s = $db->query("select pic,smpic,phonepic,route,prefix from {$prefix}_product_dir where id = '$id'");
//				$re1r = $db->getarray($re1s);
//				if (!empty($_FILES['pic']['name'])) {
//					if (!empty($re1r['pic'])) {
//						@unlink("../upload/system/".$re1r['pic']);
//					}
//					$db->update_list("{$prefix}_product_dir", $_POST, $condition, '|pic');
//				}
//// - 处理图片
//				if (!empty($_FILES['smpic']['name'])) {
//					if (!empty($re1r['smpic'])) {
//						@unlink("../upload/system/".$re1r['smpic']);
//					}
//					$db->update_list("{$prefix}_product_dir", $_POST, $condition, '|smpic');
//				}
//// - 处理图片
//				if (!empty($_FILES['phonepic']['name'])) {
//					if (!empty($re1r['phonepic'])) {
//						@unlink("../upload/system/".$re1r['phonepic']);
//					}
//					$db->update_list("{$prefix}_product_dir", $_POST, $condition, '|phonepic');
//				}

				

				// - 更改除图片外的其它数据

				$condition = 'id='.$id; // 条件
				$type=$_POST['type'];
				
$_POST['route']=HELPER::getRoute($_POST['route'],$_POST['cn_title'],$_POST['en_title'],"/");

if($_POST['extend_sub']){
$con = 'did='.$id.' and type="'.$type.'"';
$db->update_list("{$prefix}_product_dir", $_POST, $con, '|extend');
}

if($_POST['pagepage_sub']){
$con = 'did='.$id.' and type="'.$type.'"';
$db->update_list("{$prefix}_product_dir", $_POST, $con, '|pagepage');
}

if($_POST['pagesize_sub']){
$con = 'did='.$id.' and type="'.$type.'"';
$db->update_list("{$prefix}_product_dir", $_POST, $con, '|pagesize');
}

if($_POST['pic_del']){
$_POST['pic']="";
}


if($_POST['smpic_del']){
$_POST['smpic']="";
}


if($_POST['phonepic_del']){
$_POST['phonepic']="";
}

$value=array();
$prechang=0;
$myurl=$re1r['prefix'].$re1r['route'];




$did = $_REQUEST['did'];
if($did>0){
$re1s = $db->query("select id,route,prefix from {$prefix}_product_dir where id='$did'");
$re1r = $db->getarray($re1s);
$re1r['route']=str_ireplace(".html","",$re1r['route']);
$re1r['route']=str_ireplace(".htm","",$re1r['route']);
$re1r['route']=str_ireplace(".shtml","",$re1r['route']);
$re1r['route']=str_ireplace(".php","",$re1r['route']);
$_POST['prefix']= $re1r['prefix'].$re1r['route']."/";
$_POST['prefix']=str_ireplace("//","/",$_POST['prefix']);
}else{
$_POST['prefix']='';
}
$pre=$_POST['prefix'].$_POST['route'];


$myurl2=$_POST['prefix'].$_POST['route'];
if($myurl!=$myurl2){
$value=$root."/mip/".$myurl2;
$value=array($value);
$prechang=1;
}




function move_cat($tarid,$pre){
global $root,$prefix,$db,$prechang,$value;
$re1s = $db->query("select id,route,prefix from {$prefix}_product_dir where id='$tarid'");
$re1r = $db->getarray($re1s);
$re1r['route']=str_ireplace(".html","",$re1r['route']);
$re1r['route']=str_ireplace(".htm","",$re1r['route']);
$re1r['route']=str_ireplace(".shtml","",$re1r['route']);
$re1r['route']=str_ireplace(".php","",$re1r['route']);
$pre= $re1r['prefix'].$re1r['route']."/";
$pre=str_ireplace("//","/",$pre);
mysql_query("UPDATE {$prefix}_product SET prefix = '".$pre."' where did=$tarid");
if($prechang){
$re0s = $db->query("select id,route,prefix from {$prefix}_product where did='$tarid'");
while($re0r = $db->getarray($re0s)){
array_push($value,$root."/mip/".$re0r['prefix'].'p-'.$re0r['route']);
}
}
$re1s = $db->query("select id,route,prefix from {$prefix}_product_dir where did='$tarid'");
while($re1r = $db->getarray($re1s)){
mysql_query("UPDATE {$prefix}_product_dir SET prefix = '".$pre."' where id=".$re1r['id']);
if($prechang) array_push($value,$root."/mip/".$pre.$re1r['route']);
 move_cat($re1r['id'],$pre);
}
}

$csvparm=$_POST['csvparm'];

if(empty($csvparm) or sizeof($csvparm)==0){
$_POST['csvparm']="";
}else{
$_POST['csvparm']=implode(",",$csvparm); 
}

$db->update_list("{$prefix}_product_dir", $_POST, $condition, '|cn_title|tk_title|en_title|url|extend|compositor|available|cn_bewrite|tk_bewrite|en_bewrite|did|route|cn_content|tk_content|en_content|cn_mob_content|tk_mob_content|en_mob_content|cn_seo_title|cn_seo_keyword|cn_seo_desc|en_seo_title|en_seo_keyword|en_seo_desc|type|pagepage|showsub|pagesize|tk_seo_title|tk_seo_keyword|tk_seo_desc|addons|password|addform|ispics|prefix|pic|smpic|phonepic|csvparm');
if($pre) move_cat($id,$pre);
$success=mip_save($value);







$message = $cn_title.'已经编辑成功,正在返回!';
	   if($success>0) $message = $message."并成功推送了".$success."条。";
				$jumpurl = 'product_dir.php'; // 成功后跳转回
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
		$re1s = $db->query("select * from {$prefix}_product_dir where id = '$id'");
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
		$displayorder  = $_POST['displayorder'];
		$didnum  = $_POST['didnum'];
		if ($operation == 'available') {
			$operationtxt = '<font color=#0066ff>显示</font>';
		} elseif ($operation == 'del') {
			$operationtxt = '<font color=#FF5B5B>删除</font>';
		}
		 elseif ($operation == 'compositor') {
$operationtxt = '<font color=#CCCC66>排序</font>';





while (list ($key, $val) = each ($displayorder)){
$db->update("update {$prefix}_product_dir set compositor='".$val."' where id='$key'");
}

$affected=array();
while (list ($key, $val) = each ($didnum)){
$db->update("update {$prefix}_product_dir set did='".$val."' where id='$key'");
 if(mysql_affected_rows()>0){
  if($val){
   $db->update("update {$prefix}_product_dir a,(SELECT CONCAT(prefix,route) as route FROM {$prefix}_product_dir WHERE id=$val) b set a.prefix= REPLACE(CONCAT(REPLACE(REPLACE(REPLACE(REPLACE(b.route,'.html',''),'.htm',''),'.shtml',''),'.php',''),'/'),'//','/') where a.id='$key'");
   }else{
   $db->update("update {$prefix}_product_dir set prefix='' where id='$key'");
   }
   $affected[]=$key;
 }
}





if(is_array($affected) && sizeof($affected)>0){

$re1s = $db->query("select id,did,cn_title,compositor,available,type from {$prefix}_product_dir order by compositor asc,id asc");
$prodir=array();
while($re1r = $db->getarray($re1s)) {
 $prodir[]=array('id'=>$re1r['id'], 'parent'=>$re1r['did'], 'name' => $re1r['cn_title'],'compositor'=> $re1r['compositor'],'available'=> $re1r['available'],'type'=> $re1r['type']);
}




foreach($affected as $key => $value){
 $tree=TREE::parseTree($prodir,$value);
 if(is_array($tree) && sizeof($tree)>0){
  updatae_route($tree);
 }
}



}






$message.= '已经'.$operationtxt.'操作成功..<br>';
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', 'product_dir.php?act=list'); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();			
}
		

		if (empty($moderate)) {
			$smarty->assign('message', '您没有选择任选项,请返回重新选择!'); // 跳转消息
			$smarty->assign('jumpurl', 'product_dir.php'); // 跳转url
			$smarty->assign('jumptime', 2); // 跳转时间
			$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
			exit();
		}
		foreach ($moderate as $val) {
			$moderatelist = $moderatelist.$val.',';
			$re1s         = $db->query("select * from {$prefix}_product_dir where id = '$val'");
			$re1r         = $db->getarray($re1s);
			$message     .= '确认要'.$operationtxt.$re1r['cn_title'].'吗..<br>';
		}
		$moderatelist = substr($moderatelist, 0, -1);

		$action  = 'product_dir.php?act=group&operation='.$operation.'&moderatelist='.$moderatelist.'&url='.$url;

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
				$re1s = $db->query("select * from {$prefix}_product_dir where id = '$val'");
				$re1r = $db->getarray($re1s);
				if ($re1r['available'] == 0) {
					$db->update("update {$prefix}_product_dir set available=1 where id='$val'");
				} else {
					$db->update("update {$prefix}_product_dir set available=0 where id='$val'");
				}
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
		} elseif ($operation == 'del') { // 选择删除操作
			$operationtxt = '<font color=#FF5B5B>删除</font>';
			foreach ($moderate as $val) {			

$did =TREE::getMenuTree($prodir,$val);
$did = $val.(empty($did)?'':','.$did);
$re2s = $db->query("select id from {$prefix}_product where did in(".$did.")");
$re2r = $db->getarray($re2s);
if ($re2r) {
		$smarty->assign('message', '该类或子类下，存在文章，删除失败；请先清空该类下的文章'); // 跳转消息
		$smarty->assign('jumpurl', $_SERVER['HTTP_REFERER']); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();
}
				$re1s = $db->query("select * from {$prefix}_product_dir where id = '$val'");
				$re1r = $db->getarray($re1s);
				// 删除图片操作
				if (!empty($re1r['pic'])) {
					@unlink("../upload/system/".$re1r['pic']);
				}
				// 删除目录下面产品
				$db->del("delete from {$prefix}_product where did='$val'");
				// 删除
				$db->del("delete from {$prefix}_product_dir where id='$val'");
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';


			}
		}

		// 跳转
		$jumpurl = 'product_dir.php'; // 跳转回路径
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;

	case 'delconfirm':

		$id      = f_int($_GET['id']);
		$url     = $_GET['url'];

$did =TREE::getMenuTree($prodir,$id);
$did = $id.(empty($did)?'':','.$did);
$re2s = $db->query("select id from {$prefix}_product where did in(".$did.")");
$re2r = $db->getarray($re2s);
if ($re2r) {
		$smarty->assign('message', '该类或子类下，存在文章，删除失败；请先清空该类下的文章'); // 跳转消息
		$smarty->assign('jumpurl', $_SERVER['HTTP_REFERER']); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();
}



		$re1s    = $db->query("select * from {$prefix}_product_dir where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$action  = 'product_dir.php?act=del&id='.$id.'&page='.$page.'&url='.$url;
		$message = '确认要删除'.$re1r['cn_title'].'吗';

		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();

		break;

	case 'del':

		// 提交示例product_dir.php?act=del&id=5
		$id      = f_int($_GET['id']);
		
$did =TREE::getMenuTree($prodir,$id);
$did = $id.(empty($did)?'':','.$did);
$re2s = $db->query("select id from {$prefix}_product where did in(".$did.")");
$re2r = $db->getarray($re2s);
if ($re2r) {
		$smarty->assign('message', '该类或子类下，存在文章，删除失败；请先清空该类下的文章'); // 跳转消息
		$smarty->assign('jumpurl', $_SERVER['HTTP_REFERER']); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();
}
		$re1s    = $db->query("select * from {$prefix}_product_dir where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$message = $re1r['cn_title'].'已经被删除,正在返回!';
		$jumpurl = 'product_dir.php';
		// 删除图片操作
		if (!empty($re1r['pic'])) {
			@unlink("../upload/system/".$re1r['pic']);
		}
		// 删除目录下面产品
		$db->del("delete from {$prefix}_product where did='$id'");
		// 删除
		$db->del("delete from {$prefix}_product_dir where id='$id'");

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
 * 调用产品目录文件
 +-------------------------------------------------------------------
 */
// 程序结束时间
$smarty->assign('ptime', ptime($time_start));
$smarty->assign('act', $act);
$smarty->display('skins/'.$b_skins.'/zt_product_dir.html');
?>