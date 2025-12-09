<?php
session_start();
ob_start(); //打开缓冲区
/**
 * 前台产品页面主文件
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)val
 * @author 梨子 http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v4.0 2007-06-10
 */
header("Content-Type: text/html; charset=UTF-8");
define("MIP",true);
require_once('../include/config.php');             // 调用配置文件
require_once('../include/db_mysql.php');           // 调用数据库类

require_once('../include/smarty_con.php');         // 调用smarty文件
require_once('../include/function.php');           // 调用基本函数库
require_once('../include/common.inc.php');         // 调用公共配置文件

require_once('../include/page.class.php');         // 调用分页类

require_once('../include/include_default.php');    // 调用默认固定标签
require_once('../include/include_top.php');        // 调用头部标签

//require_once('../include/include_about.php');      // 调用关于我们标签
require_once('../include/include_ad.php');         // 调用广告标签
//require_once('../include/include_article.php');    // 调用文章标签
//require_once('../include/include_case.php');       // 调用项目标签
//require_once('../include/include_contact.php');    // 调用联系我们标签
//require_once('../include/include_down.php');       // 调用下载标签
require_once('../include/include_link.php');       // 调用友情链接标签
//require_once('../include/include_news.php');       // 调用新闻标签
//require_once('../include/include_person.php');     // 调用诚聘英才标签
require_once('../include/include_product.php');    // 调用产品标签
//require_once('../include/include_resource.php');   // 调用资源标签
//require_once('../include/include_service.php');    // 调用客户服务标签
//require_once('../include/include_vote.php');       // 调用投票标签
//require_once('../include/include_blog.php');       // 调用博客标签
require_once('php/common.php');      // 图片标签
$act = empty($_GET['act']) ? 'list' : $_GET['act'];
$smarty->assign('act', $act); // 跳转消息




$langurl=$_REQUEST['route'];
$lame=$_REQUEST['language'];
$smarty->assign('lame', $lame);
//路由设置

if($act=="page"){
$langurl="p-".$langurl;
$route = $_REQUEST['route'];
$re1s = $db->query("select * from {$prefix}_product where route='".$route."'");
$re1r = $db->getarray($re1s);
if(!$re1r){
Header("HTTP/1.1 301 Moved Permanently");
Header("Location: http://www.020jt.com");
exit();
}
$artid=$re1r['id'];


$did=$re1r['did'];
$re1s = $db->query("select * from {$prefix}_product_dir where id=$did");
$re1r = $db->getarray($re1s);
$_REQUEST['route']=$re1r['prefix'].$re1r['route'];

}



$smarty->assign('langurl', $langurl);







$route = $_REQUEST['route'];
$re1s = $db->query("select *,CONCAT(prefix,route) as route from {$prefix}_product_dir where CONCAT(prefix,route)='".$route."'");
$re1r = $db->getarray($re1s);
if(!$re1r){
Header("HTTP/1.1 301 Moved Permanently");
Header("Location: http://www.020jt.com");
exit();
}
$addons=$re1r['addons'];




$_REQUEST['thisid']=$re1r['id'];$smarty->assign('thisid', $_REQUEST['thisid']);
$_REQUEST['pid']=$re1r['did'];

//它的二级栏目
$re1s = $db->query("select *,CONCAT('".$rturl."',prefix,route) as route from {$prefix}_product_dir where  available=1 and did=".$_REQUEST['thisid']);
while($re1r = $db->getarray($re1s)) {
$re1r['title']=$re1r[$language."_title"];
$re1r['bewrite']=$re1r[$language."_bewrite"];
if($re1r['pic']){
$re1r['pic']=$root."/upload/system/".$re1r['pic'];
}else{
$re1r['pic']=$root."/upload/system/default.png";
}

if($re1r['phonepic']){
$re1r['phonepic']=$root."/upload/system/".$re1r['phonepic'];
}else{
$re1r['phonepic']=$root."/upload/system/default.png";
}


$re1r['descrition'] = makedesction($re1r[$language.'_content'],1000);
$nextcat[] = smarrayall($re1r);
}
$smarty->assign('nextcat', $nextcat);



