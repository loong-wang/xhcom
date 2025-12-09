<?php
/* Smarty version 3.1.33, created on 2019-07-05 12:44:34
  from '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/service.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d1ed5b285f8d7_74833690',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ecdc3911598f3c019a4a978c60f4b06c985757b1' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/service.html',
      1 => 1562055130,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:model/uploadfile.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d1ed5b285f8d7_74833690 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/file/wwwroot/gzjuteng.cn/include/colib/plugins/modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
echo '<script'; ?>
 language="javascript" src="../include/fckeditor/fckeditor.js"><?php echo '</script'; ?>
>
</HEAD>
<BODY BGCOLOR=#FFFFFF LEFTMARGIN=0 TOPMARGIN=0>

<div class="col-xs-12 col-lg-10">

<ul class="nav nav-tabs">
<li <?php if ($_smarty_tpl->tpl_vars['act']->value == "list" || $_smarty_tpl->tpl_vars['id']->value) {?>class="active"<?php }?>><a href="weixin.php?model=service&act=list">管理</a></li>
<li <?php if ($_smarty_tpl->tpl_vars['act']->value == "ctrl" && !$_smarty_tpl->tpl_vars['id']->value) {?>class="active"<?php }?>><a href="weixin.php?model=service&act=ctrl">添加</a></li>
</ul>




<TABLE WIDTH=98% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
<TR>
    <TD HEIGHT=6></TD>
  </TR>
</TABLE>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "list") {?>
<div class="alert alert-danger">
注意事项：<BR />
1)：请确认该服务号(订阅号)已经成功认证；<br />
2)：请确认该服务号(订阅号)已设置了微信号；<Br />
3)：已在“功能插件”中开启了客服功能；<Br />
4)：发起邀请后，微信客户端(24小时内)确认后即可完成绑定；<Br />
5)：绑定后的客服帐号，<a target="_blank" href="https://mpkf.weixin.qq.com/">可以登录在线客服功能</a>
</div>

<div class="table-responsive panel-body">
<table class="table table-hover">
					<thead>
						<tr>
							<th >客服头像</th>
							<th >客服帐号<i></i></th>
							<th >客服昵称<i></i></th>
							<th >微信号</th>
							<th >操作</th>
						</tr>
</thead>
<tbody>
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr>
<td>


<img width="90" height="90" src="<?php echo insert_down_pic(array('filename' => $_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['kf_headimgurl']),$_smarty_tpl);?>" onerror="this.src='./resource/images/nopic.jpg'; this.title='图片未找到.'"  class="img-responsive img-thumbnail" />


</td>
<td><?php echo $_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['kf_account'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['kf_nick'];?>
</td>
<td><?php if ($_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['kf_wx']) {
echo $_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['kf_wx'];?>

<?php } elseif ($_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['invite_wx']) {?>
待绑定：<?php echo $_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['invite_wx'];?>
<Br />
绑定状态：<?php echo $_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['invite_status'];?>
<Br />
过期时间：<?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['invite_expire_time'],'%m-%d %H:%M');?>

<?php } else { ?>
未绑定
<?php }?></td>
<td class="manage-menu">
<?php if ($_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['invite_wx'] == '' && $_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['kf_wx'] == '') {?><a href="javascript:;;" onclick="show_prompt('<?php echo $_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['kf_account'];?>
');">绑定</a> <?php }?>
<a href="weixin.php?model=service&act=ctrl&id=<?php echo $_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['kf_id'];?>
&kfAccount=<?php echo $_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['kf_account'];?>
&nickname=<?php echo $_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['kf_nick'];?>
&kf_headimgurl=<?php echo $_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['kf_headimgurl'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">编辑</a> <a href="weixin.php?model=service&act=delconfirm&id=<?php echo $_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['kf_id'];?>
&kfAccount=<?php echo $_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['kf_account'];?>
&nickname=<?php echo $_smarty_tpl->tpl_vars['list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['kf_nick'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">删除</a>
</td>
</tr>
<?php
}
}
?>
</tbody>
</table>
</div>

<?php echo '<script'; ?>
 language="javascript">
function show_prompt(kf_account){  
    var value = prompt('请输入需绑定的客服人员微信号', '请输入微信号/QQ号/手机号');  
    if(value == null){  
    }else if(value == ''){  
        alert('请输入需绑定的客服人员微信号！');  
        show_prompt();  
    }else{
	    location.href="weixin.php?model=service&act=banging&kfAccount="+kf_account+"&invite_wx="+value;
    }  
}  

<?php echo '</script'; ?>
>
<?php }?>



<?php if ($_smarty_tpl->tpl_vars['act']->value == "ctrl") {?>
<form id="defaultForm" enctype="multipart/form-data" method="post" action="weixin.php?model=service&act=control&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">
<input name="id" value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" type="hidden" />
<div class="panel panel-default">
<div class="panel-heading">管理客服</div>
<div class="panel-body">	

<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">客服帐号：</label>
<div class="col-sm-4 col-xs-12">
<input class="form-control" name="kfAccount" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['kfAccount'];?>
" placeholder="账号前缀@公众号微信号" data-rule-required="true" data-msg-required="请输入客服帐号"   />
<span class="help-block"></span>
</div>
</div>



<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">客服昵称：</label>
<div class="col-sm-4 col-xs-12">
<input class="form-control" name="nickname" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['nickname'];?>
" data-rule-required="true" data-msg-required="请输入客服昵称"  />
<span class="help-block"></span>
</div>
</div>




<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">设置头像：</label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"kf_headimgurl",'showpic'=>true,'required'=>"请设置头像，格式为jpg"), 0, false);
?>
</div>


</div>
</div>
<div class="form-group clearfix" id="account">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input type="button" class="btn btn-danger" value="返回"  onclick='javascript:history.go(-1);' /> 
</div>
</form>


<?php }?>


</div>

<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
