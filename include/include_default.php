<?php
/**
 * 默认标签调用
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.0 2008-01-30
 */

/**
 +-------------------------------------------------------------------
 * 生成关于我们目录标签列表
 +-------------------------------------------------------------------
 * 目录调用标签：about_dir 调用示例
 +-------------------------------------------------------------------
	<!--{section name=loop loop=$about_dir}-->
	<A href="about.php?aid=<!--{$about_dir[loop].id}-->"><!--{$about_dir[loop].cn_title}--></A>
	<!--{/section}--> 
 +-------------------------------------------------------------------
 * 关于我们前台文章模式调用参数(关于我们参数请参照后台关于我们标签管理)
 +-------------------------------------------------------------------
	ID:          <!--{$about.id}-->
	简体标题:     <!--{$about.cn_title}-->
	繁体标题:     <!--{$about.tk_title}-->
	英文标题:     <!--{$about.en_title}-->
	简体标题:     <!--{$about.cn_title}-->
	外部链接:     <!--{$about.link}-->
	文章栏目ID:   <!--{$about.aid}-->
	排序:        <!--{$about.compositor}-->
	是否可用:     <!--{$about.available}-->
	图片:        <!--{$about.pic}-->
	简体其它:     <!--{$about.cn_other}-->
	繁体其它:     <!--{$about.tk_other}-->
	英文其它:     <!--{$about.en_other}-->
	简体内容:     <!--{$about.cn_content}-->
	繁体内容:     <!--{$about.tk_content}-->
	英文内容:     <!--{$about.en_content}-->
 +-------------------------------------------------------------------
 */

if($_SERVER['REQUEST_URI']){
setcookie("iframe");
}

$iframe=$_COOKIE['iframe'];
$ua = strtolower($_SERVER['HTTP_USER_AGENT']);

$uachar = "/(nokia|sony|ericsson|mot|samsung|sgh|lg|philips|panasonic|alcatel|lenovo|cldc|midp|mobile)/i";

if($setup['phone']){
if(($ua == '' || preg_match($uachar, $ua))&& !strpos(strtolower($_SERVER['REQUEST_URI']),'wap'))
{

$phoneflag=true;
if($setup['phonetype']>0){
$app="/m";
$apptype="/".$setup['phonetype'];
$app=$app.$apptype;
if ($phone['applyto']) $selectphone=" and id in(".$phone['applyto'].")";
}
}
}




// - 输出目录数据
$i = 0;
$re1s = $db->query("SELECT * FROM {$prefix}_about where available=1 order by compositor asc,id asc limit 50");
while($re1r = $db->getarray($re1s)) {
	$i++;
	$re1r['i'] = $i;
	$about_dir_array[] = smarrayall($re1r);
}
$smarty->assign('about_dir', $about_dir_array);

if(empty($_GET['aid'])) {
	$re2s = $db->query("SELECT * FROM {$prefix}_about where available=1 order by compositor asc,id asc limit 1");
} else {
	$re2s = $db->query("SELECT * FROM {$prefix}_about where id='{$_GET['aid']}' and available=1");
}
$re2r = $db->getarray($re2s);
$aboutlist = smarrayall($re2r);
$smarty->assign('about', $aboutlist); // 定义关于我们显示数组


/**
 +-------------------------------------------------------------------
 * 生成新闻目录标签列表
 +-------------------------------------------------------------------
 * 目录调用标签：news_dir 调用示例
 +-------------------------------------------------------------------
	<!--{section name=loop loop=$news_dir}-->
		<A href="news.php?nid=<!--{$news_dir[loop].id}-->"><!--{$news_dir[loop].cn_title}--></A>
	<!--{/section}--> 
 +-------------------------------------------------------------------
 * 内容调用标签：news_item 调用示例
 +-------------------------------------------------------------------
 	<!--{section name=loop loop=$news_item}-->
		<tr>
			<td>◎&nbsp;<a href='news.php?act=page&id=<!--{$news_item[loop].id}-->'><!--{$news_item[loop].cn_title}--></a></td>
			<td><!--{$news_item[loop].time}--></td>
		</tr>
	<!--{/section}-->	
 +-------------------------------------------------------------------	
 */

// - 输出新闻目录数据
$i = 0;
$re1s = $db->query("SELECT * FROM {$prefix}_news_dir where available=1 order by compositor asc,id asc limit 50");
while($re1r = $db->getarray($re1s)) {
	$i++;
	$re1r['i'] = $i;
	$news_dir_array[] = smarrayall($re1r);
}
$smarty->assign('news_dir', $news_dir_array);

