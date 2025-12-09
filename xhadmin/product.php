<?php
/**
 * 后台产品程序
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v4.0 2007-06-06
 */
require_once('purview.php'); // 后台安全权限文件
require_once('../include/function.php'); // 调用函数库
require_once('page.system.php'); // 调用分页类
require_once('../include/uploadfile.class.php'); // 调用上传类
require_once('../include/tosmall.php');
function delat($str){
if(substr($str,-3) =="@@@"){
 return substr($str,0,strlen($str)-3);
 }else{
 return $str;
 }
}

function export_csv($filename,$data)   
    {   
        header("Content-type:text/csv");   
        header("Content-Disposition:attachment;filename=".$filename);   
        header('Cache-Control:must-revalidate,post-check=0,pre-check=0');   
        header('Expires:0');   
        header('Pragma:public');   
        echo $data;   
}  

/**
 +-------------------------------------------------------------------
 * 主体处理程序 $act
 +-------------------------------------------------------------------
 * list  数据列表
 * view  详细资料
 * create  创建产品
 * createsave  创建产品提交
 * edit  编辑列表
 * editsave  编辑产品提交
 * groupconfirm 批量处理确认
 * group 批量处理
 * delconfirm 确认删除
 * del 正式删除
 +-------------------------------------------------------------------
 */



$re1s = $db->query("select id,did,cn_title,compositor,available,type from {$prefix}_product_dir order by compositor asc,id asc");
$prodir=array();
while($re1r = $db->getarray($re1s)) {
 $prodir[]=array('id'=>$re1r['id'], 'parent'=>$re1r['did'], 'name' => $re1r['cn_title'],'compositor'=> $re1r['compositor'],'available'=> $re1r['available'],'type'=> $re1r['type']);
}


$act = empty($_GET['act']) ? 'list' : $_GET['act'];


$re1s = $db->query("select * from {$prefix}_moo_form where display=1  order by addtime asc");
while($re1r = $db->getarray($re1s)) {
$form_list[] = smarrayall($re1r);
}
$smarty->assign('form_list', $form_list);





function extend_more($obj){
global $prefix,$db,$smarty;
		$re1s = $db->query("select * from {$prefix}_extend  order by compositor asc,id asc");
		while($re1r = $db->getarray($re1s)) {
		if($re1r['applyto']){
		$applyto=explode(",",$re1r['applyto']);
		if(in_array($obj, $applyto)) $extend_list_array[] = smarrayall($re1r);
		}
		}
		$smarty->assign('extend_list', $extend_list_array);
}
		$cn   = $_POST['tj']==1 ? $_POST['cn'] : $_SESSION['cn'];
		$tk   = $_POST['tj']==1 ? $_POST['tk'] : $_SESSION['tk'];
		$en   = $_POST['tj']==1 ? $_POST['en'] : $_SESSION['en'];
		$smarty->assign('cn', $cn); // 简
		$smarty->assign('tk', $tk); // 繁
		$smarty->assign('en', $en); // 英