$top=totop($_REQUEST['thisid']);


$ppid=$top['id'];


if($addons>0){
$ppid=$addons;
$re2s = $db->query("select cn_title,tk_title,en_title from {$prefix}_product_dir where id=".$addons);
$re2r = $db->getarray($re2s);
$top['addon_title']=$re2r[$language."_title"];
$top['en_addon_title']=$re2r["en_title"];
}

$smarty->assign('top', $top);



$counter=$db->getcount("select * from {$prefix}_product_dir where ".SELECTOR."!='' and available=1 and did=$ppid $selectphone order by compositor asc,id asc");
$counter=1;
if($counter>0){

$re1s = $db->query("select *,CONCAT('".$rturl."',prefix,route) as route from {$prefix}_product_dir where ".SELECTOR."!='' and available=1 and did=$ppid $selectphone order by compositor asc,id asc");
$erjinum=$db->getcount("select *,CONCAT('".$rturl."',prefix,route) as route from {$prefix}_product_dir where ".SELECTOR."!='' and available=1 and did=$ppid order by compositor asc,id asc");
$smarty->assign('erjinum', $erjinum);
while($re1r = $db->getarray($re1s)) {
$re1r['title']=$re1r[$language."_title"];
$re1r['bewrite']=$re1r[$language."_bewrite"];
$re1r['pic']=$root."/upload/system/".$re1r['pic'];
if(!empty($re1r['url'])) $re1r['route']=$re1r['url'];


$re2s = $db->query("select * from {$prefix}_product where ".SELECTOR."!='' and available=1 and passed=1 and did=".$re1r['id']." order by compositor asc,id asc");
while($re2r = $db->getarray($re2s)) {
$re2r['title']=$re2r[$language."_title"];
if(!empty($re2r['url'])){
$re2r['route']=$re2r['url'];
}else{
$re2r['route']="p-".$re2r['route'];
}
$post[] = smarrayall($re2r);
}
$re1r['post']=$post;
unset($post);




$re2s = $db->query("select *,CONCAT('".$rturl."',prefix,route) as route from {$prefix}_product_dir where ".SELECTOR."!='' and available=1 and did=".$re1r['id']." $selectphone order by compositor asc,id asc");
while($re2r = $db->getarray($re2s)) {
$re2r['title']=$re2r[$language."_title"];
$re2r['bewrite']=$re2r[$language."_bewrite"];
if($re2r['pic']) $re2r['pic']=$root."/upload/system/".$re2r['pic'];
$re2r['descrition'] = makedesction($re2r[$language.'_content'],1000);
if(!empty($re2r['url'])) $re2r['route']=$re2r['url'];
$submenu[] = smarrayall($re2r);
}

$re1r['submenu']=$submenu;
unset($submenu);



$plist[] = smarrayall($re1r);
}
}else{
$re1s = $db->query("select * from {$prefix}_product where ".SELECTOR."!='' and passed=1 and available=1 and did=$ppid order by compositor asc,id asc");
while($re1r = $db->getarray($re1s)) {
$re1r['route']=(strpos($re1r['route'], 'http://') === false)?"pa-".$re1r['route']:$re1r['route'].'" target="_blank';

$plist[] = smarrayall($re1r);
}
$smarty->assign('thisid', $artid);



}
$smarty->assign('conterplist', sizeof($plist));
$smarty->assign('plist', $plist);



$re1s = $db->query("select *,CONCAT('".$rturl."',prefix,route) as route from {$prefix}_product_dir where id='".$_REQUEST['thisid']."'");
$re1r = $db->getarray($re1s);