// - 输出新闻数据
$i = 0;
if(empty($_GET['nid'])) {
	$re2s = $db->query("SELECT * FROM {$prefix}_news where passed=1 order by compositor asc,id desc");
	$tal  = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_news where passed=1 order by compositor asc,id desc")); // 总记录条数
} else {
	$re2s = $db->query("SELECT * FROM {$prefix}_news where did='{$_GET['nid']}' and passed=1 order by compositor asc,id desc limit 10");
	$tal  = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_news where did='{$_GET['nid']}' and passed=1 order by compositor asc,id desc limit 10")); // 总记录条数
}
while($re2r = $db->getarray($re2s)) {
	$i++;
	$re2r['i'] = $i;
	$re2r['time_y'] = date("Y", $re2r['time']);
	$re2r['time_m'] = date("m", $re2r['time']);
	$re2r['time_d'] = date("d", $re2r['time']);
	$re2r['time_h'] = date("H", $re2r['time']);
	$re2r['time_i'] = date("i", $re2r['time']);
	$re2r['time_s'] = date("s", $re2r['time']);
	$re2r['time']   = date("Y-m-d H:i:s", $re2r['time']);
	$news_item_array[] = smarrayall($re2r);
}
$smarty->assign('news_item', $news_item_array);

$fpage = new page(array('total'=>$tal['total'], 'perpage'=>10)); // 调用分页
$smarty->assign("news_page_cn", $fpage->show(40)); // 输出简体分页
$smarty->assign("news_page_tk", $fpage->show(41)); // 输出简体分页
$smarty->assign("news_page_en", $fpage->show(42)); // 输出简体分页

// 输出新闻当前目录
if (empty($_GET['nid'])) {
	$re1r['cn_title'] = '新闻列表';
	$re1r['tk_title'] = '新聞列表';
	$re1r['en_title'] = 'News List';
} else {
	$re1s = $db->query("SELECT * FROM {$prefix}_news_dir where id='{$_GET['nid']}'");
	$re1r = $db->getarray($re1s);
}
$newsview = smarrayall($re1r);
$smarty->assign('news_dirs_view', $newsview); // 定义显示数组



/**
 +-------------------------------------------------------------------
 * 生成产品目录标签列表
 +-------------------------------------------------------------------
 * 目录调用标签：product_dir 调用示例
 +-------------------------------------------------------------------
	<!--一级目录嵌套循环-->
	  <!--{section name=loop loop=$product_dir}-->
	  <TR class=WebMenu>
		<TD width=24><IMG src="xx.gif"></TD>
		<TD><!--{if $product_dir[loop].url!=""}--><a href="<!--{$product_dir[loop].url}-->" target="_blank"><!--{else}--><a href="product.php?pid=<!--{$product_dir[loop].id}-->"><!--{/if}--><!--{$product_dir[loop].cn_title}--></a></TD>
	  </TR>
	  <!--二级子目录嵌套循环-->
	  <!--{section name=loop2 loop=$product_dir[loop].dlist}-->	
		<TR class=WebMenu>
		<TD width=24></TD>
		<TD>&nbsp;&nbsp;<!--{if $product_dir[loop].dlist[loop2].url!=""}--><a href="<!--{$product_dir[loop].dlist[loop2].url}-->" target="_blank"><!--{else}--><a href="product.php?pid=<!--{$product_dir[loop].dlist[loop2].id}-->"><!--{/if}--><!--{$product_dir[loop].dlist[loop2].cn_title}--></a></TD>
		</TR>
		<!--三级子目录嵌套循环-->
		<!--{section name=loop3 loop=$product_dir[loop].dlist[loop2].dlist}-->		
		<TR class=WebMenu>
		<TD width=24></TD>
		<TD>&nbsp;&nbsp;&nbsp;&nbsp;<!--{if $product_dir[loop].dlist[loop2].dlist[loop3].url!=""}--><a href="<!--{$product_dir[loop].dlist[loop2].dlist[loop3].url}-->" target="_blank"><!--{else}--><a href="product.php?pid=<!--{$product_dir[loop].dlist[loop2].dlist[loop3].id}-->"><!--{/if}--><!--{$product_dir[loop].cn_title}--></a></TD>
		</TR>
			<!--{/section}-->  
		<!--{/section}-->
	  <!--{/section}--> 
 +-------------------------------------------------------------------
 * 内容调用标签：product_item 调用示例
 +-------------------------------------------------------------------
	<!--{section name=loop loop=$product_item}-->
	<!--{if $smarty.section.loop.index is div by 3}-->
	<tr>
	  <!--{/if}-->
	  <td valign="top"><table width="170"  border="0" cellpadding="0" cellspacing="0">
		  <tr>
			<td><table border='0' align="center" cellpadding='0' cellspacing='0'  >
				<tr><td><!--{if $product_item[loop].pic!=""}--><img src="upload/system/<!--{$product_item[loop].pic}-->" width="120"><!--{/if}--></td></tr>					
				<tr><td><a href="product.php?act=page&id=<!--{$product_item[loop].id}-->" class=leftlist><!--{$product_item[loop].cn_title}--></a></td></tr>
				<tr><td>规格：<!--{$product_item[loop].cn_specs}--></td></tr>
				<tr><td height='22' align='center' class="txt">价格：<b>￥<!--{$product_item[loop].price2}--></b>元 </td></tr>
				<tr><td height='8' align='center' class="txt">&nbsp;</td></tr>
			</table></td>
		  </tr>
	  </table></td>
	  <!--{if $smarty.section.loop.index_next is div by 3}-->
	</tr>
	<!--{/if}-->
	<!--{/section}-->
 +-------------------------------------------------------------------	
 */

