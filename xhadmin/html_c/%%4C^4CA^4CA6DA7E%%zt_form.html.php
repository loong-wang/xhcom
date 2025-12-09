<?php /* Smarty version 2.6.16, created on 2017-06-17 16:16:41
         compiled from skins/default/zt_form.html */ ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "skins/default/script.html", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<!--根据用户选择是否调用可视化代码库-->
<?php if ($this->_tpl_vars['html'] == 1 || $this->_tpl_vars['html'] == 2): ?>
<script language="javascript" src="../include/fckeditor/fckeditor.js"></script>
<?php endif; ?>


<script src="js/date-time/bootstrap-datepicker.min.js"></script>
<script src="js/date-time/bootstrap-timepicker.min.js"></script>
<link rel="stylesheet" href="skins/default/images/datepicker.css" />
<link rel="stylesheet" href="skins/default/images/bootstrap-timepicker.css" />



</HEAD>
<BODY>
<div class="col-xs-12 col-lg-10">
<ul class="nav nav-tabs">
<li <?php if ($this->_tpl_vars['act'] != 'create'): ?>class="active"<?php endif; ?>><a href="javascript:;;"><?php echo $this->_tpl_vars['view']['fname']; ?>
</a></li>
</ul>



<?php if ($this->_tpl_vars['act'] == 'list'): ?>
<FORM id="defaultForm" name="templetser" action="" method="get" target="_blank">
<input name="act" type="hidden" id="act" value="excle">
<input name="fid" type="hidden" id="fid" value="<?php echo $this->_tpl_vars['view']['fid']; ?>
">
<div class="panel panel-info">
<div class="panel-heading">数据导出</div>
<div class="panel-body">




<div class="form-group clearfix">
                <label for="dtp_input2" class="col-md-2 control-label pull-left">筛选时间段</label>
                <div class="form_date input-group date col-md-2 pull-left">
                    <input name="stime" class="date-picker form-control" size="16" type="text" value="" readonly  data-date-format="yyyy-mm-dd"  data-rule-required="true" data-msg-required="请选择初始日期">
                </div>
				<label for="dtp_input2" class="pull-left control-label">&nbsp;&nbsp;-&nbsp;&nbsp;</label>
                <div class="form_date input-group date col-md-2 pull-left">
                    <input name="etime" class="date-picker form-control" size="16" type="text" value="" readonly  data-date-format="yyyy-mm-dd"  data-rule-required="true" data-msg-required="请选择结束日期">
                </div>
				<div class="pull-left col-xs-12 col-sm-3 col-lg-2"><button class="btn btn-default"><i class="fa fa-search"></i> 导出EXCLE</button></div>
</div>



</div>
</div>
</FORM>



<form action="form.php?act=groupconfirm&url=<?php echo $this->_tpl_vars['url']; ?>
" method="post">
<div class="cleatfix">
			<div class="panel panel-info">
		<div class="panel-heading">表单内容</div>
		<div class="panel-body">
<div class="table-responsive panel-body">
<table class="table table-hover">
					<thead>
						<tr>
						<th style="width:30px"></th>
							<th style="width:50px" class="row-hover">ID<i></i></th>
							<th>内容<i></i></th>
							<th style="width:130px;">时间<i></i></th>
							<th style="width:100px;">操作</th>
						</tr>


		
		
			</thead>
					<tbody>
 <?php unset($this->_sections['loop']);