if($re1r['extend']){
$re1r['extend']="moudel/".$re1r['type']."/".$re1r['extend'];
}else{
$re1r['extend']="moudel/".$re1r['type']."/".$re1r['type'].".html";
}



if($re1r['pagepage']){
$re1r['pagepage']="moudel/page/".$re1r['pagepage'];
}else{
$re1r['pagepage']="moudel/page/default.html";
}





$pagesize=empty($re1r["pagesize"])?$setup['pagesize']:$re1r["pagesize"];

$re1r['title']=$re1r[$language."_title"];
$re1r['content']=$re1r[$language."_content"];
$re1r['mob_content']=$re1r[$language."_mob_content"];

//$pattern = "/\<img.*?src\=\"(.*?)\"[^>]*>/i";  
//$replacement = "<img onload='DrawImage(this,880,880)' src='$1'>"; 
//$detail=preg_replace($pattern, $replacement, stripslashes($re1r['content']));
//$re1r['content']=$detail;
			
			
if($re1r['pic']) $re1r['pic']=$root."/upload/system/".$re1r['pic'];

$re1r['addform']=$re1r[$language."_addform"];
if($re1r['addform']){
$re1r['addform']=$disk."/moudel/formsb/".$re1r['addform'].".html";
if(!file_exists($re1r['addform'])) $re1r['addform']='';
}


$re1r['seo_title']=$re1r[$language."_seo_title"];
$re1r['seo_keyword']=$re1r[$language."_seo_keyword"];
$re1r['seo_desc']=$re1r[$language."_seo_desc"];



$minfo = smarrayall($re1r);
$smarty->assign('minfo', $minfo);


$nationid=$_REQUEST['nationid'];
if($nationid>0){
$smarty->assign('nationid', $nationid);
$o=" and nationid=$nationid";
}



$n=toid($_REQUEST['thisid']);




$condition="1=1";

//首页&gt;&gt;大众健康
$keyword=$_REQUEST['keyword'];


$psort =iconv('GB2312', 'UTF-8//IGNORE',$_GET['psort']);
if($psort){
Header("Location: network.php?exid=21&language=$language&keyword=$psort"); 
}



if($keyword){
$keyword=htmlspecialchars($keyword);
$smarty->assign('keyword', $keyword);
$keywor_url_1=$_GET['keyword'];
$keywor_url_2=rawurlencode($_REQUEST['keyword']);

$keyword=mysql_real_escape_string(rawurldecode($keyword));
$condition=$_REQUEST['condition'];
$select=$_REQUEST['select'];
if(!empty($language)) $la="language=".$language."&";
if(empty($keywor_url_1)){
Header("Location: ?".$la."keyword=$keywor_url_2&condition=$condition&select=$select");
}

if(empty($select)){
$select="1=1";
}else{
$thisid=toid($_GET['select']); //得到所有下级ID
$select="did in($thisid)";
}

if(empty($condition)){
$condition="cn_title LIKE '%".$keyword."%' or en_title LIKE '%".$keyword."%' or cn_content LIKE '%".$keyword."%' or en_content LIKE '%".$keyword."%' or cn_other LIKE '%".$keyword."%' or en_other LIKE '%".$keyword."%'";
}else{
$condition="$condition LIKE '%".$keyword."%'";
}
}

