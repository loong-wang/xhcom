<?php
/* Smarty version 3.1.33, created on 2019-07-17 11:04:16
  from '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_groups.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d2e903007b458_95329138',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3fc4519c42870a2723f0e3e5912a2d0701eccc06' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_groups.html',
      1 => 1562055021,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5d2e903007b458_95329138 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HTML><HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<title>right</title>
<link href="skins/default/images/css.css" rel="stylesheet" type="text/css">
<?php echo '<script'; ?>
 language="javascript" src="../include/ajax/jquery.pack.js"><?php echo '</script'; ?>
>
<SCRIPT language=JavaScript>
<!--
function check() {
	if (document.creat.username.value=="") {
		alert("请输入用户组名称！");
		document.creat.username.focus();
		return false;
	}
}

function echeck() {
	if (document.edit.username.value=="") {
		alert("请输入用户组名称！");
		document.edit.username.focus();
		return false;
	}
}
-->
</SCRIPT>
</HEAD>
<BODY BGCOLOR=#FFFFFF LEFTMARGIN=0 TOPMARGIN=0>
<TABLE WIDTH=98% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
<TR>
    <TD HEIGHT=6></TD>
  </TR>
</TABLE>
<?php if ($_smarty_tpl->tpl_vars['act']->value == "create") {?>
<TABLE WIDTH=98% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
  <TR>
    <TD WIDTH=100% HEIGHT=20><TABLE ALIGN=CENTER BGCOLOR=#C4C4C4 BORDER=0 CELLPADDING=0 CELLSPACING=0 WIDTH=100<?php echo '%>';?>
      <TR>
        <form name="creat" enctype="multipart/form-data" method="post" action="groups.php?act=createsave" onSubmit="return check()">
          <TD><TABLE BORDER=0 CELLPADDING=4 CELLSPACING=1 WIDTH=100<?php echo '%>';?>
            <TR>
              <TD HEIGHT=25 COLSPAN=2 VALIGN=BOTTOM BACKGROUND="skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><img src="../images/icons/group_add.gif" width="16" height="16"> 添加用户组 [ <a href="groups.php?act=list" class="style3"><font color="#666666">管理</font></a> ] </TD>
            </TR>
            <TR ALIGN=MIDDLE>
              <TD HEIGHT=22 ALIGN=RIGHT BACKGROUND="skins/default/images/bg.gif" bgcolor="#FFFFFF" CLASS=txt><div align="right">用户组名称：</div></TD>
              <TD width="720" ALIGN=LEFT BACKGROUND="skins/default/images/bg.gif" BGCOLOR=#FFFFFF CLASS=txt><input name="title" type="text" class="fmInput" id="title" style="width:320" size="40"></TD>
            </TR>
            <TR ALIGN=MIDDLE>
              <TD HEIGHT=22 ALIGN=RIGHT BACKGROUND="skins/default/images/bg.gif" bgcolor="#FFFFFF" CLASS=txt><div align="right">后台权限：</div></TD>
              <TD ALIGN=LEFT BACKGROUND="skins/default/images/bg.gif" BGCOLOR=#FFFFFF CLASS=txt><table width="98%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="17%"><input name="manager" type="checkbox" id="manager" value="1" />
                    后台管理 </td>
                  <td width="17%"><input name="setup" type="checkbox" id="setup" value="1" />                    
                    后台配置</td>
                  <td width="17%"><input name="skins" type="checkbox" id="skins" value="1" />
                    模板管理</td>
                  <td width="17%"><input name="backup" type="checkbox" id="backup" value="1" />
数据备份</td>
                  <td width="16%"><input name="include" type="checkbox" id="include" value="1" />
标签管理</td>
                  <td width="16%" height="25"><input name="groups" type="checkbox" id="groups" value="1" />
用户组管理 </td>
                </tr>
                <tr>
                  <td><input name="about" type="checkbox" id="about" value="1" /> 
                    关于我们</td>
                  <td><input name="news" type="checkbox" id="news" value="1" />
新闻管理 </td>
                  <td><input name="product" type="checkbox" id="product" value="1" />
                    产品管理</td>
                  <td><input name="case" type="checkbox" id="case" value="1" />
                    客户案例</td>
                  <td><input name="service" type="checkbox" id="service" value="1" />
客服中心 </td>
                  <td height="25"><input name="person" type="checkbox" id="person" value="1" />
诚聘英才 </td>
                </tr>
                <tr>
                  <td><input name="resource" type="checkbox" id="resource" value="1" />
                    资源信息</td>
                  <td><input name="contact" type="checkbox" id="contact" value="1" />
                    联系我们 </td>
                  <td><input name="user" type="checkbox" id="user" value="1" />
用户管理</td>
                  <td><input name="article" type="checkbox" id="article" value="1" />
                    文章管理</td>
                  <td><input name="down" type="checkbox" id="down" value="1" />
                    下载管理 </td>
                  <td height="25"><input name="photo" type="checkbox" id="photo" value="1" />
图片管理 </td>
                </tr>
                <tr>
                  <td><input name="stat" type="checkbox" id="stat" value="1" /> 
                    网站统计</td>
                  <td><input name="blog" type="checkbox" id="blog" value="1" />
                    企业博客 </td>
                  <td><input name="plugins" type="checkbox" id="plugins" value="1" />
                    插件管理</td>
                  <td><input name="mpb" type="checkbox" id="mpb" value="1" />
在线社区</td>
                  <td>&nbsp;</td>
                  <td height="25">&nbsp;</td>
                </tr>
              </table></TD>
            </TR>
            <TR ALIGN=MIDDLE>
              <TD width="107" HEIGHT=22 ALIGN=RIGHT BACKGROUND="skins/default/images/bg.gif" bgcolor="#FFFFFF" CLASS=txt></TD>
              <TD ALIGN=LEFT BACKGROUND="skins/default/images/bg.gif" BGCOLOR=#FFFFFF CLASS=txt><INPUT name="提交" TYPE=submit CLASS=fmButton VALUE="确认">
                &nbsp;
                <INPUT TYPE=RESET VALUE="重置" CLASS=fmButton></TD>
            </TR>
          </TABLE></TD>
        </form>
      </TR>
    </TABLE></TD>
  </TR>
</TABLE>
<table width="98%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="16" class="a">&nbsp;</td>
  </tr>
  <tr>
    <td height="22" class="a"><font color="#A87E00">※ 请务必填写用户组名称。 </font></td>
  </tr>
</table>
<?php }
if ($_smarty_tpl->tpl_vars['act']->value == "list") {?>
<table width="98%" height="10" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td></td>
  </tr>
</table>

<table width="98%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td width="100%" height="20"><TABLE align=center bgColor=#c4c4c4 border=0 cellPadding=0 cellSpacing=0 width="100%">
      <TBODY>
        <TR>
          <TD>
		 
		  <TABLE width="100%" border=0 cellPadding=4 cellSpacing=1 class="txt">
		   <form action=groups.php?act=groupconfirm method=post>
            <TBODY>
              <TR id=cat>
                <TD height="20" valign="bottom" background="skins/default/images/cat.gif" bgColor=#f1f1f1 class="txt"><img src="../images/icons/group.gif" width="16" height="16" /> 用户组管理 [ <a href="groups.php?act=create" class="style3"><font color="#666666">添加</font></a> ] 
                  <div align="center" class="txt"></div>                  <div align="center"></div></TD>
                <TD width="12%" valign="bottom" background="skins/default/images/cat.gif" bgColor=#f1f1f1 class="txt"><div align="center" class="txt"><font color="#666666"><strong>管理</strong></font></div>                  
                  <div align="center"></div></TD>
                </TR>
             <?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['groups_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
			  <TR align=middle>
                <TD height="22" align=left background="skins/default/images/bg.gif" bgColor=#ffffff>
				<div align="left"><?php echo $_smarty_tpl->tpl_vars['groups_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
</div>
                  <div align="center"></div>
                  <div align="center">
                    <font color="#666666">                  </font></div>
                  <div align="center"></div>                  <div align="center"></div></TD>
                <TD align=center background="skins/default/images/bg.gif" bgColor=#ffffff><div align="center"><FONT COLOR="#0066ff"><?php if ($_smarty_tpl->tpl_vars['groups_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'] > 1) {?><a href="groups.php?act=edit&id=<?php echo $_smarty_tpl->tpl_vars['groups_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
"><img src="skins/default/images/edit_inline.gif" width="12" height="12" border="0"></a><?php }?></font> <FONT COLOR="#0066ff"><?php if ($_smarty_tpl->tpl_vars['groups_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'] > 5) {?><a href="groups.php?act=delconfirm&id=<?php echo $_smarty_tpl->tpl_vars['groups_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
"><img src="skins/default/images/close_dashboard.gif" width="12" height="12" border="0"></a><?php }?></font></div>                  
                <div align="center"></div></TD>
                </TR>
			 <?php
}
}
?><TR align=middle>
                  <TD colspan="2" align=middle background="skins/default/images/bg.gif" bgColor=#ffffff></TD>
                </TR>
            </TBODY>
			</form>
          </TABLE>		  
		  </TD>
        </TR>
      </TBODY>
    </TABLE></td>
  </tr>
</table>


<table width="98%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="16" class="a">&nbsp;</td>
  </tr>
  <tr>
    <td height="22" class="a">&nbsp;</td>
  </tr>
</table>
<?php }?>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "edit") {?>
<TABLE WIDTH=98% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
  <TR>
    <TD WIDTH=100% HEIGHT=20><TABLE ALIGN=CENTER BGCOLOR=#C4C4C4 BORDER=0 CELLPADDING=0 CELLSPACING=0 WIDTH=100<?php echo '%>';?>
      <TR>
        <form name="edit" enctype="multipart/form-data" method="post" action="groups.php?act=editsave" onSubmit="return echeck()">
          <TD><TABLE BORDER=0 CELLPADDING=4 CELLSPACING=1 WIDTH=100<?php echo '%>';?>
            <TR>
              <TD HEIGHT=25 COLSPAN=2 VALIGN=BOTTOM BACKGROUND="skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><img src="../images/icons/group.gif" width="16" height="16" /> 编辑用户组 [ <a href="groups.php?act=list" class="style3"><font color="#666666">管理</font></a> ] </TD>
            </TR>
            <TR ALIGN=MIDDLE>
              <TD width="172" HEIGHT=22 ALIGN=RIGHT BACKGROUND="skins/default/images/bg.gif" bgcolor="#FFFFFF" CLASS=txt><div align="right">用户组名称：</div></TD>
              <TD width="1125" ALIGN=LEFT BACKGROUND="skins/default/images/bg.gif" BGCOLOR=#FFFFFF CLASS=txt>
			  <input name="title" type="text" class="fmInput" id="title" style="width:320" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['title'];?>
" size="40" />
                <input name="id" type="hidden" id="id" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['id'];?>
" /></TD>
            </TR>
            <tr align="MIDDLE">
              <td height="22" align="right" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="right">后台权限：</div></td>
              <td align="left" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><table width="98%" border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td width="17%"><input name="manager" type="checkbox" id="manager" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['manager'] == 1) {?>checked<?php }?> />					
                      后台管理 </td>
                    <td width="17%"><input name="setup" type="checkbox" id="setup" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['setup'] == 1) {?>checked<?php }?> />
                      后台配置</td>
                    <td width="17%"><input name="skins" type="checkbox" id="skins" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['skins'] == 1) {?>checked<?php }?> />
                      模板管理</td>
                    <td width="17%"><input name="backup" type="checkbox" id="backup" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['backup'] == 1) {?>checked<?php }?> />
                      数据备份</td>
                    <td width="16%"><input name="include" type="checkbox" id="include" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['include'] == 1) {?>checked<?php }?> />
                      标签管理</td>
                    <td width="16%" height="25"><input name="groups" type="checkbox" id="groups" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['groups'] == 1) {?>checked<?php }?> />
                      用户组管理</td>
                  </tr>
                  <tr>
                    <td><input name="about" type="checkbox" id="about" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['about'] == 1) {?>checked<?php }?> />
                      关于我们</td>
                    <td><input name="news" type="checkbox" id="news" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['news'] == 1) {?>checked<?php }?> />
                      新闻管理 </td>
                    <td><input name="product" type="checkbox" id="product" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['product'] == 1) {?>checked<?php }?> />
                      产品管理</td>
                    <td><input name="case" type="checkbox" id="case" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['case'] == 1) {?>checked<?php }?> />
                      客户案例</td>
                    <td><input name="service" type="checkbox" id="service" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['service'] == 1) {?>checked<?php }?> />
                      客服中心 </td>
                    <td height="25"><input name="person" type="checkbox" id="person" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['person'] == 1) {?>checked<?php }?> />
                      诚聘英才 </td>
                  </tr>
                  <tr>
                    <td><input name="resource" type="checkbox" id="resource" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['resource'] == 1) {?>checked<?php }?> />
                      资源信息</td>
                    <td><input name="contact" type="checkbox" id="contact" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['contact'] == 1) {?>checked<?php }?> />
                      联系我们 </td>
                    <td><input name="user" type="checkbox" id="user" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['user'] == 1) {?>checked<?php }?> />
                      用户管理</td>
                    <td><input name="article" type="checkbox" id="article" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['article'] == 1) {?>checked<?php }?> />
                      文章管理</td>
                    <td><input name="down" type="checkbox" id="down" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['down'] == 1) {?>checked<?php }?> />
                      下载管理 </td>
                    <td height="25"><input name="photo" type="checkbox" id="photo" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['photo'] == 1) {?>checked<?php }?> />
                      图片管理</td>
                  </tr>
                  <tr>
                    <td><input name="stat" type="checkbox" id="stat" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['stat'] == 1) {?>checked<?php }?> />
                      网站统计</td>
                    <td><input name="blog" type="checkbox" id="blog" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['blog'] == 1) {?>checked<?php }?> />
                      企业博客</td>
                    <td><input name="mpb" type="checkbox" id="mpb" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['mpb'] == 1) {?>checked<?php }?> />
                      在线社区</td>
                    <td><input name="plugins" type="checkbox" id="plugins" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['plugins'] == 1) {?>checked<?php }?> />
                      插件管理</td>
                    <td>&nbsp;</td>
                    <td height="25">&nbsp;</td>
                  </tr>
              </table></td>
            </tr>
            
            <TR ALIGN=MIDDLE>
              <TD width="172" HEIGHT=22 ALIGN=RIGHT BACKGROUND="skins/default/images/bg.gif" bgcolor="#FFFFFF" CLASS=txt></TD>
              <TD ALIGN=LEFT BACKGROUND="skins/default/images/bg.gif" BGCOLOR=#FFFFFF CLASS=txt><INPUT name="提交" TYPE=submit CLASS=fmButton VALUE="确认">
                &nbsp;
                <INPUT TYPE=RESET VALUE="重置" CLASS=fmButton></TD>
            </TR>
          </TABLE></TD>
        </form>
      </TR>
    </TABLE></TD>
  </TR>
</TABLE>
<table width="98%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="16" class="a">&nbsp;</td>
  </tr>
  <tr>
    <td height="22" class="a"><font color="#A87E00">※ 请务必填写用户组名称。 </font></td>
  </tr>
</table>
<?php }?>
<table width="98%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="22" class="a"><font color="#A87E00">※ Processed in  <?php echo $_smarty_tpl->tpl_vars['ptime']->value;?>
 second(s) </font></td>
  </tr>
</table>
<p>&nbsp;</p>
</BODY></HTML><?php }
}
