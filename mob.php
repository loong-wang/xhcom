<?php
/**
 * 前台关于我们页面主文件
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author 梨子 http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v4.0 2007-06-10
 */
require_once('include/config.php');             // 调用配置文件
require_once('include/db_mysql.php');           // 调用数据库类
require_once('include/common.inc.php');         // 调用公共配置文件
require_once('include/smarty_con.php');         // 调用smarty文件
require_once('include/function.php');           // 调用基本函数库
require_once('include/page.class.php');         // 调用分页类

require_once('include/include_default.php');    // 调用默认固定标签
require_once('include/include_top.php');        // 调用头部标签
require_once('payapi/functions.php');        // 调用头部标签
//require_once('include/include_contact.php');    // 调用联系我们标签
//require_once('include/include_down.php');       // 调用下载标签签
//require_once('include/include_news.php');       // 调用新闻标签
//require_once('include/include_person.php');     // 调用诚聘英才标签
//require_once('include/include_product.php');    // 调用产品标签
//require_once('include/include_resource.php');   // 调用资源标签
//require_once('include/include_vote.php');       // 调用投票标签
//require_once('include/include_blog.php');       // 调用博客标签

/**
 +-------------------------------------------------------------------
 * 主体处理程序
 +-------------------------------------------------------------------
 */ 

$id = f_int($_GET['id']);
$re1s = $db->query("select * from {$prefix}_mobiles where id = '$id'");
$re1r = $db->getarray($re1s);
$re1r['price1num']=ceil((100+$discount)/100*$re1r['price1']);
if(empty($app) or $pcsearch){
echo '<table style=" font-size:14px;" width="80%" border="0" cellspacing="0" cellpadding="10" align="center">
  <tr>
    <td align="right" width="100">手机号码：</td>
    <td>'.$re1r['mobile'].'</td>
  </tr>
  <tr>
    <td align="right">售价：</td>
    <td style=" color:red;">¥ '.$re1r['price1'].'</td>
  </tr>
  <tr>
    <td align="right">归属地：</td>
    <td>'.$re1r['province'].$re1r['city'].'</td>
  </tr>
  <tr>
    <td align="right">运营商：</td>
    <td>'.$re1r['company'].HELPER::mobDetail($re1r['mobile']).'</td>
  </tr>
  <tr>
    <td align="right">内含话费：</td>
    <td>¥ '.$re1r['price3'].'</td>
  </tr>
  <tr>
    <td align="right">预存话费：</td>
    <td>¥ '.$re1r['price4'].'</td>
  </tr>
  <tr>
    <td valign="top" align="right">详细介绍：</td>
    <td valign="top">'.$re1r['detail'].'</td>
  </tr>
</table>';
}else{
if($re1r['company']=='移动') $re1r['company_icon']="1";
if($re1r['company']=='联通') $re1r['company_icon']="2";
if($re1r['company']=='电信') $re1r['company_icon']="3";
if($re1r['company']=='虚商') $re1r['company_icon']="4";
$re1r['price1']=ceil((100+$discount)/100*$re1r['price1']);
$re1r['paymoney']=HELPER::payCalc($re1r['price1'],$payment['percent'],$payment['maxpay']);
$re1r['rt']=HELPER::mobDetail($re1r['mobile']);
if(isWeixin()) $re1r['hidali']=1;
$smarty->assign('view', $re1r);
$smarty->display($disk.'/'.'skins/'.$skins.$app.'/mob.html');
}
?>