$exid=$_REQUEST['exid'];
if($exid>0){
$re1s = $db->query("select did from {$prefix}_extend_data where langs='".$language."' and exid=$exid and value='".$keyword."'");
$re1r = $db->getarray($re1s);
if($re1r){
$re1r = array_unique($re1r);
$n=implode(",",$re1r);

$cct="id in($n)";
}else{ $cct="1=0";}
}else{
$cct="did in($n) and ($condition) $o";
}




		$perpage = empty($_GET['pe']) ? $pagesize : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据
		$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_product where ".SELECTOR."!='' and  passed=1 and available=1 and $cct")); // 总记录条数
		$total   = $tal['total'];

		// - 输出列表

	$re1s = $db->query("select *,CONCAT('".$rturl."',prefix,'p-',route) as route from {$prefix}_product where ".SELECTOR."!='' and  passed=1 and available=1 and $cct order by compositor asc,time desc limit $pbegin, $perpage");

	
	while($re1r = $db->getarray($re1s)) {
	    $re1r['myurl']=$re1r['route'];
		
		
		$re1r['mydownurl']=$root."/getfile.php?id=".$re1r['id'];
		
		$re1r['datetime']=date(">m/d",$re1r['time']);
		$re1r['time_y']=date("Y",$re1r['time']);
		$re1r['time_m']=date("m",$re1r['time']);
		$re1r['time_d']=date("d",$re1r['time']);
		$re1r['time']=date("Y-m-d",$re1r['time']);
if($re1r['pic']){
$re1r['pic']=$root."/upload/system/".$re1r['pic'];
}else{
$re1r['pic']=$root."/upload/system/default.png";
}

if($re1r['bigpic']){
$bigpic="upload/system/".$re1r['bigpic'];
$re1r['filesize']=filesize($bigpic);
if($re1r['filesize']) $re1r['filesize']=sprintf("%.2f", $re1r['filesize']/1024/1024)."M";

$info = pathinfo($bigpic);
$re1r['filetype']=strtoupper($info['extension']);

$a=filemtime($bigpic);
$re1r['filetime']=date("Y-m-d",$a);
}

$re1r['bigpic']=$root."/upload/system/".$re1r['bigpic'];
		
		
$re2s = $db->query("select * from {$prefix}_product_dir where id=".$re1r['did']);
$re2r = $db->getarray($re2s);
$re1r['cn_d_title']=$re2r['cn_title'];
$re1r['tk_d_title']=$re2r['tk_title'];
$re1r['en_d_title']=$re2r['en_title'];
$re1r['d_title']=$re1r[$language."_d_title"];
$re1r['title']=$re1r[$language."_title"];
$re1r['content']=$re1r[$language."_content"];
$re1r['bewrite']=$re1r[$language."_bewrite"];
$re1r['author']=$re1r[$language."_author"];

$re1r['descrition'] = makedesction($re1r[$language.'_content'],1000);
		
$re1r['title']=str_replace($keyword,"<font color='red'>$keyword</font>",$re1r['title']);
$re1r['bewrite']=str_replace($keyword,"<font color='red'>$keyword</font>",$re1r['bewrite']);
$re1r['descrition']=str_replace($keyword,"<font color='red'>$keyword</font>",$re1r['descrition']);
		
		$prolist[] = smarrayall($re1r);
	}
	$smarty->assign('prolist', $prolist);
		
		// - 分页
		$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
		$smarty->assign('page', $fpage->show(8)); // 输出分页
		$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回
		





//位置:
$pid=$_REQUEST['thisid'];
$path=deldou(exist($pid));
$list = explode(',', $path);
$list=array_reverse($list);
$title=$language."_title";
$sizeof=sizeof($list);
$smarty->assign('sizeof', $sizeof);
for($i=0;$i<sizeof($list);$i++){
$categories="product";
if($i==sizeof($list)-1) $categories="product";
 $re1s = $db->query("select *,CONCAT('".$rturl."',prefix,route) as route from {$prefix}_product_dir where id = '$list[$i]'");
 $re1r = $db->getarray($re1s);
 if(!empty($re1r['url'])) $re1r['route']=$rturl.$re1r['url'];
 $value.="&nbsp;&gt;&nbsp;<a href='".$re1r['route']."'>".$re1r[$title]."</a>";
 
}
$smarty->assign('value', $value);
//路由设置结束



//国家分类
if($nationid>0){
 $re1s = $db->query("select * from {$prefix}_product where id = $nationid");
 $re1r = $db->getarray($re1s);
 $nationthis = smarrayall($re1r);
 $smarty->assign('nationthis', $nationthis);
}
/**
 +-------------------------------------------------------------------
 * 主体处理程序
 +-------------------------------------------------------------------
 */ 



