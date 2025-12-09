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
 
function _history($data)
{
  if(!$data)
  {
    return false;
  }
  //判断cookie类里面是否有浏览记录
  if($_COOKIE['history'])
  {
    $history = unserialize($_COOKIE['history']);
    array_unshift($history, $data); //在浏览记录顶部加入
    /* 去除重复记录 */
    $rows = array();
    foreach ($history as $v)
    {
      if(in_array($v, $rows))
      {
        continue;
      }
      $rows[] = $v;
    }
    /* 如果记录数量多余5则去除 */
    while (count($rows) > 12)
    {
      array_pop($rows); //弹出
    }
    setcookie('history',serialize($rows),time()+3600*24*30,'/');
  }
  else
  {
    $history = serialize(array($data));
    setcookie('history',$history,time()+3600*24*30,'/');
  }
}



$id = f_int($_GET['id']);
$re1s = $db->query("select * from {$prefix}_mobiles where id = '$id'");
$re1r = $db->getarray($re1s);
_history($id);
//搜索相似号码
$mobile=$re1r['mobile'];
$re1r['d8']=substr($mobile, 7,1);
$re1r['d9']=substr($mobile, 8,1);
$re1r['d10']=substr($mobile, 9,1);
$re1r['d11']=substr($mobile, 10,1);

$his=$_COOKIE['history'];
$his=unserialize($his);
if(sizeof($his)>0){
 $re1r['ids']=$his;
}

$re1r['price1num']=ceil((100+$discount)/100*$re1r['price1']);
$re1r['price1']="¥ ".ceil((100+$discount)/100*$re1r['price1']);
$re1r['price3']="¥ ".$re1r['price3'];
$re1r['price4']="¥ ".$re1r['price4'];
$re1r['area']=$re1r['province'].$re1r['city'];
$re1r['company']=$re1r['company'].HELPER::mobDetail($re1r['mobile']);



$re1r['mobilespan']=HELPER::fix_mobile($re1r['mobile']);
$re1r['paymoney']=HELPER::payCalc($re1r['price1num'],$payment['percent'],$payment['maxpay']);
$smarty->assign('view', $re1r);





$smarty->display($disk.'/'.'skins/'.$skins.$app.'/viewmobile.html');

?>