// - 输出产品目录数据
if($groupid==6 and $islogin){
 $addonsql=" and uid=$uid ";
}else{
 $addonsql=" and uid=0 ";
}
$re1s = $db->query("select *,CONCAT('".$rturl."',prefix,route) as route from {$prefix}_product_dir where ".SELECTOR."!='' and did=0 $addonsql and available=1 $selectphone order by compositor asc,id asc limit 0, 200");
while($re1r = $db->getarray($re1s)) {
	$d = 0;
	$x=0;
	$re2s = $db->query("select *,CONCAT('".$rturl."',prefix,route) as route from {$prefix}_product_dir where ".SELECTOR."!='' and did={$re1r['id']} $addonsql and available=1 $selectphone order by compositor asc,id asc limit 0, 300");
	while($re2r = $db->getarray($re2s)) {
	$re2r['title']=$re2r[$language."_title"];
	$re2r['phoneurl']=$re2r['route'];
    if(!empty($re2r['url'])) $re2r['route']=(strpos($re2r['route'], 'http://') === false)?$re2r['url']:$rturl.$re2r['url'];
//	$re2r['route']=(strpos($re2r['route'], 'http://') === false)?$re2r['route']:$re2r['route'].'" target="_blank';
//	$re2r['article']=getnews($re2r['id'],16);
	
		$re1r['dlist'][$d] = smarrayall($re2r);
		$re3s = $db->query("select *,CONCAT('".$rturl."',prefix,route) as route from {$prefix}_product_dir where ".SELECTOR."!='' and did={$re2r['id']} and $addonsql available=1 $selectphone order by compositor asc,id asc limit 0, 300");
		while($re3r = $db->getarray($re3s)) {
		    $x++;
			$re3r['phoneurl']=$re3r['route'];
			if(!empty($re3r['url'])) $re3r['route']=(strpos($re3r['route'], 'http://') === false)?$re3r['url']:$rturl.$re3r['url'];
//			$re3r['route']=(strpos($re3r['route'], 'http://') === false)?$rturl.$re3r['route']:$re3r['route'].'" target="_blank';
			$re3r['title']=$re3r[$language."_title"];
			$re1r['dlist'][$d]['dlist'][] = smarrayall($re3r);
		}
		$d++;
	}
	$re1r['phoneurl']=$re1r['route'];
    if(!empty($re1r['url'])) $re1r['route']=(strpos($re1r['route'], 'https://') === false)?$re1r['url']:$rturl.$re1r['url'];
//	$re1r['route']=(strpos($re1r['route'], 'http://') === false)?$re1r['route']:$re1r['route'].'" target="_blank';
//	$re1r['article']=getnews($re1r['id'],16);
	$re1r['title']=$re1r[$language."_title"];
$re1r['bewrite']=$re1r[$language."_bewrite"];
$re1r['x']=$x;
	$re1r['pic']=$root."/upload/system/".$re1r['pic'];
	$re1r['smpic']=$root."/upload/system/".$re1r['smpic'];
	$product_dir_list_array[] = smarrayall($re1r);
}
$smarty->assign('product_dir', $product_dir_list_array);

//print_r($product_dir_list_array);
// - 输出产品数据

$id  = $_GET['pid'];
if (empty($id)) {
	$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_product where passed=1 and available=1 order by id asc")); // 总记录条数
} else {
	$re2s = $db->query("select * from {$prefix}_product_dir where id = '".$id."'");
	$re2r = $db->getarray($re2s);
	$did = '';
	if ($re2r['did'] == 0) {
		$re3s = $db->query("select * from {$prefix}_product_dir where did = '".$id."'");
		while($re3r = $db->getarray($re3s)) {
			$did .= 'did='.$re3r['id'].' || ';
			$re4s = $db->query("select * from {$prefix}_product_dir where did = '".$re3r['id']."'");
			while($re4r = $db->getarray($re4s)) {
				$did .= 'did='.$re4r['id'].' || ';
			}
		}
		$did = substr($did, 0, -4);
		if (empty($did)) { // 没有子目录的情况
			$did = 'and (did='.$id.')';
		} else {
			$did = 'and (did='.$id.' || '.$did.')';
		}
	} else {
		$re3s = $db->query("select * from {$prefix}_product_dir where did = '".$id."'");
		while($re3r = $db->getarray($re3s)) {
			$did .= 'did='.$re3r['id'].' || ';
		}
		$did = substr($did, 0, -4);
		if (empty($did)) { // 没有子目录的情况
			$did = 'and (did='.$id.')';
		} else {
			$did = 'and (did='.$id.' || '.$did.')';
		}
	}
	$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_product where passed=1 and available=1 $did order by id asc")); // 总记录条数
}
$total   = $tal['total'];