switch($act) {

	case 'list':

		// - 参数设置
		$ser = $_GET['ser'];
		$perpage = empty($_GET['pe']) ? 10 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据

		if($ser == 1) {
			$did       = $_GET['did']; // 目录id
			$key       = $_GET['key']; // 字段
			$available = $_GET['available']; // 是否可用
			$stime     = $_GET['stime']; // 开始时间
			$etime     = $_GET['etime']; // 结束时间
			$ss        = $_GET['ss']; // 搜索字段
			$order     = empty($_GET['order']) ? 'time' : $_GET['order']; // 排序
			$sc        = empty($_GET['sc']) ? 'desc' : $_GET['sc']; // 排序方式




$qs=$_SERVER['QUERY_STRING'];
$qs=explode("&",$qs);
if(sizeof($qs)>0){
while (list ($keyec, $val) = each ($qs)){
if(!strstr($val,"did=")) $string=$string."&".$val;
}
}
$re2s = $db->query("select * from {$prefix}_product_dir where did=$did and available=1 and type!='info' order by compositor asc,id asc");




while($re2r = $db->getarray($re2s)) {
$re2r['u']="product.php?did=".$re2r['id'].$string;
$issub[] = smarrayall($re2r);
}
$smarty->assign('issub', $issub);



			$smarty->assign('ser', $ser);
			$smarty->assign('did', $did);
			$smarty->assign('key', $key);
			$smarty->assign('available', $available);
			$smarty->assign('ss', $ss);
			$smarty->assign('stime', $stime);
			$smarty->assign('etime', $etime);
			$smarty->assign('pe', $perpage);
			$smarty->assign('order', $order);
			$smarty->assign('sc', $sc);
			$smarty->assign('b_skins', $skins); // 当前默认模板

			if ($available == 0) {
				$avail = 'available=0 and';
			} elseif ($available == 1) {
				$avail = 'available=1 and ';
			} else {
				$avail = '';
			}

			if ($did == 0) {
				$did = '';
			} else {

			    setcookie('showid', $did, 0, '/');
				$re1s = $db->query("select * from {$prefix}_product_dir where id='$did'");
				$re1r = $db->getarray($re1s);
					$did =TREE::getMenuTree($prodir,$did);
					$did = $re1r['id'].(empty($did)?'':','.$did);
					$did = 'did in ('.$did.') and ';
					if($re1r['csvparm']) $smarty->assign('showcsv', 1);
                    
			}

//			$time1 = explode('-', $stime);
//			$time2 = explode('-', $etime);
//			$stime = @mktime( 0, 0, 0, $time1[1], $time1[2], $time1[0]);
//			$etime = @mktime( 24, 0, 0, $time2[1], $time2[2], $time2[0]);
			$stime = strtotime($stime);
			$etime = strtotime($etime) + 24*3600;

			if ($key == 'id') {
				$total = 1; // 总记录条数
			} else {
				$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_product where $avail $did (time >= $stime and time <= $etime) and $key LIKE '%$ss%'")); // 总记录条数
				$total   = $tal['total'];
			}

		} else {

			$stime   = (date("Y")-1)."-".date("m-d"); // 开始时间
			$etime   = date("Y-m-d"); // 结束时间
			$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_product order by id asc")); // 总记录条数
			$total   = $tal['total'];
			$smarty->assign('stime', $stime);
			$smarty->assign('etime', $etime);
		}

		// - 输出目录列表

$smarty->assign('product_dir_top', TREE::get_tree_option($prodir,0,0,$re1r['id']));
$smarty->assign('product_dir_bottom', TREE::get_tree_option($prodir,0,0,0,true));

		// - 输出列表
		if($ser == 1) {
			if ($key == 'id') {
				$re1s = $db->query("select * from {$prefix}_product where id='$ss'"); // sql
			} else {
				$re1s = $db->query("select * from {$prefix}_product where $avail $did (time >= $stime and time <= $etime) and $key LIKE '%".$ss."%' order by $order $sc limit $pbegin,$perpage"); // sql
			}
		} else {
			$re1s = $db->query("select * from {$prefix}_product order by compositor asc,id desc limit $pbegin,$perpage");
		}
		while($re1r = $db->getarray($re1s)) {
			$did  = $re1r['did'];
			$re2s = $db->query("select * from {$prefix}_product_dir where id='$did'");
			$re2r = $db->getarray($re2s);
			$re1r['d_title'] = $re2r['cn_title'];
			$product_list_array[] = smarrayall($re1r);
		}
		$smarty->assign('product_list', $product_list_array);

		// - 分页

		$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
		$smarty->assign('page', $fpage->show(2)); // 输出分页
		$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回

		break;

	case 'create':
		$url = $_GET['url'];
		$smarty->assign('url', $url); // 定义显示url
if($_REQUEST['did']>0){
extend_more($_REQUEST['did']);

$did=$_REQUEST['did'];
$re2s = $db->query("select id,route,prefix from {$prefix}_product_dir where id='$did'");
$re2r = $db->getarray($re2s);
$re2r['route']=str_ireplace(".html","",$re2r['route']);
$re2r['route']=str_ireplace(".htm","",$re2r['route']);
$re2r['route']=str_ireplace(".shtml","",$re2r['route']);
$re2r['route']=str_ireplace(".php","",$re2r['route']);
$_POST['prefix']= $re2r['prefix'].$re2r['route']."/";
$_POST['prefix']=str_ireplace("//","/",$_POST['prefix']);
$smarty->assign('prefix', $_POST['prefix']); // 用来控制可视化编辑




		$re2s = $db->query("select cn_title,tk_title,en_title,addform,ispics from {$prefix}_product_dir where id = ".$did);
		$re2r = $db->getarray($re2s);

		if($re2r['addform']) $re1r['showform'] = 1;
		
		$re1r['d_title'] = $re2r['cn_title'];
		$re1r['ispics'] = $re2r['ispics'];
		$re1r['did'] = $did;
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组
		
		
}


		$html = $_POST['tj']==1 ? $_POST['html'] : $_SESSION['html'];

		$smarty->assign('html', $html); // 用来控制可视化编辑器

		// - 输出目录列表
$smarty->assign('product_dir_top', TREE::get_tree_option($prodir,0,0,0,true));

		// 输出当前日期

		$smarty->assign('update', date("Y-m-d", time()));
		$smarty->assign('uptime', date("H:i:s", time()));

		break;


	case 'createsave':

		$cn_title = $_POST['cn_title']; // 简体标题
		$tk_title = $_POST['tk_title']; // 繁体标题
		$en_title = $_POST['en_title']; // 英文标题
		$jumpurl = 'product.php?act=create'; // 跳转链接，默认返回
		if (empty($cn_title) && empty($tk_title) && empty($en_title)) {
			$message = '标题不能为空';
		} else {

			// - 设定参数
			$upload = new UploadFile();
			$up = 1; // 上传状态 1 成功 0 失败
			$upload->maxSize  = -1 ; // 设置上传文件大小
			//$upload->allowExts  = array('gif', 'jpg', 'png', 'jpeg'); // 设置上传文件类型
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

				// - 参数设置
				$time    = strtotime($_POST['update'].' '.$_POST['uptime']);
				$_POST['time']        = empty($time) ? time() : $time;
				
				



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

$_POST['cn_parameter_1']=htmlspecialchars($_POST['cn_parameter_1'],ENT_QUOTES);
				
				// - 插入数据表
				$db->insert_list("{$prefix}_product", $_POST, '|did|news|newsday|hot|ontop|passed|strong|em|underline|titlecolor|cn_title|tk_title|en_title|pic|keyword|time|linkurl|cn_author|tk_author|en_author|cn_editor|tk_editor|en_editor|source|compositor|available|hits|readlevel|stars|cn_content|tk_content|en_content|cn_mob_content|tk_mob_content|en_mob_content|bigpic|cn_serial|tk_serial|en_serial|cn_specs|tk_specs|en_specs|cn_city|tk_city|en_city|price1|price2|stock|leaflets|accessories|cn_parameter_1|tk_parameter_1|en_parameter_1|cn_parameter_2|tk_parameter_2|en_parameter_2|cn_parameter_3|tk_parameter_3|en_parameter_3|cn_parameter_4|tk_parameter_4|en_parameter_4|cn_parameter_5|tk_parameter_5|en_parameter_5|cn_bewrite|tk_bewrite|en_bewrite|cn_other|tk_other|en_other|nationid|cn_seo_title|cn_seo_keyword|cn_seo_desc|en_seo_title|en_seo_keyword|en_seo_desc|tk_seo_title|tk_seo_keyword|tk_seo_desc|isform|prefix|cn_tag|tk_tag|en_tag|pic|bigpic|leaflets|accessories');
				
$_POST['route']=HELPER::getRoute($_POST['route'],$_POST['cn_title'],$_POST['en_title']);

$id=$db->getid();
$condition    = 'id='.$id; // 条件
$db->update_list("{$prefix}_product", $_POST, $condition, '|route');

$compositor=$_POST['compositor'];
if(empty($compositor)){
$compositor=10000000-$id*10;
$_POST['compositor']=$compositor;
$db->update_list("{$prefix}_product", $_POST, $condition, '|compositor');
}


$value=$root."/mip/".$_POST['prefix'].'p-'.$_POST['route'];
$value=array($value);
$success=mip_save($value);




//自增字段数据

while (list ($key, $val) = each ($_POST)){

preg_match('/extend_(.*)_(.*)/',$key,$res);
if($res){
 $re2s = $db->query("select * from {$prefix}_extend_data where did='$id' and langs='".$res[1]."' and exid=".$res[2]);
 $re2r = $db->getarray($re2s);
 if ($re2r){
 mysql_query("UPDATE {$prefix}_extend_data SET value = '".$val."' where did='$id' and langs='".$res[1]."' and exid=".$res[2]);
 }else{
 if($val) mysql_query("insert into {$prefix}_extend_data set value='".$val."' , did='$id' , langs='".$res[1]."' , exid=".$res[2]);
 }
}
}

//结束



				$message = $cn_title.'已经添加成功,正在返回产品列表!';
				if($success>0) $message = $message."并成功推送了".$success."条。";
				$jumpurl = 'product.php?act=list'; // 成功后跳转回
			} else {
				$message = $upload->getErrorMsg();
			}
		}
		// 跳转
		$jumpurl = base64_decode($_GET['url']); // 成功后跳转回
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


		$html = $_POST['tj']==1 ? $_POST['html'] : $_SESSION['html'];


		$smarty->assign('html', $html); // 用来控制可视化编辑器

		// - 输出目录列表
