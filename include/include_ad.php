<?php
/**
 * 文章栏目标签调用
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.0 2007-04-19
 */


/**
 +-------------------------------------------------------------------
 * 生成广告标签列表
 +-------------------------------------------------------------------
 * 
 +-------------------------------------------------------------------
 */

$re1s = $db->query("select * from {$prefix}_ad where skins='$skins' and available=1");
while($re1r = $db->getarray($re1s)) {
	$ad_list_array  = '';
	$ad_list_array = smarrayall($re1r);
	$smarty->assign('ad_'.$re1r['id'], $ad_list_array);
	// pa($ad_list_array);
}

?>