// - 输出数据

$perpage = 9; // 每页显示记录条数
$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据
$i=0;
if (empty($id)) {
	$re1s = $db->query("SELECT * FROM {$prefix}_product where passed=1 and available=1 order by compositor asc,id desc limit $pbegin, $perpage");
} else {
	$re1s = $db->query("SELECT * FROM {$prefix}_product where passed=1 and available=1 $did order by compositor asc,id desc limit $pbegin, $perpage");
}
$product_array = '';
while($re1r = $db->getarray($re1s)) {
	$i++;
	$re1r['i'] = $i;
	$re1r['time_year'] = date("Y-m-d H:i:s", $re1r['time']);
	$re1r['time_y'] = date("Y", $re1r['time']);
	$re1r['time_m'] = date("m", $re1r['time']);
	$re1r['time_d'] = date("d", $re1r['time']);
	$re1r['time_h'] = date("H", $re1r['time']);
	$re1r['time_i'] = date("i", $re1r['time']);
	$re1r['time_s'] = date("s", $re1r['time']);

	$re2s = $db->query("select * from {$prefix}_product_dir where id = '".$re1r['did']."'");
	$re2r = $db->getarray($re2s);
	$re1r['d_cn_title'] = $re2r['cn_title'];
	$re1r['d_tk_title'] = $re2r['tk_title'];
	$re1r['d_en_title'] = $re2r['en_title'];

	$product_array[] = smarrayall($re1r);
}
$smarty->assign('product_item', $product_array);

// - 分页处理

$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
$smarty->assign("product_page_cn", $fpage->show(40)); // 输出简体分页
$smarty->assign("product_page_tk", $fpage->show(41)); // 输出简体分页
$smarty->assign("product_page_en", $fpage->show(42)); // 输出简体分页

// 输出产品当前目录
if (empty($_GET['pid'])) {
	$re1r['cn_title'] = '产品列表';
	$re1r['tk_title'] = '產品列表';
	$re1r['en_title'] = 'Product List';
} else {
	$re1s = $db->query("SELECT * FROM {$prefix}_product_dir where id='{$_GET['pid']}'");
	$re1r = $db->getarray($re1s);
}
$productview = smarrayall($re1r);
$smarty->assign('product_dirs_view', $productview); // 定义显示数组


/**
 +-------------------------------------------------------------------
 * 生成人才招聘标签列表
 +-------------------------------------------------------------------
 * 内容调用标签：person_item 调用示例
 +-------------------------------------------------------------------
		<!--{section name=loop loop=$person_item}-->
		<tr>
		  <td bgcolor='#FFFFFF'><div align="center"><img src="skins/default/images/dian.jpg" width="5" height="5" border="0"></div></td>
		  <td bgcolor='#FFFFFF'><a href=person.php?act=page&id=<!--{$person_item[loop].id}-->><!--{$person_item[loop].place}--></a></td>
		  <td bgcolor='#FFFFFF'><!--{$person_item[loop].co}--></td>
		  <td bgcolor='#FFFFFF'><!--{$person_item[loop].city}--></td>
		  <td bgcolor='#FFFFFF'><!--{$person_item[loop].pay}--></td>
		  <td bgcolor='#FFFFFF'><a href="person.php?act=add&id=<!--{$person_item[loop].id}-->">应聘</a></td>
		</tr>
		<!--{/section}-->
 +-------------------------------------------------------------------	
 */
// - 总记录数

$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_person where available=1 order by id asc")); // 总记录条数
$total   = $tal['total'];

// - 输出数据

$perpage = 10; // 每页显示记录条数
$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据
$i = 0;
$re1s = $db->query("SELECT * FROM {$prefix}_person where available=1 order by compositor asc,time desc limit $pbegin, $perpage");
while($re1r = $db->getarray($re1s)) {
	$i++;
	$re1r['i'] = $i;
	$re1r['time_year'] = date("Y-m-d H:i:s", $re1r['time']);
	$re1r['time_y'] = date("Y", $re1r['time']);
	$re1r['time_m'] = date("m", $re1r['time']);
	$re1r['time_d'] = date("d", $re1r['time']);
	$re1r['time_h'] = date("H", $re1r['time']);
	$re1r['time_i'] = date("i", $re1r['time']);
	$re1r['time_s'] = date("s", $re1r['time']);
	$re1r['place'] = msubstr($re1r['place'], 0, 100, 'utf-8', '..');

	$person_array[] = smarrayall($re1r);
}
$smarty->assign('person_item', $person_array);

