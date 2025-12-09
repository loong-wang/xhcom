<?php
/**
 * 投票栏目标签调用
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.0 2007-04-19
 */


/**
 +-------------------------------------------------------------------
 * 生成投票标签列表
 +-------------------------------------------------------------------
 * 
 +-------------------------------------------------------------------
 */

$re1s = $db->query("select * from {$prefix}_vote");
while($re1r = $db->getarray($re1s)) {
	$vote_list_array  = '';
	$vote_list_array = smarrayall($re1r);
	$smarty->assign('vote_'.$re1r['id'], $vote_list_array);
	// pa($vote_list_array);
}

?>