$smarty->assign('product_dir_top', TREE::get_tree_option($prodir,0,0,0,true));

		// - 输出编辑列表
		$re1s = $db->query("select * from {$prefix}_product where id = '$id'");
		$re1r = $db->getarray($re1s);
		extend_more($re1r['did']);
		$re1r['timed'] = date("Y-m-d",$re1r['time']);
		$re1r['timet'] = date("H:i:s",$re1r['time']);
		
		$re2s = $db->query("select cn_title,tk_title,en_title,addform,ispics from {$prefix}_product_dir where id = ".$re1r['did']);
		$re2r = $db->getarray($re2s);
		$re1r['d_title'] = $re2r['cn_title'];
		
		if($re2r['addform']) $re1r['showform'] = 1;
		
		$re1r['d_title'] = $re2r['cn_title'];
		$re1r['ispics'] = $re2r['ispics'];
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组



		break;

	case 'editsave':

		// - 安全检查、变量设置
		$id       = f_int($_POST['id']);
		$cn_title = $_POST['cn_title']; // 简体标题
		$tk_title = $_POST['tk_title']; // 繁体标题
		$en_title = $_POST['en_title']; // 英文标题
		$jumpurl = 'product.php?act=create'; // 跳转链接，默认返回
		if (empty($cn_title) && empty($tk_title) && empty($en_title)) {
			$message = '标题不能为空';
		} else {

			// - 上传文件
			$upload = new UploadFile();
			$up = 1; // 上传状态 1 成功 0 失败
			$upload->maxSize  = -1 ; // 设置上传文件大小
		//	$upload->allowExts  = array('gif','jpg','png','jpeg'); // 设置上传文件类型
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





				$time    = strtotime($_POST['update'].' '.$_POST['uptime']);

				$_POST['time']   = empty($time) ? time() : $time;
				$_POST['passed'] = empty($_POST['passed']) ? 0 : $_POST['passed'];
				$_POST['news']   = empty($_POST['news']) ? 0 : $_POST['news'];
				$_POST['hot']    = empty($_POST['hot']) ? 0 : $_POST['hot'];
				$_POST['ontop']  = empty($_POST['ontop']) ? 0 : $_POST['ontop'];
				$_POST['passed'] = empty($_POST['passed']) ? 0 : $_POST['passed'];
				$_POST['strong'] = empty($_POST['strong']) ? 0 : $_POST['strong'];
				$_POST['em']     = empty($_POST['em']) ? 0 : $_POST['em'];
				$_POST['underline'] = empty($_POST['underline']) ? 0 : $_POST['underline'];
$_POST['route']=HELPER::getRoute($_POST['route'],$_POST['cn_title'],$_POST['en_title']);
				// - 编辑数据

if($_POST['pic_del']){
$_POST['pic']="";
}
if($_POST['bigpic_del']){
$_POST['bigpic']="";
}
if($_POST['leaflets_del']){
$_POST['leaflets']="";
}

if($_POST['accessories_del']){
$_POST['accessories']="";
}



$myurl=$re1r['prefix']."p-".$re1r['route'];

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


$myurl2=$_POST['prefix'].'p-'.$_POST['route'];
if($myurl!=$myurl2){
$value=$root."/mip/".$myurl2;
$value=array($value);
$success=mip_save($value);
}
$_POST['cn_parameter_1']=htmlspecialchars($_POST['cn_parameter_1'],ENT_QUOTES);

				$db->update_list("{$prefix}_product", $_POST, $condition, '|did|news|newsday|hot|ontop|passed|strong|em|underline|titlecolor|cn_title|tk_title|en_title|keyword|time|linkurl|cn_author|tk_author|en_author|cn_editor|tk_editor|en_editor|source|compositor|available|hits|readlevel|stars|cn_content|tk_content|en_content|cn_mob_content|tk_mob_content|en_mob_content|cn_serial|tk_serial|en_serial|cn_specs|tk_specs|en_specs|cn_city|tk_city|en_city|price1|price2|stock|cn_parameter_1|tk_parameter_1|en_parameter_1|cn_parameter_2|tk_parameter_2|en_parameter_2|cn_parameter_3|tk_parameter_3|en_parameter_3|cn_parameter_4|tk_parameter_4|en_parameter_4|cn_parameter_5|tk_parameter_5|en_parameter_5|cn_bewrite|tk_bewrite|en_bewrite|cn_other|tk_other|en_other|route|nationid|cn_seo_title|cn_seo_keyword|cn_seo_desc|en_seo_title|en_seo_keyword|en_seo_desc|tk_seo_title|tk_seo_keyword|tk_seo_desc|isform|prefix|cn_tag|tk_tag|en_tag|pic|bigpic|leaflets|accessories');
				

				



				
				
//自增字段数据

while (list ($key, $val) = each ($_POST)){

preg_match('/extend_(.*)_(.*)/',$key,$res);
if($res){
 $re2s = $db->query("select * from {$prefix}_extend_data where did='$id' and langs='".$res[1]."' and exid=".$res[2]);
 $re2r = $db->getarray($re2s);
 if ($re2r){
 mysql_query("UPDATE {$prefix}_extend_data SET value = '".$val."' where did='$id' and langs='".$res[1]."' and exid=".$res[2]);
 }else{
 if($val) mysql_query("insert into {$prefix}_extend_data set value='".$val."' , did='$id' , langs='".$res[1]."' , exid=".$res[2]);
 }
}
}

//结束		
				
				$message = $cn_title.'已经编辑成功,正在返回!';
				if($success>0) $message = $message."并成功推送了".$success."条。";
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
		$re1s = $db->query("select * from {$prefix}_product where id = '$id'");
		$re1r = $db->getarray($re1s);
		$re1r['time'] = date("Y-m-d H:s" ,$re1r['time']);
		$re2s = $db->query("select * from {$prefix}_product_dir where id='{$re1r['did']}'");
		$re2r = $db->getarray($re2s);
		$re1r['d_cn_title'] = $re2r['cn_title'];
		$re1r['d_tk_title'] = $re2r['tk_title'];
		$re1r['d_en_title'] = $re2r['en_title'];

		$viewlist = smarrayall($re1r);
		$smarty->assign('view', $viewlist); // 定义显示数组

		break;

	case 'groupconfirm':

		// - 设定参数
		$url       = $_GET['url'];
		$operation = $_POST['operation'];
		$moderate  = $_POST['moderate'];
		$did       = $_POST['did'];

if ($operation == 'compositor') {
$compositor=$_POST['compositor'];
while (list ($key, $val) = each ($compositor)){
$db->update("update {$prefix}_product set compositor='$val' where id='$key'");
}
			$smarty->assign('message', '重新排序成功，正在返回'); // 跳转消息
			$smarty->assign('jumpurl', base64_decode($_GET['url'])); // 跳转url
			$smarty->assign('jumptime', 2); // 跳转时间
			$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
			exit();
}

		if ($operation == 'available') {
			$operationtxt = '<font color=#0066ff>显示</font>';
		} elseif ($operation == 'del') {
			$operationtxt = '<font color=#FF5B5B>删除</font>';
		} elseif ($operation == 'passed') {
			$operationtxt = '<font color=#006600>审核</font>';
		}elseif ($operation == 'hot') {
			$operationtxt = '<font color=#006600>热门</font>';
		}elseif ($operation == 'news') {
			$operationtxt = '<font color=#006600>最新</font>';
		}elseif ($operation == 'ontop') {
			$operationtxt = '<font color=#006600>置顶</font>';
		} elseif ($operation == 'move') {
			$operationtxt = '<font color=#000000>批移</font>';
		} elseif ($operation == 'compositor') {
			$operationtxt = '<font color=#000000>排序</font>';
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
			$re1s         = $db->query("select cn_title from {$prefix}_product where id = '$val'");
			$re1r         = $db->getarray($re1s);
			$message     .= '确认要'.$operationtxt.$re1r['cn_title'].'吗..<br>';
		}
		$moderatelist = substr($moderatelist, 0, -1);

		$action  = 'product.php?act=group&operation='.$operation.'&moderatelist='.$moderatelist.'&did='.$did.'&url='.$url;

		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();

		break;

	case 'group':

		// - 设定参数
		$operation    = $_GET['operation'];
		$moderatelist = $_GET['moderatelist'];
		$did          = $_GET['did'];
		$moderate     = explode(",", $moderatelist);

		// - 操作
		if ($operation == 'available') { // 选择可用操作
			$operationtxt = '<font color=#0066ff>显示</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select available,cn_title from {$prefix}_product where id = '$val'");
				$re1r = $db->getarray($re1s);
				if ($re1r['available'] == 0) {
					$db->update("update {$prefix}_product set available=1 where id='$val'");
				} else {
					$db->update("update {$prefix}_product set available=0 where id='$val'");
				}
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
		} elseif ($operation == 'del') { // 选择删除操作
			$operationtxt = '<font color=#FF5B5B>删除</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select cn_title from {$prefix}_product where id = '$val'");
				$re1r = $db->getarray($re1s);
				// 删除图片文件操作
				if (!empty($re1r['pic'])) {
					@unlink("../upload/system/".$re1r['pic']);
				}
				if (!empty($re1r['bigpic'])) {
					@unlink("../upload/system/".$re1r['bigpic']);
				}
				if (!empty($re1r['leaflets'])) {
					@unlink("../upload/system/".$re1r['leaflets']);
				}
				if (!empty($re1r['accessories'])) {
					@unlink("../upload/system/".$re1r['accessories']);
				}

				// 删除操作
				$db->del("delete from {$prefix}_product where id='$val'");
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
		} elseif ($operation == 'passed') { // 选择审核操作
			$operationtxt = '<font color=#006600>审核</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select passed,cn_title from {$prefix}_product where id = '$val'");
				$re1r = $db->getarray($re1s);
				if ($re1r['passed'] == 0) {
					$db->update("update {$prefix}_product set passed=1 where id='$val'");
				} else {
					$db->update("update {$prefix}_product set passed=0 where id='$val'");
				}
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
		}elseif ($operation == 'hot') { // 选择审核操作
			$operationtxt = '<font color=#006600>热门</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select hot,cn_title from {$prefix}_product where id = '$val'");
				$re1r = $db->getarray($re1s);
				if ($re1r['hot'] == 0) {
					$db->update("update {$prefix}_product set hot=1 where id='$val'");
				} else {
					$db->update("update {$prefix}_product set hot=0 where id='$val'");
				}
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
			}elseif ($operation == 'news') { // 选择审核操作
			$operationtxt = '<font color=#006600>最新</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select news,cn_title from {$prefix}_product where id = '$val'");
				$re1r = $db->getarray($re1s);
				if ($re1r['news'] == 0) {
					$db->update("update {$prefix}_product set news=1 where id='$val'");
				} else {
					$db->update("update {$prefix}_product set news=0 where id='$val'");
				}
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
			}elseif ($operation == 'ontop') { // 选择审核操作
			$operationtxt = '<font color=#006600>置顶</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select ontop,cn_title from {$prefix}_product where id = '$val'");
				$re1r = $db->getarray($re1s);
				if ($re1r['ontop'] == 0) {
					$db->update("update {$prefix}_product set ontop=1 where id='$val'");
				} else {
					$db->update("update {$prefix}_product set ontop=0 where id='$val'");
				}
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
			
			
			
			
		
		
		
		
			
			
		} elseif ($operation == 'move') { // 批量移动到目录
			$operationtxt = '<font color=#000000>批移</font>';
			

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
$value=array($value);
			foreach ($moderate as $val) {
				$re1s = $db->query("select cn_title,route from {$prefix}_product where id = '$val'");
				$re1r = $db->getarray($re1s);
                array_push($value,$root."/mip/".$_POST['prefix'].'p-'.$re1r['route']);
				$db->update("update {$prefix}_product set did='$did',prefix='".$_POST['prefix']."' where id='$val'");
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
		}
$success=mip_save($value);
if($success>0) $message = $message."并成功推送了".$success."条。";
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
		$re1s    = $db->query("select * from {$prefix}_product where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$action  = 'product.php?act=del&id='.$id.'&page='.$page.'&url='.$url;
		$message = '确认要删除'.$re1r['cn_title'].'吗';

		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();

		break;

	case 'del':

		// 提交示例product.php?act=del&id=5
		$id      = f_int($_GET['id']);
		$re1s    = $db->query("select * from {$prefix}_product where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$message = $re1r['cn_title'].'已经被删除,正在返回!';
		$jumpurl = base64_decode($_GET['url']);
		// 删除图片操作
		if (!empty($re1r['pic'])) {
			@unlink("../upload/system/".$re1r['pic']);
		}
		if (!empty($re1r['bigpic'])) {
			@unlink("../upload/system/".$re1r['bigpic']);
		}
		if (!empty($re1r['leaflets'])) {
			@unlink("../upload/system/".$re1r['leaflets']);
		}
		if (!empty($re1r['accessories'])) {
			@unlink("../upload/system/".$re1r['accessories']);
		}
		// 删除操作
		$db->del("delete from {$prefix}_product where id='$id'");

		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;
		
case 'delpic':
$pic=$_GET['pic'];
//unlink("../upload/system/$pic");
echo "Success";
exit;
break;




case 'reorder':
$ids=$_GET['ids'];
$displayorder=$_GET['displayorder'];
$ids=explode(",",$ids);
$displayorder=explode(",",$displayorder);
$array_ab=array_combine($ids,$displayorder);
while (list ($key, $val) = each ($array_ab)){
$db->update("update {$prefix}_product set compositor='$val' where id='$key'");
}

echo "重置排序成功。";
exit;
break;





case 'createcsv':
$did=$_GET['did'];
$re3s = $db->query("select * from {$prefix}_product_dir where id=$did");
$re3r = $db->getarray($re3s);



$csvparm=$re3r['csvparm'];
if($csvparm) $csvparm=explode(",",$csvparm);

$q=csvfun();
$x=0;
unset($b);
foreach ($q as $key => $value) {
if (in_array($value['name'], $csvparm)){
$b[$x]['name']=$value['name'];
$b[$x]['title']=$value['title'];
$b[$x]['msg']=$value['msg'];
$b[$x]['mutilanguage']=$value['mutilanguage'];
$x++;
}
}



$str='';
foreach($b as $key=>$value)
{
if($value['msg']){
 $msg=$value['msg'];
}else{
 $msg="";
}
if($value['mutilanguage']){
if($setup['cn']) $str.="\"".$value['title']."[{$setup['cn_lang']}]"."\n".$msg."\",";
if($setup['tk']) $str.="\"".$value['title']."[{$setup['tk_lang']}]"."\n".$msg."\",";
if($setup['en']) $str.="\"".$value['title']."[{$setup['en_lang']}]"."\n".$msg."\",";
}else{
$str.="\"".$value['title']."\n".$msg."\",";
}
}





$re1s= $db->query("select * from {$prefix}_extend where FIND_IN_SET('".$did."',applyto) order by compositor asc");
while($re1r = $db->getarray($re1s)) {
if($setup['cn']){
if($re1r['cn_option'] and $re1r['typeof']=='option'){
$re1r['cn_option']=str_replace(",","/",$re1r['cn_option']);
$addon="[可填写：".$re1r['cn_option']."中的其中一值]";
}else{
$addon='';
}
$addon=" [{$setup['cn_lang']}]".$addon;
$str =$str.$re1r['cn_value'].$addon.",";
}
if($setup['tk']){
if($re1r['tk_option'] and $re1r['typeof']=='option'){
$re1r['tk_option']=str_replace(",","/",$re1r['tk_option']);
$addon="[可填写：".$re1r['tk_option']."中的其中一值]";
}else{
$addon='';
}
$addon=" [{$setup['tk_lang']}]".$addon;
$str =$str.$re1r['tk_value'].$addon.",";
}

if($setup['en']){
if($re1r['en_option'] and $re1r['typeof']=='option'){
$re1r['en_option']=str_replace(",","/",$re1r['en_option']);
$addon="[可填写：".$re1r['en_option']."中的其中一值]";
}else{
$addon='';
}
$addon=" [{$setup['en_lang']}]".$addon;
$str =$str.$re1r['en_value'].$addon.",";
}
}
$str=rtrim($str, ',');
$re3r['cn_title']=str_replace(" ","",$re3r['cn_title']);
$filename = $re3r['cn_title']."-".date("Y-m-d").'.csv'; //设置文件名   
export_csv($filename,$str); //导出   
exit();
break;








case 'savecsv':
if(empty($_FILES['csvfile']['tmp_name'])){
$smarty->assign('message', "请上传.csv文件"); // 跳转消息
$smarty->assign('jumpurl', $_SERVER['HTTP_REFERER']); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
}


$did=$_POST['did'];
$re3s = $db->query("select * from {$prefix}_product_dir where id=$did");
$re3r = $db->getarray($re3s);
$csvparm=$re3r['csvparm'];
$prefixed=$re3r['prefix'].$re3r['route'];
if($csvparm) $csvparm=explode(",",$csvparm);
$q=csvfun();
$x=0;
unset($b);
foreach ($q as $key => $value) {
if (in_array($value['name'], $csvparm)){
if($value['mutilanguage']){
 if($setup['cn']){
  $b[$x]['name']="cn_".$value['name'];
  $b[$x]['title']=$value['title'];
  $b[$x]['msg']=$value['msg'];
  $b[$x]['mutilanguage']=$value['mutilanguage'];
  $b[$x]['force-int']=$value['force-int'];
  $b[$x]['timeformat']=$value['timeformat'];
  $x++;
 }
 if($setup['tk']){
  $b[$x]['name']="tk_".$value['name'];
  $b[$x]['title']=$value['title'];
  $b[$x]['msg']=$value['msg'];
  $b[$x]['mutilanguage']=$value['mutilanguage'];
  $b[$x]['force-int']=$value['force-int'];
  $b[$x]['timeformat']=$value['timeformat'];
  $x++;
 }
 if($setup['en']){
  $b[$x]['name']="en_".$value['name'];
  $b[$x]['title']=$value['title'];
  $b[$x]['msg']=$value['msg'];
  $b[$x]['mutilanguage']=$value['mutilanguage'];
  $b[$x]['force-int']=$value['force-int'];
  $b[$x]['timeformat']=$value['timeformat'];
  $x++;
 }
}else{
  $b[$x]['name']=$value['name'];
  $b[$x]['title']=$value['title'];
  $b[$x]['msg']=$value['msg'];
  $b[$x]['mutilanguage']=$value['mutilanguage'];
  $b[$x]['force-int']=$value['force-int'];
  $b[$x]['timeformat']=$value['timeformat'];
  $x++;
}
}
}





function makstr($s="",$force_zero=0){
global $b,$setup;
static $c=0;
if($force_zero==1){
$c=0;
return;
}
if($b[$c]['force-int']){
 if($s==="0"){
  $s=0;
 }else{
  $s=1;
 }
}
if($b[$c]['timeformat']){
 $s=empty($s)?time():strtotime($s);
}
$p=$p." {$b[$c]['name']}='{$s}',";
$c++;
return $p;
}

$re10s= $db->query("select * from {$prefix}_extend where FIND_IN_SET('".$did."',applyto) order by compositor  asc");
$e=0;
while($re10r = $db->getarray($re10s)) {
if($setup['cn']){
$extend[$e]=array("lang"=>"cn","exid"=>$re10r['id']);
$e++;
}
if($setup['tk']){
$extend[$e]=array("lang"=>"tk","exid"=>$re10r['id']);
$e++;
}
if($setup['en']){
$extend[$e]=array("lang"=>"en","exid"=>$re10r['id']);
$e++;
}
}




$fp = fopen($_FILES['csvfile']['tmp_name'], 'r') or die("can't open file"); 
$x=0;
$sql="";

while($csv_line = fgetcsv($fp)){
if($x>0){


if(!get_magic_quotes_gpc()) $csv_line= array_map('addslashes', $csv_line);

    for($i=0, $j=count($csv_line); $i<$j; $i++){

	 if($i<sizeof($b)){
	   	  $sql=$sql.makstr($csv_line[$i]);
		  
		  if($i==sizeof($b)-1){
		  echo "insert into {$prefix}_product set ".$sql." did='".$did."'";
		   mysql_query("insert into {$prefix}_product set ".$sql." did='".$did."'");
           $id=$db->getid();
		   $compositor=10000000-$id*10;
		   $route=HELPER::getRoute("","","");
		   echo "UPDATE {$prefix}_product SET passed=1,hot=0,news=0,available=1,time='".time()."',prefix='".$prefixed."', route='".$route."', compositor = '".$compositor."' where id='$id'";
           mysql_query("UPDATE {$prefix}_product SET passed=1,hot=0,news=0,available=1,time='".time()."',prefix='".$prefixed."', route='".$route."', compositor = '".$compositor."' where id='$id'");
		   $sql='';
		   makstr("",1);
		  }
	 }else{
    	mysql_query("insert into {$prefix}_extend_data SET did=$id,langs='".$extend[$i-sizeof($b)]['lang']."',exid='".$extend[$i-sizeof($b)]['exid']."',value='".$csv_line[$i]."'");
	 }

    }
}
$x++;
}  
$x=$x-1;

$smarty->assign('message', "成功添加了：$x 个信息"); // 跳转消息
$smarty->assign('jumpurl', $_SERVER['HTTP_REFERER']); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();

break;







}

/**
 +-------------------------------------------------------------------
 * 调用产品文件
 +-------------------------------------------------------------------
 */
// 程序结束时间
$smarty->assign('ptime', ptime($time_start));
$smarty->assign('act', $act);
$smarty->display('skins/'.$b_skins.'/zt_product.html');
?>