// - 分页处理

$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
$smarty->assign("person_page_cn", $fpage->show(40)); // 输出简体分页
$smarty->assign("person_page_tk", $fpage->show(41)); // 输出繁体分页
$smarty->assign("person_page_en", $fpage->show(42)); // 输出英文分页


/**
 +-------------------------------------------------------------------
 * 生成客户案例标签列表
 +-------------------------------------------------------------------
 * 目录调用标签：case_dir 调用示例
 +-------------------------------------------------------------------
	 <!--{section name=loop loop=$case_dir}-->
	  <TR>
		<TD width=24><IMG height=13 src="skins/concision/images/Arrow_03.gif" width=13></TD>
		<TD><A href="case.php?cid=<!--{$case_dir[loop].id}-->"><!--{$case_dir[loop].cn_title}--></A></TD>
	  </TR>
	 <!--{/section}--> 
 +-------------------------------------------------------------------
 * 内容调用标签：case_item 调用示例
 +-------------------------------------------------------------------
	<!--{section name=loop loop=$case_item}-->
	<TR>
	  <TD width="35%" height=25 align=middle class=copy5><div align="center">
		<TABLE width="100%" 
		  border=0 align="center" cellPadding=0 cellSpacing=0>
		  <TBODY>
			<TR>
			  <TD align=middle width="32%"><TABLE cellSpacing=0 cellPadding=0 width=186 border=0>
				  <TBODY>
					<TR>
					  <TD width="8"><IMG src="skins/default/images/01_1.gif"></TD>
					  <TD width="170" background=skins/default/images/01_t_bg.gif></TD>
					  <TD width="8"><IMG src="skins/default/images/01_2.gif"></TD>
					</TR>
					<TR>
					  <TD width="8" background=skins/default/images/01_l_bg.gif><IMG width=1></TD>
					  <TD width=170 bgColor=#ffffff height=114><TABLE cellSpacing=0 cellPadding=0 width=168 align=center border=0>
						<TBODY>
						  <TR><TD height=82><img src="upload/system/<!--{$case_item[loop].pic}-->" width="165" height="76"></TD></TR>
						  <TR>
							<TD bgColor=#f3f3f3 height=28><div align="left">&nbsp;<IMG src="skins/default/images/arr_1.gif" align=absMiddle> 
							  <!--{if $case_item[loop].linkurl!=""}-->
							  <a href="<!--{$case_item[loop].linkurl}-->" target="_blank"><!--{$case_item[loop].cn_title}--></a>
							  <!--{else}-->												    
									<span class="txt"><a href="case.php?act=page&id=<!--{$case_item[loop].id}-->"><!--{$case_item[loop].cn_title}--></a></span>
							  <!--{/if}-->
							  &nbsp;</div></TD>
						  </TR>
						</TBODY>
					  </TABLE></TD>
					  <TD width="8" background=skins/default/images/01_r_bg.gif><IMG width=1></TD>
					</TR>
					<TR>
					  <TD width="8"><IMG src="skins/default/images/01_3.gif"></TD>
					  <TD width="170" background=skins/default/images/01_b_bg.gif></TD>
					  <TD width="8"><IMG src="skins/default/images/01_4.gif"></TD>
					</TR>
				  </TBODY>
			  </TABLE></TD>
			  <TD align=middle width="68%"><table width="96%" height="122" border=0 align="left" cellpadding=0 cellspacing=1 bgcolor=#f3f3f3 style="BORDER-RIGHT: #f3f3f3 4px solid; BORDER-TOP: #f3f3f3 4px solid; BORDER-LEFT: #f3f3f3 4px solid; BORDER-BOTTOM: #f3f3f3 4px solid">
				  <tbody>
					<tr bgcolor=#ffffff>
					  <td colspan="2" align=middle valign="top"><div align="left">
						<table width="100%"  border="0" cellspacing="5" cellpadding="0">
						  <tr><td class="txt"><!--{$case_item[loop].cn_bewrite}--></td></tr>
						</table>
					  </div></td>
					  </tr>
				  </tbody>
			  </table></TD>
			</TR>
		  </TBODY>
		</TABLE>
	  </div></TD>
	  </TR>   			  
  <TR><TD vAlign=center align=middle>&nbsp;</TD></TR>
  <!--{/section}-->	
 +-------------------------------------------------------------------	
 */
// - 输出目录数据
$i = 0;
$re1s = $db->query("SELECT * FROM {$prefix}_case_dir where available=1 order by compositor asc,id asc limit 50");
while($re1r = $db->getarray($re1s)) {
	$i++;
	$re1r['i'] = $i;
	$case_dir_array[] = smarrayall($re1r);
}
$smarty->assign('case_dir', $case_dir_array);


// - 输出内容数据

