<?php
/**
 * 后台配置程序
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-05-22
 */
//error_reporting(0);
set_time_limit(0);
header("Content-Type: text/html; charset=UTF-8");
ini_set('date.timezone','Asia/Shanghai');
//error_reporting(E_ERROR);
require_once('purview.php'); // 后台安全权限文件
require_once('../include/function.php'); // 调用函数库
require_once('../include/referer.php'); // 调用函数库
require_once('page.system.php'); // 调用分页类
require_once('../include/uploadfile.class.php'); // 调用上传类
$re1s = $db->query("select id,did,cn_title,compositor,available,type from {$prefix}_product_dir order by compositor asc,id asc");
$prodir=array();
while($re1r = $db->getarray($re1s)) {
 $prodir[]=array('id'=>$re1r['id'], 'parent'=>$re1r['did'], 'name' => $re1r['cn_title'],'compositor'=> $re1r['compositor'],'available'=> $re1r['available'],'type'=> $re1r['type']);
}
$smarty->assign('product_dir_top', TREE::get_tree_option($prodir,0,0,$re1r['id']));


require_once(dirname(__FILE__).'/../lanewechat/lanewechat.php'); // 调用上传类

if(file_exists(dirname(__FILE__).'/cachegrou.php')) require_once(dirname(__FILE__).'/cachegrou.php'); // 调用上s传类
require_once(dirname(__FILE__).'/../include/qqface.php'); // 调用上s传类







define("PAYDIR",$root."/wxpay/payment");

function mistake($res){
if($res['errcode']=='0'){
return '已经操作成功，正在返回...';
}else{
return '操作出错，错误代码：'.$res['errcode'].'，错误信息：'.$res['errmsg'];
}
}


    
	


function downloadpic($url){
global $str;
$imgPath="/upload/attached";
$milliSecond=md5($url);
if(empty($url)) return;
if(!strstr($url,"http://")) return;
if(strstr($url,"http://mmbiz.qpic.cn/")) return;
if(strstr($url,"http://".$_SERVER['HTTP_HOST']."/")) return;
$get_file = @file_get_contents($url);
if($get_file){
$path_parts = pathinfo($url);
$ext=$path_parts['extension'];
$rndFileName = $imgPath."/".$milliSecond.".".$ext;

if(file_exists($_SERVER['DOCUMENT_ROOT'].$rndFileName)){
$str=str_replace($url,$rndFileName,$str);
}else{
$fp = @fopen($_SERVER['DOCUMENT_ROOT'].$rndFileName,"w");
@fwrite($fp,$get_file);
@fclose($fp);
$str=str_replace($url,$rndFileName,$str);
}
}
}


function getRelativePath($path1, $path2){  
    $arr1 = explode('/', $path1);  
    $arr2 = explode('/', $path2);  
  
    // 获取相同路径的部分  
    $intersection = array_intersect_assoc($arr1, $arr2);  
  
    $depth = 0;  
  
    for($i=0,$len=count($intersection); $i<$len; $i++){  
        if(!isset($intersection[$i])){  
            $depth = $i;  
            break;  
        }  
    }  
  
    // 将path2的/ 转为 ../，path1获取后面的部分，然后合拼  
    $tmp = array_merge(array_fill(0, count($arr2)-$depth-1, '..'), array_slice($arr1, $depth));  
  
    $relativePath = implode('/', $tmp);  
  
    return $relativePath;  
}
	
function printf_info($data)
{
    foreach($data as $key=>$value){
        echo "<font color='#f00;'>$key</font> : $value <br/>";
    }
}

function ctlr($id,$type,$tid){
global $db,$prefix;

//$_POST['id']=$id;
$_POST['type']=$type;
$_POST['tid']=$tid;
$_POST['time']=time();

if(empty($id)){
$db->insert_list("{$prefix}_weixin_onclick", $_POST, '|type|tid|time|ctrler');
}else{


$condition    = 'id='.$id; // 条件
$db->update_list("{$prefix}_weixin_onclick", $_POST, $condition, '|type|tid|time|ctrler');



}


}

$smarty->assign('group', $group);


function unicode2utf8($str){ if(!$str) return $str; $decode = json_decode($str); if($decode) return $decode; $str = '["' . $str . '"]'; $decode = json_decode($str); if(count($decode) == 1){ return $decode[0]; } return $str; }



$root="http://".$_SERVER['SERVER_NAME'];
$smarty->assign('root', $root);
if(!$openwx){
$smarty->assign('error', 1); // 跳转时间
$smarty->display('weixin/skins/cover.html');
exit();
}

/**
 +-------------------------------------------------------------------
 * 主体处理程序 $act
 +-------------------------------------------------------------------
 * setup  常用配置
 +-------------------------------------------------------------------
 */
$act = empty($_GET['act']) ? 'list' : $_GET['act'];
$model = empty($_GET['model']) ? 'cover' : $_GET['model'];
$smarty->assign('ptime', ptime($time_start));
$smarty->assign('act', $act);
$smarty->assign('model', $model);

		$cn   = $_POST['tj']==1 ? $_POST['cn'] : $_SESSION['cn'];
		$tk   = $_POST['tj']==1 ? $_POST['tk'] : $_SESSION['tk'];
		$en   = $_POST['tj']==1 ? $_POST['en'] : $_SESSION['en'];
		$smarty->assign('cn', $cn); // 简
		$smarty->assign('tk', $tk); // 繁
		$smarty->assign('en', $en); // 英
		$smarty->assign('admin', $admin);

$atitle=array("setup"=>"绑定设置");
$smarty->assign('atitle', $atitle[$model]);

if(file_exists("weixin/".$model.".php")){
require_once("weixin/".$model.".php");
exit();
}
$smarty->display('weixin/skins/cover.html');


/**
 +-------------------------------------------------------------------
 * 调用关于我们文件
 +-------------------------------------------------------------------
 */
// 程序结束时间

?>