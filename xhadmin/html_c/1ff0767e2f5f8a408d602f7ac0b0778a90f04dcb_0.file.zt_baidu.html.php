<?php
/* Smarty version 3.1.33, created on 2019-07-20 13:40:16
  from '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_baidu.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d32a940061ef0_93401036',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '1ff0767e2f5f8a408d602f7ac0b0778a90f04dcb' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_baidu.html',
      1 => 1563526725,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d32a940061ef0_93401036 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</HEAD>
<BODY >



<div class="col-xs-12 col-lg-10">
<ul class="nav nav-tabs">
		<li class="active"><a href="javascript:;;"><i class="icon-user"></i> 移动网页加速</a></li>	</ul>
<div class="main">
<form id="defaultForm" name="setupsave" method="post" action="baidu.php?act=setupsave" enctype="multipart/form-data">


<div class="alert alert-danger">
在 MIP-Cache 中：<BR />
1)：页面的缓存时间为52分钟-5天（由该页面用户点击量和站点本身稳定性决定）。<br />
2)：图片缓存时间为10天。<Br />
3)：MIP-JS 组件文件的缓存时间为10分钟。<Br />
</div>

<div class="panel panel-default">
			<div class="panel-heading">
				通用设置
			</div>	
<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">开启功能</label>
<div class="col-sm-9 col-xs-12">
<select name="mip_active"  id="mip_active" class="form-control">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['mip_active'] == 1) {?>selected="selected"<?php }?>>是</option>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['mip_active'] == 0) {?>selected="selected"<?php }?>>否</option>
</select>
<span class="help-block"><?php if ($_smarty_tpl->tpl_vars['edit']->value['mip_active'] == 1) {?>预览地址：<a target="_blank" href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/mip/"><?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/mip/</a><?php }?>
</span>
</div>
</div>
</div>


<div class="extra_type <?php if ($_smarty_tpl->tpl_vars['edit']->value['mip_active'] == 0) {?>hide<?php }?>">
<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">推送接口</label>
<div class="col-sm-9 col-xs-12">
<input name="mip_push_url" type="text" class="form-control" id="mip_push_url" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['mip_push_url'];?>
" data-rule-required="true" data-msg-required="推送接口必须填写" />
<span class="help-block">此接口数据非技术人员勿操作。</span>
</div>
</div>
</div>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">百度统计Token</label>
<div class="col-sm-9 col-xs-12">
<input name="mip_stats_token" type="text" class="form-control" id="mip_stats_token" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['mip_stats_token'];?>
" />
<span class="help-block">如不需要，可留空；<br />
需要从百度统计代码中分析出Token，非技术人员勿操作。</span>
</div>
</div>
</div>
</div>



</div>



<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input type="hidden" name="token" value="56fde7ce" />
</div>





</form>
<?php echo '<script'; ?>
 language="javascript">
$('[name="mip_active"]').change(function(){
           if($(this).val()==1){
		   $(".extra_type").removeClass("hide");
		   }else{
		   $(".extra_type").addClass("hide");
		   }
    })
<?php echo '</script'; ?>
>
</div>
</div>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