if(empty($_GET['cid'])) {
	$tal = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_case where available=1")); // 总记录条数
} else {
	$tal = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_case where available=1 and did='{$_GET['cid']}'")); // 总记录条数
}
$total   = $tal['total'];

// - 输出数据

$perpage = 10; // 每页显示记录条数
$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据

$i = 0;
if(empty($_GET['cid'])) {
	$re1s = $db->query("SELECT * FROM {$prefix}_case where available=1 order by compositor asc,id desc limit $pbegin, $perpage");
} else {
	$re1s = $db->query("SELECT * FROM {$prefix}_case where available=1 and did='{$_GET['cid']}' order by compositor asc,id desc limit $pbegin, $perpage");
}
while($re1r = $db->getarray($re1s)) {
	$i++;
	$re1r['i'] = $i;	
	$re1r['time_y'] = date("Y", $re1r['time']);
	$re1r['time_m'] = date("m", $re1r['time']);
	$re1r['time_d'] = date("d", $re1r['time']);
	$re1r['time_h'] = date("H", $re1r['time']);
	$re1r['time_i'] = date("i", $re1r['time']);
	$re1r['time_s'] = date("s", $re1r['time']);
	$re1r['time']   = date("Y-m-d H:i:s", $re1r['time']);
	//$re1r['cn_title'] = msubstr($re1r['cn_title'], 0, 10, 'utf-8', '..');
	//$re1r['tk_title'] = msubstr($re1r['tk_title'], 0, 10, 'utf-8', '..');
	//$re1r['en_title'] = msubstr($re1r['en_title'], 0, 10*2, 'utf-8', '..');
	$re1r['cn_bewrite'] = msubstr($re1r['cn_bewrite'], 0, 200, 'utf-8', '..');
	$re1r['tk_bewrite'] = msubstr($re1r['tk_bewrite'], 0, 200, 'utf-8', '..');
	$re1r['en_bewrite'] = msubstr($re1r['en_bewrite'], 0, 200*2, 'utf-8', '..');
	$re1r['cn_content'] = msubstr($re1r['cn_content'], 0, 200, 'utf-8', '..');
	$re1r['tk_content'] = msubstr($re1r['tk_content'], 0, 200, 'utf-8', '..');
	$re1r['en_content'] = msubstr($re1r['en_content'], 0, 200*2, 'utf-8', '..');
	$re2s = $db->query("select * from {$prefix}_case_dir where id = '".$re1r['did']."'");
	$re2r = $db->getarray($re2s);
	$re1r['d_cn_title'] = $re2r['cn_title'];
	$re1r['d_tk_title'] = $re2r['tk_title'];
	$re1r['d_en_title'] = $re2r['en_title'];

	$case_array[] = smarrayall($re1r);
}
$smarty->assign('case_item', $case_array);

// - 分页处理

$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
$smarty->assign("case_page_cn", $fpage->show(40)); // 输出简体分页
$smarty->assign("case_page_tk", $fpage->show(41)); // 输出繁体分页
$smarty->assign("case_page_en", $fpage->show(42)); // 输出英文分页

// 输出项目当前目录
if (empty($_GET['cid'])) {
	$re1r['cn_title'] = '案例列表';
	$re1r['tk_title'] = '案例列表';
	$re1r['en_title'] = 'Case List';
} else {
	$re1s = $db->query("SELECT * FROM {$prefix}_case_dir where id='{$_GET['cid']}'");
	$re1r = $db->getarray($re1s);
}
$caseview = smarrayall($re1r);
$smarty->assign('case_dirs_view', $caseview); // 定义显示数组



/**
 +-------------------------------------------------------------------
 * 生成下载目录标签列表
 +-------------------------------------------------------------------
 * 目录调用标签：down_dir 调用示例
 +-------------------------------------------------------------------
	<!--{section name=loop loop=$down_dir}-->
	  <TR class=WebMenu>
		<TD width=24><IMG height=13 src="skins/concision/images/Arrow_03.gif" width=13></TD>
		<TD><A href="down.php?did=<!--{$down_dir[loop].id}-->"><!--{$down_dir[loop].cn_title}--></A></TD>
	  </TR>
	 <!--{/section}--> 
 +-------------------------------------------------------------------
 * 内容调用标签：down_item 调用示例
 +-------------------------------------------------------------------
  <!--{section name=loop loop=$down_item}-->
		<tr>
		<td>◎&nbsp;<a href='down_page.php?id=<!--{$down_item[loop].id}-->'><!--{$down_item[loop].title}--></a></td>
		<td><!--{$down_item[loop].time_year}--></td>
		</tr>
  <!--{/section}-->	
 +-------------------------------------------------------------------	
 */

// - 输出下载目录数据