switch($act) {

	case 'list':



		break;

	case 'ser':

		$perpage = empty($_GET['pe']) ? 9 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据

		$keyword   = mysql_real_escape_string($_REQUEST['keyword']); // 关键字转义
		$condition = mysql_real_escape_string($_REQUEST['condition']); // 转义

		$condition = ($condition == 'cn_title' or $condition == 'cn_content' or $condition == 'tk_title' or $condition == 'tk_content' or $condition == 'en_title' or $condition == 'en_content' or $condition == 'cn_specs' or $condition == 'tk_specs' or $condition == 'en_specs') ?  $condition : 'cn_title';

		$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_product where $condition LIKE '%".$keyword."%'")); // 总记录条数
		$total   = $tal['total'];

		$re1s = $db->query("select * from {$prefix}_product where $condition LIKE '%".$keyword."%' order by compositor asc,time desc limit $pbegin, $perpage");
		while($re1r = $db->getarray($re1s)) {
			$re1r['time_year'] = date("Y-m-d H:i:s", $re1r['time']);
			$re1r['time_y'] = date("Y", $re1r['time']);
			$re1r['time_m'] = date("m", $re1r['time']);
			$re1r['time_d'] = date("d", $re1r['time']);
			$re1r['time_h'] = date("H", $re1r['time']);
			$re1r['time_i'] = date("i", $re1r['time']);
			$re1r['time_s'] = date("s", $re1r['time']);
			$did  = $re1r['did'];
			$re2s = $db->query("select * from {$prefix}_product_dir where id='$did'");
			$re2r = $db->getarray($re2s);
			$re1r['d_cn_title'] = $re2r['cn_title'];
			$re1r['d_tk_title'] = $re2r['tk_title'];
			$re1r['d_en_title'] = $re2r['en_title'];
			$product_list_array[] = smarrayall($re1r);
		}

		$smarty->assign('product_list', $product_list_array);

		// - 分页

		$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
		$smarty->assign('page', $fpage->show(70)); // 输出分页
		$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回

		break;


	case 'page':

		/**
		 +-------------------------------------------------------------------
		 * 产品前台调用参数
		 +-------------------------------------------------------------------
		 * ID: <!--{view.id}-->
		 * 目录ID: <!--{view.did}-->
		 * 简体目录标题: <!--{view.d_cn_title}-->
		 * 繁体目录标题: <!--{view.d_tk_title}-->
		 * 英文目录标题: <!--{view.d_en_title}-->

		 * 审核: <!--{view.passed}-->// 1 已审 0 未审
		 * news: <!--{view.news}-->// 1 是 0 否
		 * news时间: <!--{view.newsday}-->
		 * hot: <!--{view.hot}-->// 1 是 0 否
		 * 置顶: <!--{view.ontop}-->// 1 是 0 否
		 * 粗体: <!--{view.strong}-->// 1 是 0 否
		 * 斜体: <!--{view.em}-->// 1 是 0 否
		 * 下划线: <!--{view.underline}-->// 1 是 0 否

		 * 产品名称简: <!--{view.cn_title}-->
		 * 产品名称繁: <!--{view.tk_title}-->
		 * 产品名称英: <!--{view.en_title}-->
		 * 产品名称颜色: <!--{view.titlecolor}-->
		 * 产品小图片地址： <!--{view.pic}--> 
		 * 产品大图片地址： <!--{view.bigpic}--> 
		 * 关键字： <!--{view.keyword}--> 

		 * 产品编号简： <!--{view.cn_serial}-->
		 * 产品编号繁： <!--{view.cn_serial}-->
		 * 产品编号英： <!--{view.cn_serial}-->
		 * 产品规格简： <!--{view.cn_specs}-->
		 * 产品规格繁： <!--{view.cn_serial}-->
		 * 产品规格英： <!--{view.cn_serial}-->

		 * 产地简： <!--{view.cn_city}-->
		 * 产地繁： <!--{view.cn_city}-->
		 * 产地英： <!--{view.cn_city}-->
		 * 市场价： <!--{view.price1}-->
		 * 会员价： <!--{view.price2}-->
		 * 库存数量： <!--{view.stock}-->

		 * 时间： <!--{view.time_year}--> // xxxx-xx-xx xx:xx:xx
		 * 年份： <!--{view.time_y}-->
		 * 月份： <!--{view.time_m}-->
		 * 日期： <!--{view.time_d}-->
		 * 小时： <!--{view.time_h}-->
		 * 分钟： <!--{view.time_i}-->
		 * 秒钟： <!--{view.time_s}-->

		 * 转向链接： <!--{view.linkurl}-->
		 * 说明书： <!--{view.leaflets}-->
		 * 其它附件： <!--{view.accessories}-->
		 * 其它信息简： <!--{view.cn_other}-->
		 * 其它信息繁： <!--{view.tk_other}-->
		 * 其它信息英： <!--{view.en_other}-->

		 * 产地参数1简： <!--{view.cn_parameter_1}-->
		 * 产地参数1繁： <!--{view.tk_parameter_1}-->
		 * 产地参数1英： <!--{view.en_parameter_1}-->
		 * 产地参数2简： <!--{view.cn_parameter_2}-->
		 * 产地参数2繁： <!--{view.tk_parameter_2}-->
		 * 产地参数2英： <!--{view.en_parameter_2}-->
		 * 产地参数3简： <!--{view.cn_parameter_3}-->
		 * 产地参数3繁： <!--{view.tk_parameter_3}-->
		 * 产地参数3英： <!--{view.en_parameter_3}-->
		 * 产地参数4简： <!--{view.cn_parameter_4}-->
		 * 产地参数4繁： <!--{view.tk_parameter_4}-->
		 * 产地参数4英： <!--{view.en_parameter_4}-->
		 * 产地参数5简： <!--{view.cn_parameter_5}-->
		 * 产地参数5繁： <!--{view.tk_parameter_5}-->
		 * 产地参数5英： <!--{view.en_parameter_5}-->

		 * 排序： <!--{view.compositor}-->
		 * 是否显示： <!--{view.available}--> // 1 显示 0 不显示
		 * 点击量： <!--{view.hits}-->

		 * 中文简介： <!--{view.cn_bewrite}-->
		 * 繁体简介： <!--{view.tk_bewrite}-->
		 * 英文简介： <!--{view.en_bewrite}-->
		 * 中文内容： <!--{view.cn_content}-->
		 * 繁体内容： <!--{view.tk_content}-->
		 * 英文内容： <!--{view.en_content}-->
		 * 
		 +-------------------------------------------------------------------
		 */


		// - 安全检查
		$id = f_int($artid);

		// - 输出数据列表
		$re1s = $db->query("select * from {$prefix}_product where id = '$id'");
		$re1r = $db->getarray($re1s);
		$did=$re1r['did'];
		$re2s = $db->query("select * from {$prefix}_product_dir where id = '{$re1r['did']}'");
		$re2r = $db->getarray($re2s);
		$re1r['time'] = date("Y-m-d H:s" ,$re1r['time']);
		$re1r['d_cn_title'] = $re1r['cn_title'];
		$re1r['d_tk_title'] = $re1r['tk_title'];
		$re1r['d_en_title'] = $re1r['en_title'];
		$re1r['cn_bewrite'] = nl2br($re1r['cn_bewrite']);
		$re1r['tk_bewrite'] = nl2br($re1r['tk_bewrite']);
		$re1r['en_bewrite'] = nl2br($re1r['en_bewrite']);
		if($re1r['pic']) $re1r['truepic']=$root."/upload/system/".$re1r['pic'];
		$re1r['pic']=$root."/upload/system/".$re1r['pic'];
		$re1r['bigpic']=$root."/upload/system/".$re1r['bigpic'];
		$detail=stripslashes($re1r['cn_content']);
		
			
$re1r['seo_title']=$re1r[$language."_seo_title"];
$re1r['seo_keyword']=$re1r[$language."_seo_keyword"];
$re1r['seo_desc']=$re1r[$language."_seo_desc"];

$re1r['city']=$re1r[$language."_city"];
$re1r['title']=$re1r[$language."_title"];
$re1r['content']=$re1r[$language."_content"];
$re1r['bewrite']=$re1r[$language."_bewrite"];
$re1r['author']=$re1r[$language."_author"];


$str=preg_replace("/<(\/?style.*?)>/si","",$str);

$tel_content=empty($re1r[$language.'_mob_content'])?$re1r[$language."_content"]:$re1r[$language."_mob_content"];
$re1r['tel_content']=preg_replace("/style=.+?['|\"]/i","",$tel_content); 



	
		$viewlist = smarrayall($re1r);
		$smarty->assign('view', $viewlist); // 定义显示数组

		// 访问量加1
		$db->update("update {$prefix}_product set hits=hits+1 where id='$id'");

$cn_parameter_1=$re1r['cn_parameter_1'];
if($cn_parameter_1){
$list = explode('@@@', $cn_parameter_1);
while (list ($key, $val) = each ($list)){
if($val) $val=$root."/upload/system/".$val;
$pic_array[]=array("picurl"=>$val);
}
$smarty->assign('pic_array', $pic_array);
}













$pid=$_REQUEST['thisid'];

    $re1s=$db->query("SELECT *,CONCAT('".$rturl."',prefix,'p-',route) as route FROM {$prefix}_product where ".SELECTOR."!='' and  passed=1 and available=1 and id>$id and did=$pid limit 0,1");
	$re1r=$db->getarray($re1s);
	$smarty->assign('nextfid', $re1r['id']);
	$smarty->assign('nextmyurl', $re1r['route']);
	$smarty->assign('nextpic', $re1r['pic']=$root."/upload/system/".$re1r['pic']);
	$smarty->assign('nexttitle', $re1r[$language.'_title']);
	
	$re1s=$db->query("SELECT *,CONCAT('".$rturl."',prefix,'p-',route) as route FROM {$prefix}_product where ".SELECTOR."!='' and passed=1 and available=1 and id<$id  and did=$pid  limit 0,1 order by id desc");
	$re1r=$db->getarray($re1s);
	$smarty->assign('prefid', $re1r['id']);
	$smarty->assign('premyurl',$re1r['route']);
	$smarty->assign('prepic', $re1r['pic']=$root."/upload/system/".$re1r['pic']);
	$smarty->assign('pretitle', $re1r[$language.'_title']);	
	
	
	




	$re1s = $db->query("select *,CONCAT('".$rturl."',prefix,'p-',route) as myurl from {$prefix}_product where passed=1 and available=1 and  nationid=$id order by compositor asc,time desc limit 0,10");
	while($re1r = $db->getarray($re1s)) {
		$re1r['time']=date("Y-m-d",$re1r['time']);
		$re1r['pic']=$root."/upload/system/".$re1r['pic'];
		$exhibitionhere[] = smarrayall($re1r);
	}
	$smarty->assign('exhibitionhere', $exhibitionhere);

//and id!=$id 
	$re1s = $db->query("select *,CONCAT('".$rturl."',prefix,'p-',route) as myurl from {$prefix}_product where did=$pid and passed=1 and available=1 and id!=$id  order by compositor asc,time desc limit 0,10");
	while($re1r = $db->getarray($re1s)) {
		$re1r['title']=$re1r[$language."_title"];
		$re1r['time']=date("Y-m-d",$re1r['time']);
if($re1r['pic']){
$re1r['pic']=$root."/upload/system/".$re1r['pic'];
}else{
$re1r['pic']=$root."/upload/system/default.png";
}
$re1r['descrition'] = makedesction($re1r[$language.'_content'],40);

$re2s = $db->query("select * from {$prefix}_product_dir where id=".$re1r['did']);
$re2r = $db->getarray($re2s);
$re1r['cn_d_title']=$re2r['cn_title'];
$re1r['tk_d_title']=$re2r['tk_title'];
$re1r['en_d_title']=$re2r['en_title'];
$re1r['d_title']=$re1r[$language."_d_title"];



		$detailmore[] = smarrayall($re1r);
	}
	$smarty->assign('detailmore', $detailmore);


	$re1s = $db->query("select * from {$prefix}_extend where automa=1");
	while($re1r = $db->getarray($re1s)) {
	$applyto=explode(',', $re1r['applyto']);
	if(in_array($did,$applyto)) $extend[] = smarrayall($re1r);
	}
	$smarty->assign('extend', $extend);
	
	
	
		break;
case 'addsave':

$_POST=array_filter($_POST);

		$fname = $_POST['job_name']; // 姓名
        array_pop($_POST);			
		    $_POST['content']=serialize($_POST);
		    $_POST['job_name']=$_POST['job_name'];

//print_r($_POST);
//exit;


function namearray($val){

$v=array(
"job_name"=>"姓名",
"job_age"=>"年龄",
"job_sex"=>"性别",
"job_tel"=>"联系电话",
"job_email"=>"电子邮箱",
"job_content"=>"求职意向",
"form_company"=>"公司",
"form_tel"=>"电话",
"form_mobile"=>"手机",
"form_email"=>"邮箱",
"form_qq"=>"QQ",
"form_subject"=>"主题",
"content"=>"内容",

);

return $v[$val];

return $val;
}

$content=unserialize($_POST['content']);
foreach ($content as $k => $v) {
if(namearray($k)){
$c=$c. "<b>".namearray($k)."</b>".":".$v;
$c=$c. "<Br>";
}
}
$_POST['content']=$c;




		if (empty($fname)) {
			$message = '姓名不能为空';
		} else {
			// - 插入数据表
			$_POST['time'] = time();
			@$db->insert_list("{$prefix}_feedback", $_POST, '|time|ftype|subject|content|fname|fco|email|tel|fax|address');
			$message = $fname.'已经提交成功,我们客服人员会尽快和您联系!';
			$jumpurl =$_SERVER['HTTP_REFERER']; // 成功后跳转回
		}

	
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$skins.'/messjump.html');
exit;

break;

case 'student':
		$cn_title = $_POST['cn_title'];
		$password = $_POST['password'];
		$re1s = $db->query("select * from {$prefix}_product_dir where available=1 and cn_title='$cn_title' and password='$password'");
		$re1r = $db->getarray($re1s);
		if ($re1r) {
			setcookie('studyname', $re1r['cn_title'], 0, '/');
			setcookie('studyroute', $re1r['route'], 0, '/');
			$message = '登陆成功';
			$jumpurl=$re1r['route'];
		}else{
		    setcookie('studyname', '', 0, '/');
			setcookie('studyroute', '', 0, '/');
			$message = '用户名或密码错误，正在返回登陆界面!!!!';
			$jumpurl="ms.html";
		}
        $smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
        $smarty->display('skins/'.$skins.'/messjump.html');
		exit();
break;


case 'logout':
        setcookie('studyname', '', 0, '/');
        setcookie('studyroute', '', 0, '/');
        $message = '退出成功，正在返回登陆界面!!!!';
        $jumpurl="ms.html";
        $smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
        $smarty->display('skins/'.$skins.'/messjump.html');
		exit();
break;
}
$smarty->display($disk.'/'.'mip/skins/main.html');
?>