$this->_sections['loop']['name'] = 'loop';
$this->_sections['loop']['loop'] = is_array($_loop=$this->_tpl_vars['form_list']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['loop']['show'] = true;
$this->_sections['loop']['max'] = $this->_sections['loop']['loop'];
$this->_sections['loop']['step'] = 1;
$this->_sections['loop']['start'] = $this->_sections['loop']['step'] > 0 ? 0 : $this->_sections['loop']['loop']-1;
if ($this->_sections['loop']['show']) {
    $this->_sections['loop']['total'] = $this->_sections['loop']['loop'];
    if ($this->_sections['loop']['total'] == 0)
        $this->_sections['loop']['show'] = false;
} else
    $this->_sections['loop']['total'] = 0;
if ($this->_sections['loop']['show']):

            for ($this->_sections['loop']['index'] = $this->_sections['loop']['start'], $this->_sections['loop']['iteration'] = 1;
                 $this->_sections['loop']['iteration'] <= $this->_sections['loop']['total'];
                 $this->_sections['loop']['index'] += $this->_sections['loop']['step'], $this->_sections['loop']['iteration']++):
$this->_sections['loop']['rownum'] = $this->_sections['loop']['iteration'];
$this->_sections['loop']['index_prev'] = $this->_sections['loop']['index'] - $this->_sections['loop']['step'];
$this->_sections['loop']['index_next'] = $this->_sections['loop']['index'] + $this->_sections['loop']['step'];
$this->_sections['loop']['first']      = ($this->_sections['loop']['iteration'] == 1);
$this->_sections['loop']['last']       = ($this->_sections['loop']['iteration'] == $this->_sections['loop']['total']);
?>
<tr>
<td><input name="moderate[]" type="checkbox" id="moderate" value="<?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['id']; ?>
"></td>
<td><?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['id']; ?>
</td>
<td><?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['content']; ?>
</td>
<td><?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['addtime']; ?>
</td>

<td class="manage-menu"><a href="form.php?act=delconfirm&id=<?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['id']; ?>
&url=<?php echo $this->_tpl_vars['url']; ?>
">删除</a></td>
</tr>
<?php endfor; endif; ?>
				
</tbody>
				</table>
			</div>
</div>
</div></div>

<input name="button" type="button" class="btn btn-primary col-lg-1" value="全选"  onclick='CheckAll(this.form,3)'>
<input type="submit" class="btn btn-danger" value="提交" /> 
<input name="operation" type="radio" value="del" checked="checked" /><font color="#FF5B5B"> 删除</font>
<div class="pull-right"><?php echo $this->_tpl_vars['page']; ?>
</div>

</form>


<?php endif; ?>

<?php if ($this->_tpl_vars['act'] == 'edit'): ?>



<form id="defaultForm" name="edit" enctype="multipart/form-data" method="post" action="contact.php?act=editsave&url=<?php echo $this->_tpl_vars['url']; ?>
" onSubmit="return echeck()">
<input name="id" type="hidden" id="id" value="<?php echo $this->_tpl_vars['id']; ?>
" />
<div class="panel panel-default">
<div class="panel-heading">编辑首页横幅</div>
			<div class="panel-body">
			
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#73C7F4">(<?php echo $this->_tpl_vars['setup']['cn_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="cn_title" type="text" class="form-control" id="cn_title"  value="<?php echo $this->_tpl_vars['edit']['cn_title']; ?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>

<?php if ($this->_tpl_vars['tk'] == 1): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#9A6801">(<?php echo $this->_tpl_vars['setup']['tk_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="tk_title" type="text" class="form-control" id="tk_title"  value="<?php echo $this->_tpl_vars['edit']['tk_title']; ?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>
<?php endif; ?>


<?php if ($this->_tpl_vars['en'] == 1): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#006666">(<?php echo $this->_tpl_vars['setup']['en_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="en_title" type="text" class="form-control" id="en_title" value="<?php echo $this->_tpl_vars['edit']['en_title']; ?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>
<?php endif; ?>

<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">链接：</label>
<div class="col-sm-9 col-xs-12">
<input name="link" type="text" class="form-control" id="link"  value="<?php echo $this->_tpl_vars['edit']['link']; ?>
" data-rule-required="true" data-msg-required="请输入链接"   />
<span class="help-block">使用外部链接请填写</span>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">排序：</label>
<div class="col-sm-9 col-xs-12">
<input name="compositor" type="text" class="form-control" id="compositor" value="<?php echo $this->_tpl_vars['edit']['compositor']; ?>
"  />
<span class="help-block">最大6位整数，升序排列,支持负数</span>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">是否显示</label>
<div class="col-sm-9 col-xs-12">
<select name="available"  class="form-control" id="available">
<option value="1" <?php if ($this->_tpl_vars['edit']['available'] == 1): ?>selected<?php endif; ?>>显示</option>
<option value="0" <?php if ($this->_tpl_vars['edit']['available'] == 0): ?>selected<?php endif; ?>>不显示</option>
</select>
<span class="help-block"></span>
</div>
</div>





<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">图片： <font color="#73C7F4">(<?php echo $this->_tpl_vars['setup']['cn_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="cn_pic" type="file" class="form-control" id="cn_pic" size="50" onchange="PreviewImage(this,'imgView_cn','divNewPreview_cn')"/>
<div class="input-group " style="margin-top:.5em;">
<img src="<?php if ($this->_tpl_vars['edit']['cn_pic'] != ''): ?>../upload/system/<?php echo $this->_tpl_vars['edit']['cn_pic'];  else: ?>./resource/images/nopic.jpg<?php endif; ?>" onerror="this.src='./resource/images/nopic.jpg'; this.title='图片未找到.'" class="img-responsive img-thumbnail"  width="150" id="imgView_cn" />
<div id="divNewPreview_cn"></div>
</div>
<span class="help-block"></span>
</div>
</div>


<?php if ($this->_tpl_vars['tk'] == 1): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">图片： <font color="#006666">(<?php echo $this->_tpl_vars['setup']['tk_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="tk_pic" type="file" class="form-control" id="tk_pic" size="50" onchange="PreviewImage(this,'imgView_tk','divNewPreview_tk')"/>
<div class="input-group " style="margin-top:.5em;">
<img src="<?php if ($this->_tpl_vars['edit']['tk_pic'] != ''): ?>../upload/system/<?php echo $this->_tpl_vars['edit']['tk_pic'];  else: ?>./resource/images/nopic.jpg<?php endif; ?>" onerror="this.src='./resource/images/nopic.jpg'; this.title='图片未找到.'" class="img-responsive img-thumbnail"  width="150" id="imgView_tk" />
<div id="divNewPreview_tk"></div>
</div>
<span class="help-block"></span>
</div>
</div>
<?php endif; ?>
<?php if ($this->_tpl_vars['tk'] == 1): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">图片： <font color="#9A6801">(<?php echo $this->_tpl_vars['setup']['en_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="en_pic" type="file" class="form-control" id="en_pic" size="50" onchange="PreviewImage(this,'imgView_en','divNewPreview_en')"/>
<div class="input-group " style="margin-top:.5em;">
<img src="<?php if ($this->_tpl_vars['edit']['en_pic'] != ''): ?>../upload/system/<?php echo $this->_tpl_vars['edit']['en_pic'];  else: ?>./resource/images/nopic.jpg<?php endif; ?>" onerror="this.src='./resource/images/nopic.jpg'; this.title='图片未找到.'" class="img-responsive img-thumbnail"  width="150" id="imgView_en" />
<div id="divNewPreview_en"></div>
</div>
<span class="help-block"></span>
</div>
</div>
<?php endif; ?>
</div></div>
<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
</div>
</form>
<?php endif; ?>
<?php if ($this->_tpl_vars['act'] == 'view'): ?>
<?php endif; ?>
</div>
<script type="text/javascript">
$(document).ready(function() {   
$('.date-picker').datepicker();
});
</script>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "skins/default/bottom.html", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
</BODY></HTML>