$i = 0;
$re1s = $db->query("SELECT * FROM {$prefix}_down_dir where did=0 and available=1 order by compositor asc,id asc limit 50");
while($re1r = $db->getarray($re1s)) {
	$i++;
	$re1r['i'] = $i;
	$down_dir_array[] = smarrayall($re1r);
}
$smarty->assign('down_dir', $down_dir_array);


// - 输出内容数据

if(empty($_GET['did'])) {
	$tal = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_down")); // 总记录条数
} else {
	$tal = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_down where did='{$_GET['did']}'")); // 总记录条数
}
$total   = $tal['total'];

// - 输出数据

$perpage = 10; // 每页显示记录条数
$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据

$i = 0;
if(empty($_GET['did'])) {
	$re1s = $db->query("SELECT * FROM {$prefix}_down order by id desc limit $pbegin, $perpage");
} else {
	$re1s = $db->query("SELECT * FROM {$prefix}_down where did='{$_GET['did']}' order by id desc limit $pbegin, $perpage");
}
while($re1r = $db->getarray($re1s)) {
	$i++;
	$re1r['i'] = $i;
	$re1r['time_year'] = date("Y-m-d H:i:s", $re1r['time']);
	$re1r['time_y'] = date("Y", $re1r['time']);
	$re1r['time_m'] = date("m", $re1r['time']);
	$re1r['time_d'] = date("d", $re1r['time']);
	$re1r['time_h'] = date("H", $re1r['time']);
	$re1r['time_i'] = date("i", $re1r['time']);
	$re1r['time_s'] = date("s", $re1r['time']);
	$re2s = $db->query("select * from {$prefix}_down_dir where id = '".$re1r['did']."'");
	$re2r = $db->getarray($re2s);
	$re1r['d_cn_title'] = $re2r['cn_title'];
	$re1r['d_tk_title'] = $re2r['tk_title'];
	$re1r['d_en_title'] = $re2r['en_title'];

	$down_array[] = smarrayall($re1r);
}
$smarty->assign('down_item', $down_array);

// - 分页处理

$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
$smarty->assign("down_page_cn", $fpage->show(40)); // 输出简体分页
$smarty->assign("down_page_tk", $fpage->show(41)); // 输出繁体分页
$smarty->assign("down_page_en", $fpage->show(42)); // 输出英文分页

// 输出项目当前目录
if (empty($_GET['did'])) {
	$re1r['cn_title'] = '下载列表';
	$re1r['tk_title'] = '下載列表';
	$re1r['en_title'] = 'down List';
} else {
	$re1s = $db->query("SELECT * FROM {$prefix}_down_dir where id='{$_GET['did']}'");
	$re1r = $db->getarray($re1s);
}
$downview = smarrayall($re1r);
$smarty->assign('down_dirs_view', $downview); // 定义显示数组


/**
 +-------------------------------------------------------------------
 * 生成文章目录标签列表
 +-------------------------------------------------------------------
 * 目录调用标签：article_dir 调用示例
 +-------------------------------------------------------------------
	<!--{section name=loop loop=$article_dir}-->
		<A href="article.php?aid=<!--{$article_dir[loop].id}-->"><!--{$article_dir[loop].cn_title}--></A>
	<!--{/section}--> 
 +-------------------------------------------------------------------
 * 内容调用标签：article_item 调用示例
 +-------------------------------------------------------------------
 	<!--{section name=loop loop=$article_item}-->
		<tr>
			<td>◎&nbsp;<a href='article.php?act=page&id=<!--{$article_item[loop].id}-->'><!--{$article_item[loop].cn_title}--></a></td>
			<td><!--{$article_item[loop].time}--></td>
		</tr>
	<!--{/section}-->	
 +-------------------------------------------------------------------	
 */

// - 输出文章目录数据

$i = 0;
$re1s = $db->query("SELECT * FROM {$prefix}_article_dir where available=1 order by compositor asc,id asc limit 50");
while($re1r = $db->getarray($re1s)) {
	$i++;
	$re1r['i'] = $i;
	$article_dir_array[] = smarrayall($re1r);
}
$smarty->assign('article_dir', $article_dir_array);

$i = 0;
// - 输出文章数据
if(empty($_GET['aid'])) {
	$re2s = $db->query("SELECT * FROM {$prefix}_article where passed=1 order by compositor asc,id desc");
	$tal  = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_article where passed=1 order by compositor asc,id desc")); // 总记录条数
} else {
	$re2s = $db->query("SELECT * FROM {$prefix}_article where did='{$_GET['aid']}' and passed=1 order by compositor asc,id desc limit 10");
	$tal  = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_article where did='{$_GET['aid']}' and passed=1 order by compositor asc,id desc limit 10")); // 总记录条数
}
while($re2r = $db->getarray($re2s)) {
	$i++;
	$re1r['i'] = $i;
	$re2r['time_y'] = date("Y", $re2r['time']);
	$re2r['time_m'] = date("m", $re2r['time']);
	$re2r['time_d'] = date("d", $re2r['time']);
	$re2r['time_h'] = date("H", $re2r['time']);
	$re2r['time_i'] = date("i", $re2r['time']);
	$re2r['time_s'] = date("s", $re2r['time']);
	$re2r['time']   = date("Y-m-d H:i:s", $re2r['time']);
	$article_item_array[] = smarrayall($re2r);
}
$smarty->assign('article_item', $article_item_array);

$fpage = new page(array('total'=>$tal['total'], 'perpage'=>10)); // 调用分页
$smarty->assign("article_page_cn", $fpage->show(40)); // 输出简体分页
$smarty->assign("article_page_tk", $fpage->show(41)); // 输出简体分页
$smarty->assign("article_page_en", $fpage->show(42)); // 输出简体分页

// 输出文章当前目录
if (empty($_GET['aid'])) {
	$re1r['cn_title'] = '文章列表';
	$re1r['tk_title'] = '文章列表';
	$re1r['en_title'] = 'article List';
} else {
	$re1s = $db->query("SELECT * FROM {$prefix}_article_dir where id='{$_GET['aid']}'");
	$re1r = $db->getarray($re1s);
}
$articleview = smarrayall($re1r);
$smarty->assign('article_dirs_view', $articleview); // 定义显示数组

/**
 +-------------------------------------------------------------------
 * 生成联系我们目录标签列表
 +-------------------------------------------------------------------
 * 目录调用标签：contact_dir 调用示例
 +-------------------------------------------------------------------
	<!--{section name=loop loop=$contact_dir}-->
	<A href="contact.php?cid=<!--{$contact_dir[loop].id}-->"><!--{$contact_dir[loop].cn_title}--></A>
	<!--{/section}--> 
 +-------------------------------------------------------------------
 */

// - 输出目录数据

$i = 0;
$re1s = $db->query("SELECT * FROM {$prefix}_contact where available=1 order by compositor asc,id asc limit 50");
while($re1r = $db->getarray($re1s)) {
	$i++;
	$re1r['i'] = $i;
	$contact_dir_array[] = smarrayall($re1r);
}
$smarty->assign('contact_dir', $contact_dir_array);

if(empty($_GET['cid'])) {
	$re2s = $db->query("SELECT * FROM {$prefix}_contact where available=1 order by compositor asc,id asc limit 1");
} else {
	$re2s = $db->query("SELECT * FROM {$prefix}_contact where id='{$_GET['cid']}' and available=1");
}
$re2r = $db->getarray($re2s);
$contactlist = smarrayall($re2r);
$smarty->assign('contact', $contactlist); // 定义联系我们显示数组


/**
 +-------------------------------------------------------------------
 * 生成客户服务目录标签列表
 +-------------------------------------------------------------------
 * 目录调用标签：service_dir 调用示例
 +-------------------------------------------------------------------
	<!--{section name=loop loop=$service_dir}-->
	<A href="service.php?sid=<!--{$service_dir[loop].id}-->"><!--{$service_dir[loop].cn_title}--></A>
	<!--{/section}--> 
 +-------------------------------------------------------------------
 */

// - 输出目录数据

$i = 0;
$re1s = $db->query("SELECT * FROM {$prefix}_service where available=1 order by compositor asc,id asc limit 50");
while($re1r = $db->getarray($re1s)) {
	$i++;
	$re1r['i'] = $i;
	$service_dir_array[] = smarrayall($re1r);
}
$smarty->assign('service_dir', $service_dir_array);

if(empty($_GET['sid'])) {
	$re2s = $db->query("SELECT * FROM {$prefix}_service where available=1 order by compositor asc,id asc limit 1");
} else {
	$re2s = $db->query("SELECT * FROM {$prefix}_service where id='{$_GET['sid']}' and available=1");
}
$re2r = $db->getarray($re2s);
$servicelist = smarrayall($re2r);
$smarty->assign('service', $servicelist); // 定义客户服务显示数组


/**
 +-------------------------------------------------------------------
 * 生成友情链接标签列表
 +-------------------------------------------------------------------
 * 目录调用标签：service_dir 调用示例
 +-------------------------------------------------------------------
	<!--{section name=loop loop=$service_dir}-->
	<A href="service.php?sid=<!--{$service_dir[loop].id}-->"><!--{$service_dir[loop].cn_title}--></A>
	<!--{/section}--> 
 +-------------------------------------------------------------------
 */

$re1s = $db->query("SELECT * FROM {$prefix}_link where available=1 order by compositor asc,id asc limit 50");
$link_dir_array = '';
while($re1r = $db->getarray($re1s)) {
	$i++;
	$re1r['i'] = $i;
	$link_dir_array[] = smarrayall($re1r);
}
$smarty->assign('link_item', $link_dir_array);


require_once('include_link.php');       // 调用友情链接标签


?>