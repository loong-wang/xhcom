<?php /* Smarty version 2.6.16, created on 2017-06-17 16:16:36
         compiled from skins/default/zt_product_dir.html */ ?>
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
<!--根据用户选择是否调用可视化代码库-->
<script language="javascript" src="js/jquery-1.83.js"></script>
<SCRIPT language=JavaScript>
var extendval='';

function CheckAll(form){
	for (var i=0;i<form.elements.length-5;i++){
		var e = form.elements[i];
		e.checked == true ? e.checked = false : e.checked = true;
	}
}
-->
</SCRIPT>
<script language="javascript">
function show(obj,txt,page){
$(obj).parent().siblings('.load_ajax').html('<img src="images/ui-anim_basic_16x16.gif">');
if(typeof(page) == "undefined"){
type=$("#type").val();
}else{
type=page;
}
$.ajax({
type: "POST",
url: "product_dir.php?act=tempalte&offset="+txt+"&type="+type,
data: "",
success: function(msg){
$(obj).parent().siblings('.load_ajax').html(msg);
htmlfile=$("#"+txt).val();
$("input[type=radio][name='"+txt+"audio'][value='"+htmlfile+"']").attr("checked",'checked');
}
});
}

function fill_input(obj,tar){
$('#'+tar).val($(obj).val());
}
</script>
</HEAD>
<BODY>



<div class="col-xs-12 col-lg-10">
<ul class="nav nav-tabs">
<li <?php if ($this->_tpl_vars['act'] != 'create'): ?>class="active"<?php endif; ?>><a href="product_dir.php?act=list">管理</a></li>
<?php if ($this->_tpl_vars['admin'] == 1): ?><li <?php if ($this->_tpl_vars['act'] == 'create'): ?>class="active"<?php endif; ?>><a href="product_dir.php?act=create">添加</a></li><?php endif; ?>
</ul>




<?php if ($this->_tpl_vars['act'] == 'create'): ?>
<form id="defaultForm" name="create" enctype="multipart/form-data" method="post" action="product_dir.php?act=createsave" onSubmit="return echeck()">
<input name="did" type="hidden" id="did" value="<?php echo $this->_tpl_vars['did']; ?>
" />
<div class="panel panel-default">
<div class="panel-heading">添加信息目录</div>
<div class="panel-body">

<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">上级目录</label>
<div class="col-sm-9 col-xs-12">
<?php if ($this->_tpl_vars['did'] != ""): ?>
<?php echo $this->_tpl_vars['cn_title']; ?>

<?php else: ?>
<input name="did" type="hidden" id="did" value="<?php echo $this->_tpl_vars['did']; ?>
" />
<select name="did"  class="form-control" id="did">
<option value="0" <?php if ($this->_tpl_vars['edit']['did'] == 0): ?>selected<?php endif; ?>>根目录</option>                  
<?php unset($this->_sections['loop']);
$this->_sections['loop']['name'] = 'loop';
$this->_sections['loop']['loop'] = is_array($_loop=$this->_tpl_vars['product_dir_list']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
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
<option value="<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['id']; ?>
" <?php if ($this->_tpl_vars['edit']['did'] == $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['id']): ?>selected<?php endif; ?>>--<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['cn_title']; ?>
</option>
<?php unset($this->_sections['loop2']);
$this->_sections['loop2']['name'] = 'loop2';
$this->_sections['loop2']['loop'] = is_array($_loop=$this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['loop2']['show'] = true;
$this->_sections['loop2']['max'] = $this->_sections['loop2']['loop'];
$this->_sections['loop2']['step'] = 1;
$this->_sections['loop2']['start'] = $this->_sections['loop2']['step'] > 0 ? 0 : $this->_sections['loop2']['loop']-1;
if ($this->_sections['loop2']['show']) {
    $this->_sections['loop2']['total'] = $this->_sections['loop2']['loop'];
    if ($this->_sections['loop2']['total'] == 0)
        $this->_sections['loop2']['show'] = false;
} else
    $this->_sections['loop2']['total'] = 0;
if ($this->_sections['loop2']['show']):

            for ($this->_sections['loop2']['index'] = $this->_sections['loop2']['start'], $this->_sections['loop2']['iteration'] = 1;
                 $this->_sections['loop2']['iteration'] <= $this->_sections['loop2']['total'];
                 $this->_sections['loop2']['index'] += $this->_sections['loop2']['step'], $this->_sections['loop2']['iteration']++):
$this->_sections['loop2']['rownum'] = $this->_sections['loop2']['iteration'];
$this->_sections['loop2']['index_prev'] = $this->_sections['loop2']['index'] - $this->_sections['loop2']['step'];
$this->_sections['loop2']['index_next'] = $this->_sections['loop2']['index'] + $this->_sections['loop2']['step'];
$this->_sections['loop2']['first']      = ($this->_sections['loop2']['iteration'] == 1);
$this->_sections['loop2']['last']       = ($this->_sections['loop2']['iteration'] == $this->_sections['loop2']['total']);
?>
<option value="<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['id']; ?>
" <?php if ($this->_tpl_vars['edit']['did'] == $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['id']): ?>selected<?php endif; ?>>------<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['cn_title']; ?>
</option>
<?php unset($this->_sections['loop3']);
$this->_sections['loop3']['name'] = 'loop3';
$this->_sections['loop3']['loop'] = is_array($_loop=$this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['loop3']['show'] = true;
$this->_sections['loop3']['max'] = $this->_sections['loop3']['loop'];
$this->_sections['loop3']['step'] = 1;
$this->_sections['loop3']['start'] = $this->_sections['loop3']['step'] > 0 ? 0 : $this->_sections['loop3']['loop']-1;
if ($this->_sections['loop3']['show']) {
    $this->_sections['loop3']['total'] = $this->_sections['loop3']['loop'];
    if ($this->_sections['loop3']['total'] == 0)
        $this->_sections['loop3']['show'] = false;
} else
    $this->_sections['loop3']['total'] = 0;
if ($this->_sections['loop3']['show']):

            for ($this->_sections['loop3']['index'] = $this->_sections['loop3']['start'], $this->_sections['loop3']['iteration'] = 1;
                 $this->_sections['loop3']['iteration'] <= $this->_sections['loop3']['total'];
                 $this->_sections['loop3']['index'] += $this->_sections['loop3']['step'], $this->_sections['loop3']['iteration']++):
$this->_sections['loop3']['rownum'] = $this->_sections['loop3']['iteration'];
$this->_sections['loop3']['index_prev'] = $this->_sections['loop3']['index'] - $this->_sections['loop3']['step'];
$this->_sections['loop3']['index_next'] = $this->_sections['loop3']['index'] + $this->_sections['loop3']['step'];
$this->_sections['loop3']['first']      = ($this->_sections['loop3']['iteration'] == 1);
$this->_sections['loop3']['last']       = ($this->_sections['loop3']['iteration'] == $this->_sections['loop3']['total']);
?>
<option value="<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['id']; ?>
" <?php if ($this->_tpl_vars['edit']['did'] == $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['id']): ?>selected<?php endif; ?>>---------<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['cn_title']; ?>
</option>
<?php endfor; endif; ?>
<?php endfor; endif; ?>
<?php endfor; endif; ?>
</select>
<?php endif; ?>
<span class="help-block"></span>
</div>
</div>

<div class="form-group clearfix hide">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">选择模型</label>
<div class="col-sm-3">
<select name="type" class="form-control" id="type" onchange="hidesome()">
<option value="info" <?php if ($this->_tpl_vars['type'] == 'info'): ?>selected<?php endif; ?>>单页</option>
<option value="news" <?php if ($this->_tpl_vars['type'] == 'news'): ?>selected<?php endif; ?>>新闻</option>
<option value="pic" <?php if ($this->_tpl_vars['type'] == 'pic'): ?>selected<?php endif; ?>>图片</option>
<option value="down" <?php if ($this->_tpl_vars['type'] == 'down'): ?>selected="selected"<?php endif; ?>>下载</option>
</select>
</div>
<?php if ($this->_tpl_vars['edit']['did'] == 0): ?>
<label class="col-xs-12 col-sm-3 col-md-2 control-label">导航二级</label>
<div class="col-sm-3">
<select name="showsub" class="form-control" id="showsub">
<option value="0" >否</option>
<option value="1" selected>是</option>
</select>
</div>
<?php endif; ?>
</div>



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



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#006666">(<?php echo $this->_tpl_vars['setup']['en_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="en_title" type="text" class="form-control" id="en_title" value="<?php echo $this->_tpl_vars['edit']['en_title']; ?>
" />
<span class="help-block"></span>
</div>
</div>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">路由设置：</label>
<div class="col-sm-9 col-xs-12">
<input name="route" type="text" class="form-control" id="route"  value="<?php echo $this->_tpl_vars['edit']['route']; ?>
"  />
<span class="help-block">留空则自动生成</span>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">跳转链接：</label>
<div class="col-sm-9 col-xs-12">
<input name="url" type="text" class="form-control" id="url"  value="<?php echo $this->_tpl_vars['edit']['url']; ?>
"  />
<span class="help-block">不需跳转请留空</span>
</div>
</div>


<span id="mod_extend ">
<div class="form-group hide" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">封面页：</label>
<div class="col-sm-9 col-xs-12">
<input name="extend" type="text" class="form-control" id="extend"  value="<?php echo $this->_tpl_vars['extend']; ?>
"  />
<span class="help-block"></span>
</div>
</div>
</span>

<span id="mod_pagepage">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">内容页：</label>
<div class="col-sm-9 col-xs-12">
<input name="pagepage" type="text" class="form-control" id="pagepage"  value="<?php echo $this->_tpl_vars['pagepage']; ?>
"   />
<span class="help-block"></span>
</div>
</div>
</span>



<span id="mod_pagesize">
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">列表分页：</label>
<div class="col-sm-2">
<div class="input-group">
<input name="pagesize" type="text" class="form-control" id="pagesize"  value="<?php echo $this->_tpl_vars['edit']['pagesize']; ?>
"   /><span class="input-group-addon">/页</span>
</div>
<span class="help-block"></span>
</div>
</div>
</span>


<span id="mod_addonselect">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">左侧挂接</label>
<div class="col-sm-9 col-xs-12">
<select name="addons" class="form-control" onchange="inputchang();">	
<option  value="0" >请选择</option>                  
<?php unset($this->_sections['loop']);
$this->_sections['loop']['name'] = 'loop';
$this->_sections['loop']['loop'] = is_array($_loop=$this->_tpl_vars['product_dir_top']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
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
<option value="<?php echo $this->_tpl_vars['product_dir_top'][$this->_sections['loop']['index']]['id']; ?>
" <?php if ($this->_tpl_vars['product_dir_top'][$this->_sections['loop']['index']]['id'] == $this->_tpl_vars['edit']['addons']): ?>selected="selected"<?php endif; ?>>--<?php echo $this->_tpl_vars['product_dir_top'][$this->_sections['loop']['index']]['cn_title']; ?>
</option>
<?php endfor; endif; ?>
</select>
<span class="help-block"></span>
</div>
</div>
</span>



<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">排序：</label>
<div class="col-sm-3">
<input name="compositor" type="text" class="form-control" id="compositor" value="0"  />
<span class="help-block">最大6位整数，升序排列,支持负数</span>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">是否显示</label>
<div class="col-sm-9 col-xs-12">
<select name="available"  class="form-control" id="available">
<option value="1" selected>显示</option>
<option value="0" >不显示</option>
</select>
<span class="help-block"></span>
</div>
</div>





<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">目录图片：</label>
<div class="col-sm-9 col-xs-12">
<input name="pic" type="file" class="form-control" id="pic" size="50" onchange="PreviewImage(this,'imgView','divNewPreview')"/>
<div class="input-group " style="margin-top:.5em;">
<img src="<?php if ($this->_tpl_vars['edit']['pic'] != ''): ?>../upload/system/<?php echo $this->_tpl_vars['edit']['pic'];  else: ?>./resource/images/nopic.jpg<?php endif; ?>" onerror="this.src='./resource/images/nopic.jpg'; this.title='图片未找到.'" class="img-responsive img-thumbnail"  width="150" id="imgView" />
<div id="divNewPreview"></div>
</div>
<span class="help-block"></span>
</div>
</div>




<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">小图片：</label>
<div class="col-sm-9 col-xs-12">
<input name="smpic" type="file" class="form-control" id="smpic" size="50" onchange="PreviewImage(this,'imgView_smpic','divNewPreview_smpic')"/>
<div class="input-group " style="margin-top:.5em;">
<img src="<?php if ($this->_tpl_vars['edit']['smpic'] != ''): ?>../upload/system/<?php echo $this->_tpl_vars['edit']['smpic'];  else: ?>./resource/images/nopic.jpg<?php endif; ?>" onerror="this.src='./resource/images/nopic.jpg'; this.title='图片未找到.'" class="img-responsive img-thumbnail"  width="150" id="imgView_smpic" />
<div id="divNewPreview_smpic"></div>
</div>
<span class="help-block"></span>
</div>
</div>

<?php if ($this->_tpl_vars['setup']['phone']): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端封面图：</label>
<div class="col-sm-9 col-xs-12">
<input name="phonepic" type="file" class="form-control" id="phonepic" size="50" onchange="PreviewImage(this,'imgView_phonepic','divNewPreview_phonepic')"/>
<div class="input-group " style="margin-top:.5em;">
<img src="<?php if ($this->_tpl_vars['edit']['phonepic'] != ''): ?>../upload/system/<?php echo $this->_tpl_vars['edit']['phonepic'];  else: ?>./resource/images/nopic.jpg<?php endif; ?>" onerror="this.src='./resource/images/nopic.jpg'; this.title='图片未找到.'" class="img-responsive img-thumbnail"  width="150" id="imgView_phonepic" />
<div id="divNewPreview_phonepic"></div>
</div>
<span class="help-block"></span>
</div>
</div>
<?php endif; ?>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">说明介绍： <font color="#73C7F4">(<?php echo $this->_tpl_vars['setup']['cn_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea id="cn_bewrite" style="height:150px;" name="cn_bewrite" class="form-control" cols="60"><?php echo $this->_tpl_vars['edit']['cn_bewrite']; ?>
</textarea>
<span class="help-block"></span>
</div>
</div>


<?php if ($this->_tpl_vars['tk'] == 1): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">说明介绍： <font color="#9A6801">(<?php echo $this->_tpl_vars['setup']['tk_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea id="tk_bewrite" style="height:150px;" name="tk_bewrite" class="form-control" cols="60"><?php echo $this->_tpl_vars['edit']['tk_bewrite']; ?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php endif; ?>


<?php if ($this->_tpl_vars['en'] == 1): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">说明介绍： <font color="#006666">(<?php echo $this->_tpl_vars['setup']['en_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea id="en_bewrite" style="height:150px;" name="en_bewrite" class="form-control" cols="60"><?php echo $this->_tpl_vars['edit']['en_bewrite']; ?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php endif; ?>




<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">详细内容： <font color="#73C7F4">(<?php echo $this->_tpl_vars['setup']['cn_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="cn_content" cols="50" rows="4" class="fmInput" id="cn_content"><?php echo $this->_tpl_vars['edit']['cn_content']; ?>
</textarea>
<span class="help-block"></span>
</div>
</div>




<?php if ($this->_tpl_vars['tk'] == 1): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">详细内容： <font color="#9A6801">(<?php echo $this->_tpl_vars['setup']['tk_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="tk_content" cols="50" rows="4" class="fmInput" id="tk_content"><?php echo $this->_tpl_vars['edit']['tk_content']; ?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php endif; ?>

<?php if ($this->_tpl_vars['en'] == 1): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">详细内容： <font color="#006666">(<?php echo $this->_tpl_vars['setup']['en_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="en_content" cols="50" rows="4" class="fmInput" id="en_content"><?php echo $this->_tpl_vars['edit']['en_content']; ?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php endif; ?>



<?php if ($this->_tpl_vars['setup']['phone']): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端内容： <font color="#73C7F4">(<?php echo $this->_tpl_vars['setup']['cn_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="cn_mob_content" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $this->_tpl_vars['edit']['cn_mob_content']; ?>
</textarea>
<span class="help-block">留空即调用具体内容</span>
</div>
</div>
<script language="javascript">
extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="cn_mob_content"]';
</script>


<?php if ($this->_tpl_vars['tk'] == 1): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端内容： <font color="#9A6801">(<?php echo $this->_tpl_vars['setup']['tk_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="tk_mob_content" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $this->_tpl_vars['edit']['tk_mob_content']; ?>
</textarea>
<span class="help-block">留空即调用具体内容</span>
</div>
</div>
<script language="javascript">
extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="tk_mob_content"]';
</script>
<?php endif; ?>


<?php if ($this->_tpl_vars['en'] == 1): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端内容： <font color="#006666">(<?php echo $this->_tpl_vars['setup']['en_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="en_mob_content" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $this->_tpl_vars['edit']['en_mob_content']; ?>
</textarea>
<span class="help-block">留空即调用具体内容</span>
</div>
</div>
<script language="javascript">
extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="en_mob_content"]';
</script>
<?php endif; ?>

<?php endif; ?>


<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">SEO设置： <font color="#73C7F4">(<?php echo $this->_tpl_vars['setup']['cn_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
标题:<input name="cn_seo_title" type="text" class="form-control" id="cn_seo_title" size="50" value="<?php echo $this->_tpl_vars['edit']['cn_seo_title']; ?>
" /><Br />
关键字:<input name="cn_seo_keyword" type="text" class="form-control" id="cn_seo_keyword" size="50" value="<?php echo $this->_tpl_vars['edit']['cn_seo_keyword']; ?>
" /><Br />
描述:<input name="cn_seo_desc" type="text" class="form-control" id="cn_seo_desc" size="50" value="<?php echo $this->_tpl_vars['edit']['cn_seo_desc']; ?>
" />
<span class="help-block"></span>
</div>
</div>



<?php if ($this->_tpl_vars['tk'] == 1): ?>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">SEO设置： <font color="#9A6801">(<?php echo $this->_tpl_vars['setup']['tk_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
标题:<input name="tk_seo_title" type="text" class="form-control" id="tk_seo_title" size="50" value="<?php echo $this->_tpl_vars['edit']['tk_seo_title']; ?>
" /><Br />
关键字:<input name="tk_seo_keyword" type="text" class="form-control" id="tk_seo_keyword" size="50" value="<?php echo $this->_tpl_vars['edit']['tk_seo_keyword']; ?>
" /><Br />
描述:<input name="tk_seo_desc" type="text" class="form-control" id="tk_seo_desc" size="50" value="<?php echo $this->_tpl_vars['edit']['tk_seo_desc']; ?>
" />
<span class="help-block"></span>
</div>
</div>

<?php endif; ?>


<?php if ($this->_tpl_vars['en'] == 1): ?>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">SEO设置： <font color="#006666">(<?php echo $this->_tpl_vars['setup']['en_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
标题:<input name="en_seo_title" type="text" class="form-control" id="en_seo_title" size="50" value="<?php echo $this->_tpl_vars['edit']['en_seo_title']; ?>
" /><Br />
关键字:<input name="en_seo_keyword" type="text" class="form-control" id="en_seo_keyword" size="50" value="<?php echo $this->_tpl_vars['edit']['en_seo_keyword']; ?>
" /><Br />
描述:<input name="en_seo_desc" type="text" class="form-control" id="en_seo_desc" size="50" value="<?php echo $this->_tpl_vars['edit']['en_seo_desc']; ?>
" />
<span class="help-block"></span>
</div>
</div>
<?php endif; ?>



<?php if ($this->_tpl_vars['form_list']): ?>
<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">表单设置 <font color="#73C7F4">(<?php echo $this->_tpl_vars['setup']['cn_lang']; ?>
) </font></label>
<div class="col-sm-3">
<select name="cn_addform" class="form-control" id="cn_addform">
<option value="">请选择</option>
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
<option value="<?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fid']; ?>
" <?php if ($this->_tpl_vars['edit']['cn_addform'] == $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fid']): ?>selected<?php endif; ?>><?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fname']; ?>
</option>
<?php endfor; endif; ?>
</select>
</div>
</div>



<?php if ($this->_tpl_vars['tk'] == 1): ?>
<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">表单设置 <font color="#9A6801">(<?php echo $this->_tpl_vars['setup']['tk_lang']; ?>
) </font></label>
<div class="col-sm-3">
<select name="tk_addform" class="form-control" id="tk_addform">
<option value="">请选择</option>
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
<option value="<?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fid']; ?>
" <?php if ($this->_tpl_vars['edit']['tk_addform'] == $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fid']): ?>selected<?php endif; ?>><?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fname']; ?>
</option>
<?php endfor; endif; ?>
</select>
</div>
</div>
<?php endif; ?>


<?php if ($this->_tpl_vars['en'] == 1): ?>
<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">表单设置 <font color="#006666">(<?php echo $this->_tpl_vars['setup']['en_lang']; ?>
) </font></label>
<div class="col-sm-3">
<select name="en_addform" class="form-control" id="en_addform">
<option value="">请选择</option>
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
<option value="<?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fid']; ?>
" <?php if ($this->_tpl_vars['edit']['en_addform'] == $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fid']): ?>selected<?php endif; ?>><?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fname']; ?>
</option>
<?php endfor; endif; ?>
</select>
</div>
</div>
<?php endif; ?>
<?php endif; ?>





</div></div>
<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input type="reset" class="btn btn-danger" value="重置" /> 
</div>
</form>


<?php endif; ?>
<?php if ($this->_tpl_vars['act'] == 'list'): ?>
<?php if ($this->_tpl_vars['admin'] == 1): ?>
<div class="input-group clearfix form-group">
<a class="btn btn-primary" href="product_dir.php?act=create"><i class="fa fa-plus"></i> 添加顶级栏目</a>
</div>
<?php endif; ?>
<div class="main">
	<div class="category">
<form action="product_dir.php?act=groupconfirm&url=<?php echo $this->_tpl_vars['url']; ?>
" method=post>
		<div class="panel panel-default">
		<div class="panel-body table-responsive">
		<table class="table table-hover">
			<thead>
				<tr>
					<th style="width:8%; text-align:center;">顺序</th>
					<th style="width:35%;">分类名称</th>
					<th style="width:20%; text-align:center;">英文标题</th>
					<th style="width:5%; text-align:center;">显示</th>
					<th style="text-align:center;">类型</th>
					<th style="width:20%; text-align:center">操作</th>
				</tr>
			</thead>
			<tbody>
<?php unset($this->_sections['loop']);
$this->_sections['loop']['name'] = 'loop';
$this->_sections['loop']['loop'] = is_array($_loop=$this->_tpl_vars['product_dir_list']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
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
					<td class="text-center">
					<input type="text" class="form-control" name="displayorder[<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['id']; ?>
]" value="<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['compositor']; ?>
"></td>
					<td class="text-left"><div style="height:30px;line-height:30px"><input name="moderate[]" type="checkbox" id="moderate" value="<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['id']; ?>
"> <?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['cn_title']; ?>
&nbsp;&nbsp;<a href="product_dir.php?act=create&did=<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['id']; ?>
" title="添加子分类"><i class="fa fa-plus"></i> 添加子分类</a></div></td>
					<td class="text-center"><?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['en_title']; ?>
</td>
					<td class="text-center"><?php if ($this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['available'] == 1): ?><img src="skins/default/images/check_inline.gif" width="12" height="14" border="0" /><?php else: ?><img src="skins/default/images/decline_inline.gif" width="12" height="14" /><?php endif; ?></td>
					<td class="text-center"><?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['typename']; ?>
</td>
					<td class="text-right" style="position:relative;">
<?php if ($this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['type'] != 'info'): ?><a href="<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['myurl']; ?>
" title="添加文章">添加文章</a>&nbsp;-&nbsp;<?php endif; ?>
						<a href="product_dir.php?act=edit&id=<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['id']; ?>
" title="编辑">编辑</a>&nbsp;-&nbsp;
						<a href="product_dir.php?act=delconfirm&id=<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['id']; ?>
" onclick="return confirm('确认删除此分类吗？');return false;" title="删除">删除</a>
					</td>
				</tr>


<?php unset($this->_sections['loop2']);
$this->_sections['loop2']['name'] = 'loop2';
$this->_sections['loop2']['loop'] = is_array($_loop=$this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['loop2']['show'] = true;
$this->_sections['loop2']['max'] = $this->_sections['loop2']['loop'];
$this->_sections['loop2']['step'] = 1;
$this->_sections['loop2']['start'] = $this->_sections['loop2']['step'] > 0 ? 0 : $this->_sections['loop2']['loop']-1;
if ($this->_sections['loop2']['show']) {
    $this->_sections['loop2']['total'] = $this->_sections['loop2']['loop'];
    if ($this->_sections['loop2']['total'] == 0)
        $this->_sections['loop2']['show'] = false;
} else
    $this->_sections['loop2']['total'] = 0;
if ($this->_sections['loop2']['show']):

            for ($this->_sections['loop2']['index'] = $this->_sections['loop2']['start'], $this->_sections['loop2']['iteration'] = 1;
                 $this->_sections['loop2']['iteration'] <= $this->_sections['loop2']['total'];
                 $this->_sections['loop2']['index'] += $this->_sections['loop2']['step'], $this->_sections['loop2']['iteration']++):
$this->_sections['loop2']['rownum'] = $this->_sections['loop2']['iteration'];
$this->_sections['loop2']['index_prev'] = $this->_sections['loop2']['index'] - $this->_sections['loop2']['step'];
$this->_sections['loop2']['index_next'] = $this->_sections['loop2']['index'] + $this->_sections['loop2']['step'];
$this->_sections['loop2']['first']      = ($this->_sections['loop2']['iteration'] == 1);
$this->_sections['loop2']['last']       = ($this->_sections['loop2']['iteration'] == $this->_sections['loop2']['total']);
?>
							<tr>
					<td class="text-center">
					<input type="text" class="form-control" name="displayorder[<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['id']; ?>
]" value="<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['compositor']; ?>
"></td>
					<td class="text-left"><div style="padding-left:50px;height:30px;line-height:30px;background:url('./resource/images/bg_repno.gif') no-repeat -245px -545px;"><input name="moderate[]" type="checkbox" id="moderate" value="<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['id']; ?>
"> <?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['cn_title']; ?>
&nbsp;&nbsp;<a href="product_dir.php?act=create&did=<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['id']; ?>
" title="添加子分类"><i class="fa fa-plus"></i> 添加子分类</a></div></td>
					<td class="text-center"><?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['en_title']; ?>
</td>
					<td class="text-center"><?php if ($this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['available'] == 1): ?><img src="skins/default/images/check_inline.gif" width="12" height="14" border="0" /><?php else: ?><img src="skins/default/images/decline_inline.gif" width="12" height="14" /><?php endif; ?></td>
					<td class="text-center"><?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['typename']; ?>
</td>
					<td class="text-right" style="position:relative;">
<?php if ($this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['type'] != 'info'): ?><a href="<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['myurl']; ?>
" title="添加文章">添加文章</a>&nbsp;-&nbsp;<?php endif; ?>
						<a href="product_dir.php?act=edit&id=<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['id']; ?>
" title="编辑">编辑</a>&nbsp;-&nbsp;
						<a href="product_dir.php?act=delconfirm&id=<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['id']; ?>
" onclick="return confirm('确认删除此分类吗？');return false;" title="删除">删除</a>
					</td>
				</tr>
<?php unset($this->_sections['loop3']);
$this->_sections['loop3']['name'] = 'loop3';
$this->_sections['loop3']['loop'] = is_array($_loop=$this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['loop3']['show'] = true;
$this->_sections['loop3']['max'] = $this->_sections['loop3']['loop'];
$this->_sections['loop3']['step'] = 1;
$this->_sections['loop3']['start'] = $this->_sections['loop3']['step'] > 0 ? 0 : $this->_sections['loop3']['loop']-1;
if ($this->_sections['loop3']['show']) {
    $this->_sections['loop3']['total'] = $this->_sections['loop3']['loop'];
    if ($this->_sections['loop3']['total'] == 0)
        $this->_sections['loop3']['show'] = false;
} else
    $this->_sections['loop3']['total'] = 0;
if ($this->_sections['loop3']['show']):

            for ($this->_sections['loop3']['index'] = $this->_sections['loop3']['start'], $this->_sections['loop3']['iteration'] = 1;
                 $this->_sections['loop3']['iteration'] <= $this->_sections['loop3']['total'];
                 $this->_sections['loop3']['index'] += $this->_sections['loop3']['step'], $this->_sections['loop3']['iteration']++):
$this->_sections['loop3']['rownum'] = $this->_sections['loop3']['iteration'];
$this->_sections['loop3']['index_prev'] = $this->_sections['loop3']['index'] - $this->_sections['loop3']['step'];
$this->_sections['loop3']['index_next'] = $this->_sections['loop3']['index'] + $this->_sections['loop3']['step'];
$this->_sections['loop3']['first']      = ($this->_sections['loop3']['iteration'] == 1);
$this->_sections['loop3']['last']       = ($this->_sections['loop3']['iteration'] == $this->_sections['loop3']['total']);
?>
							<tr>
					<td class="text-center">
					<input type="text" class="form-control" name="displayorder[<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['id']; ?>
]" value="<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['compositor']; ?>
"></td>
					<td class="text-left"><div style="padding-left:80px;height:30px;line-height:30px;background:url('./resource/images/bg_repno.gif') no-repeat -225px -545px;"><input name="moderate[]" type="checkbox" id="moderate" value="<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['id']; ?>
"> <?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['cn_title']; ?>
&nbsp;&nbsp;<a href="product_dir.php?act=create&did=<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['id']; ?>
" title="添加子分类"><i class="fa fa-plus"></i> 添加子分类</a></div></td>
					<td class="text-center"><?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['en_title']; ?>
</td>
					<td class="text-center"><?php if ($this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['available'] == 1): ?><img src="skins/default/images/check_inline.gif" width="12" height="14" border="0" /><?php else: ?><img src="skins/default/images/decline_inline.gif" width="12" height="14" /><?php endif; ?></td>
					<td class="text-center"><?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['typename']; ?>
</td>
					<td class="text-right" style="position:relative;">
<?php if ($this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['type'] != 'info'): ?><a href="<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['myurl']; ?>
" title="添加文章">添加文章</a>&nbsp;-&nbsp;<?php endif; ?>
						<a href="product_dir.php?act=edit&id=<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['id']; ?>
" title="编辑">编辑</a>&nbsp;-&nbsp;
						<a href="product_dir.php?act=delconfirm&id=<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['id']; ?>
" onclick="return confirm('确认删除此分类吗？');return false;" title="删除">删除</a>
					</td>
				</tr>


<?php unset($this->_sections['loop4']);
$this->_sections['loop4']['name'] = 'loop4';
$this->_sections['loop4']['loop'] = is_array($_loop=$this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['dlist']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['loop4']['show'] = true;
$this->_sections['loop4']['max'] = $this->_sections['loop4']['loop'];
$this->_sections['loop4']['step'] = 1;
$this->_sections['loop4']['start'] = $this->_sections['loop4']['step'] > 0 ? 0 : $this->_sections['loop4']['loop']-1;
if ($this->_sections['loop4']['show']) {
    $this->_sections['loop4']['total'] = $this->_sections['loop4']['loop'];
    if ($this->_sections['loop4']['total'] == 0)
        $this->_sections['loop4']['show'] = false;
} else
    $this->_sections['loop4']['total'] = 0;
if ($this->_sections['loop4']['show']):

            for ($this->_sections['loop4']['index'] = $this->_sections['loop4']['start'], $this->_sections['loop4']['iteration'] = 1;
                 $this->_sections['loop4']['iteration'] <= $this->_sections['loop4']['total'];
                 $this->_sections['loop4']['index'] += $this->_sections['loop4']['step'], $this->_sections['loop4']['iteration']++):
$this->_sections['loop4']['rownum'] = $this->_sections['loop4']['iteration'];
$this->_sections['loop4']['index_prev'] = $this->_sections['loop4']['index'] - $this->_sections['loop4']['step'];
$this->_sections['loop4']['index_next'] = $this->_sections['loop4']['index'] + $this->_sections['loop4']['step'];
$this->_sections['loop4']['first']      = ($this->_sections['loop4']['iteration'] == 1);
$this->_sections['loop4']['last']       = ($this->_sections['loop4']['iteration'] == $this->_sections['loop4']['total']);
?>
<tr>
					<td class="text-center">
					<input type="text" class="form-control" name="displayorder[<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['dlist'][$this->_sections['loop4']['index']]['id']; ?>
]" value="<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['dlist'][$this->_sections['loop4']['index']]['compositor']; ?>
"></td>
					<td class="text-left"><div style="padding-left:100px;height:30px;line-height:30px;background:url('./resource/images/bg_repno.gif') no-repeat -205px -545px;"><input name="moderate[]" type="checkbox" id="moderate" value="<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['dlist'][$this->_sections['loop4']['index']]['id']; ?>
"> <?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['dlist'][$this->_sections['loop4']['index']]['cn_title']; ?>
</div></td>
					<td class="text-center"><?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['dlist'][$this->_sections['loop4']['index']]['en_title']; ?>
</td>
					<td class="text-center"><?php if ($this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['dlist'][$this->_sections['loop4']['index']]['available'] == 1): ?><img src="skins/default/images/check_inline.gif" width="12" height="14" border="0" /><?php else: ?><img src="skins/default/images/decline_inline.gif" width="12" height="14" /><?php endif; ?></td>
					<td class="text-center"><?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['dlist'][$this->_sections['loop4']['index']]['typename']; ?>
</td>
					<td class="text-right" style="position:relative;">
<?php if ($this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['dlist'][$this->_sections['loop4']['index']]['type'] != 'info'): ?><a href="<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['dlist'][$this->_sections['loop4']['index']]['myurl']; ?>
" title="添加文章">添加文章</a>&nbsp;-&nbsp;<?php endif; ?>
						<a href="product_dir.php?act=edit&id=<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['dlist'][$this->_sections['loop4']['index']]['id']; ?>
" title="编辑">编辑</a>&nbsp;-&nbsp;
						<a href="product_dir.php?act=delconfirm&id=<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['dlist'][$this->_sections['loop4']['index']]['id']; ?>
" onclick="return confirm('确认删除此分类吗？');return false;" title="删除">删除</a>
					</td>
</tr>
<?php endfor; endif; ?>
				
				

				
				
				
				
<?php endfor; endif; ?>
<?php endfor; endif; ?>
<?php endfor; endif; ?>
</tbody>
</table>
</div>
</div>



					  
<input name="button" type="button" class="btn btn-primary col-lg-1" value="全选"  onclick='CheckAll(this.form,4)'>
<input type="submit" class="btn btn-danger" value="提交" /> 
<input type="radio" name="operation" value="available"/><font color="#0066ff"> 显示</font>
<input name="operation" type="radio" value="del"  /><font color="#FF5B5B"> 删除</font>
<input name="operation" type="radio" value="compositor" checked="checked"   /><font color="#CCCC66"> 排序</font>
</form>
</div></div>
<?php endif; ?>

<?php if ($this->_tpl_vars['act'] == 'edit'): ?>



<form id="defaultForm" name="edit" enctype="multipart/form-data" method="post" action="product_dir.php?act=editsave&url=<?php echo $this->_tpl_vars['url']; ?>
" onSubmit="return echeck()">
<input name="id" type="hidden" id="id" value="<?php echo $this->_tpl_vars['id']; ?>
" />
<div class="panel panel-default">
<div class="panel-heading">编辑信息目录</div>
<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">上级目录</label>
<div class="col-sm-9 col-xs-12">
<select name="did"  class="form-control" id="did">
<option value="0" <?php if ($this->_tpl_vars['edit']['did'] == 0): ?>selected<?php endif; ?>>根目录</option>                  
<?php unset($this->_sections['loop']);
$this->_sections['loop']['name'] = 'loop';
$this->_sections['loop']['loop'] = is_array($_loop=$this->_tpl_vars['product_dir_list']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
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
<option value="<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['id']; ?>
" <?php if ($this->_tpl_vars['edit']['did'] == $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['id']): ?>selected<?php endif; ?>>--<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['cn_title']; ?>
</option>
<?php unset($this->_sections['loop2']);
$this->_sections['loop2']['name'] = 'loop2';
$this->_sections['loop2']['loop'] = is_array($_loop=$this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['loop2']['show'] = true;
$this->_sections['loop2']['max'] = $this->_sections['loop2']['loop'];
$this->_sections['loop2']['step'] = 1;
$this->_sections['loop2']['start'] = $this->_sections['loop2']['step'] > 0 ? 0 : $this->_sections['loop2']['loop']-1;
if ($this->_sections['loop2']['show']) {
    $this->_sections['loop2']['total'] = $this->_sections['loop2']['loop'];
    if ($this->_sections['loop2']['total'] == 0)
        $this->_sections['loop2']['show'] = false;
} else
    $this->_sections['loop2']['total'] = 0;
if ($this->_sections['loop2']['show']):

            for ($this->_sections['loop2']['index'] = $this->_sections['loop2']['start'], $this->_sections['loop2']['iteration'] = 1;
                 $this->_sections['loop2']['iteration'] <= $this->_sections['loop2']['total'];
                 $this->_sections['loop2']['index'] += $this->_sections['loop2']['step'], $this->_sections['loop2']['iteration']++):
$this->_sections['loop2']['rownum'] = $this->_sections['loop2']['iteration'];
$this->_sections['loop2']['index_prev'] = $this->_sections['loop2']['index'] - $this->_sections['loop2']['step'];
$this->_sections['loop2']['index_next'] = $this->_sections['loop2']['index'] + $this->_sections['loop2']['step'];
$this->_sections['loop2']['first']      = ($this->_sections['loop2']['iteration'] == 1);
$this->_sections['loop2']['last']       = ($this->_sections['loop2']['iteration'] == $this->_sections['loop2']['total']);
?>
<option value="<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['id']; ?>
" <?php if ($this->_tpl_vars['edit']['did'] == $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['id']): ?>selected<?php endif; ?>>------<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['cn_title']; ?>
</option>
<?php unset($this->_sections['loop3']);
$this->_sections['loop3']['name'] = 'loop3';
$this->_sections['loop3']['loop'] = is_array($_loop=$this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['loop3']['show'] = true;
$this->_sections['loop3']['max'] = $this->_sections['loop3']['loop'];
$this->_sections['loop3']['step'] = 1;
$this->_sections['loop3']['start'] = $this->_sections['loop3']['step'] > 0 ? 0 : $this->_sections['loop3']['loop']-1;
if ($this->_sections['loop3']['show']) {
    $this->_sections['loop3']['total'] = $this->_sections['loop3']['loop'];
    if ($this->_sections['loop3']['total'] == 0)
        $this->_sections['loop3']['show'] = false;
} else
    $this->_sections['loop3']['total'] = 0;
if ($this->_sections['loop3']['show']):

            for ($this->_sections['loop3']['index'] = $this->_sections['loop3']['start'], $this->_sections['loop3']['iteration'] = 1;
                 $this->_sections['loop3']['iteration'] <= $this->_sections['loop3']['total'];
                 $this->_sections['loop3']['index'] += $this->_sections['loop3']['step'], $this->_sections['loop3']['iteration']++):
$this->_sections['loop3']['rownum'] = $this->_sections['loop3']['iteration'];
$this->_sections['loop3']['index_prev'] = $this->_sections['loop3']['index'] - $this->_sections['loop3']['step'];
$this->_sections['loop3']['index_next'] = $this->_sections['loop3']['index'] + $this->_sections['loop3']['step'];
$this->_sections['loop3']['first']      = ($this->_sections['loop3']['iteration'] == 1);
$this->_sections['loop3']['last']       = ($this->_sections['loop3']['iteration'] == $this->_sections['loop3']['total']);
?>
<option value="<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['id']; ?>
" <?php if ($this->_tpl_vars['edit']['did'] == $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['id']): ?>selected<?php endif; ?>>---------<?php echo $this->_tpl_vars['product_dir_list'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['dlist'][$this->_sections['loop3']['index']]['cn_title']; ?>
</option>
<?php endfor; endif; ?>
<?php endfor; endif; ?>
<?php endfor; endif; ?>
</select>
<span class="help-block"></span>
</div>
</div>

<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">选择模型</label>
<div class="col-sm-3">
<select name="type" class="form-control" id="type" onchange="hidesome()">
<option value="info" <?php if ($this->_tpl_vars['edit']['type'] == 'info'): ?>selected<?php endif; ?>>单页</option>
<option value="news" <?php if ($this->_tpl_vars['edit']['type'] == 'news'): ?>selected<?php endif; ?>>新闻</option>
<option value="pic" <?php if ($this->_tpl_vars['edit']['type'] == 'pic'): ?>selected<?php endif; ?>>图片</option>
<option value="down" <?php if ($this->_tpl_vars['edit']['type'] == 'down'): ?>selected="selected"<?php endif; ?>>下载</option>
</select>
</div>
<?php if ($this->_tpl_vars['edit']['did'] == 0): ?>
<label class="col-xs-12 col-sm-3 col-md-2 control-label">导航二级</label>
<div class="col-sm-3">
<select name="showsub" class="form-control" id="showsub">
<option value="0" <?php if ($this->_tpl_vars['edit']['showsub'] == '0'): ?>selected="selected"<?php endif; ?>>否</option>
<option value="1" <?php if ($this->_tpl_vars['edit']['showsub'] == '1'): ?>selected="selected"<?php endif; ?>>是</option>
</select>
</div>
<?php endif; ?>
</div>



<div class="form-group clearfix  <?php if (! $this->_tpl_vars['admin']): ?>hide<?php endif; ?>" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">开启图片集：</label>

<div class="col-sm-3">
<select name="ispics" class="form-control" id="ispics">
<option value="0" <?php if ($this->_tpl_vars['edit']['ispics'] == '0'): ?>selected="selected"<?php endif; ?>>否</option>
<option value="1" <?php if ($this->_tpl_vars['edit']['ispics'] == '1'): ?>selected="selected"<?php endif; ?>>是</option>
</select>

<span class="help-block"></span>
</div>
</div>



</span>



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



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#006666">(<?php echo $this->_tpl_vars['setup']['en_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="en_title" type="text" class="form-control" id="en_title" value="<?php echo $this->_tpl_vars['edit']['en_title']; ?>
"  />
<span class="help-block"></span>
</div>
</div>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">路由设置：</label>
<div class="col-sm-9 col-xs-12">
<input name="route" type="text" class="form-control" id="route"  value="<?php echo $this->_tpl_vars['edit']['route']; ?>
"  />
<span class="help-block">留空则自动生成</span>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">跳转链接：</label>
<div class="col-sm-9 col-xs-12">
<input name="url" type="text" class="form-control" id="url"  value="<?php echo $this->_tpl_vars['edit']['url']; ?>
"  />
<span class="help-block">不需跳转请留空</span>
</div>
</div>




<span id="mod_extend">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">封面页：</label>
<div class="col-sm-9 col-xs-12">
<div class="input-group">
<input name="extend" type="text" class="form-control" id="extend"  value="<?php echo $this->_tpl_vars['edit']['extend']; ?>
" />
<?php if ($this->_tpl_vars['admin']): ?><span class="input-group-addon curpoint"  onclick="show($('#extend'),'extend')" >模型库</span><?php endif; ?>
</div>
<input type="checkbox" name="extend_sub" value="1"> 继承到同类型子类
<div class="input-group load_ajax" style="margin-top:.5em;"></div>
</div>



<span class="help-block"></span>
</div>
</span>

<span id="mod_pagepage">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">内容页：</label>
<div class="col-sm-9 col-xs-12">
<div class="input-group">
<input name="pagepage" type="text" class="form-control" id="pagepage"  value="<?php echo $this->_tpl_vars['edit']['pagepage']; ?>
" />
<?php if ($this->_tpl_vars['admin']): ?><span class="input-group-addon curpoint" onclick="show($('#pagepage'),'pagepage','page')"  >模型库</span><?php endif; ?>
</div>
<input type="checkbox" name="pagepage_sub" value="1"> 继承到同类型子类
<div class="input-group load_ajax" style="margin-top:.5em;"></div>
<span class="help-block"></span>
</div>
</div>
</span>



<span id="mod_pagesize">
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">列表分页：</label>
<div class="col-sm-2">
<div class="input-group">
<input name="pagesize" type="text" class="form-control" id="pagesize"  value="<?php echo $this->_tpl_vars['edit']['pagesize']; ?>
"   /><span class="input-group-addon">/页</span>
</div>
<input type="checkbox" name="pagesize_sub"> 继承到所有子类
<span class="help-block"></span>
</div>
</div>
</span>

<span id="mod_addonselect">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">左侧挂接</label>
<div class="col-sm-9 col-xs-12">
<select name="addons" class="form-control" onchange="inputchang();">	
<option  value="0" >请选择</option>                  
<?php unset($this->_sections['loop']);
$this->_sections['loop']['name'] = 'loop';
$this->_sections['loop']['loop'] = is_array($_loop=$this->_tpl_vars['product_dir_top']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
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
<option value="<?php echo $this->_tpl_vars['product_dir_top'][$this->_sections['loop']['index']]['id']; ?>
" <?php if ($this->_tpl_vars['product_dir_top'][$this->_sections['loop']['index']]['id'] == $this->_tpl_vars['edit']['addons']): ?>selected="selected"<?php endif; ?>>--<?php echo $this->_tpl_vars['product_dir_top'][$this->_sections['loop']['index']]['cn_title']; ?>
</option>
<?php endfor; endif; ?>
</select>
<span class="help-block"></span>
</div>
</div>
</span>



<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">排序：</label>
<div class="col-sm-3">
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
<label class="col-xs-12 col-sm-3 col-md-2 control-label">目录图片：</label>
<div class="col-sm-9 col-xs-12">
<input name="pic" type="file" class="form-control" id="pic" size="50" onchange="PreviewImage(this,'imgView','divNewPreview')"/>
<div class="input-group " style="margin-top:.5em;">
<img src="<?php if ($this->_tpl_vars['edit']['pic'] != ''): ?>../upload/system/<?php echo $this->_tpl_vars['edit']['pic'];  else: ?>./resource/images/nopic.jpg<?php endif; ?>" onerror="this.src='./resource/images/nopic.jpg'; this.title='图片未找到.'" class="img-responsive img-thumbnail"  width="150" id="imgView" />
<div id="divNewPreview"></div>
</div>
<span class="help-block"></span>
</div>
</div>




<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">小图片：</label>
<div class="col-sm-9 col-xs-12">
<input name="smpic" type="file" class="form-control" id="smpic" size="50" onchange="PreviewImage(this,'imgView_smpic','divNewPreview_smpic')"/>
<div class="input-group " style="margin-top:.5em;">
<img src="<?php if ($this->_tpl_vars['edit']['smpic'] != ''): ?>../upload/system/<?php echo $this->_tpl_vars['edit']['smpic'];  else: ?>./resource/images/nopic.jpg<?php endif; ?>" onerror="this.src='./resource/images/nopic.jpg'; this.title='图片未找到.'" class="img-responsive img-thumbnail"  width="150" id="imgView_smpic" />
<div id="divNewPreview_smpic"></div>
</div>
<span class="help-block"></span>
</div>
</div>

<?php if ($this->_tpl_vars['setup']['phone']): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端封面图：</label>
<div class="col-sm-9 col-xs-12">
<input name="phonepic" type="file" class="form-control" id="phonepic" size="50" onchange="PreviewImage(this,'imgView_phonepic','divNewPreview_phonepic')"/>
<div class="input-group " style="margin-top:.5em;">
<img src="<?php if ($this->_tpl_vars['edit']['phonepic'] != ''): ?>../upload/system/<?php echo $this->_tpl_vars['edit']['phonepic'];  else: ?>./resource/images/nopic.jpg<?php endif; ?>" onerror="this.src='./resource/images/nopic.jpg'; this.title='图片未找到.'" class="img-responsive img-thumbnail"  width="150" id="imgView_phonepic" />
<div id="divNewPreview_phonepic"></div>
</div>
<span class="help-block"></span>
</div>
</div>
<?php endif; ?>





<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">说明介绍： <font color="#73C7F4">(<?php echo $this->_tpl_vars['setup']['cn_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea id="cn_bewrite" style="height:150px;" name="cn_bewrite" class="form-control" cols="60"><?php echo $this->_tpl_vars['edit']['cn_bewrite']; ?>
</textarea>
<span class="help-block"></span>
</div>
</div>


<?php if ($this->_tpl_vars['tk'] == 1): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">说明介绍： <font color="#9A6801">(<?php echo $this->_tpl_vars['setup']['tk_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea id="tk_bewrite" style="height:150px;" name="tk_bewrite" class="form-control" cols="60"><?php echo $this->_tpl_vars['edit']['tk_bewrite']; ?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php endif; ?>


<?php if ($this->_tpl_vars['en'] == 1): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">说明介绍： <font color="#006666">(<?php echo $this->_tpl_vars['setup']['en_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea id="en_bewrite" style="height:150px;" name="en_bewrite" class="form-control" cols="60"><?php echo $this->_tpl_vars['edit']['en_bewrite']; ?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php endif; ?>




<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">详细内容： <font color="#73C7F4">(<?php echo $this->_tpl_vars['setup']['cn_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="cn_content" cols="50" rows="4" class="fmInput" id="cn_content"><?php echo $this->_tpl_vars['edit']['cn_content']; ?>
</textarea>
<span class="help-block"></span>
</div>
</div>




<?php if ($this->_tpl_vars['tk'] == 1): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">详细内容： <font color="#9A6801">(<?php echo $this->_tpl_vars['setup']['tk_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="tk_content" cols="50" rows="4" class="fmInput" id="tk_content"><?php echo $this->_tpl_vars['edit']['tk_content']; ?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php endif; ?>

<?php if ($this->_tpl_vars['en'] == 1): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">详细内容： <font color="#006666">(<?php echo $this->_tpl_vars['setup']['en_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="en_content" cols="50" rows="4" class="fmInput" id="en_content"><?php echo $this->_tpl_vars['edit']['en_content']; ?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php endif; ?>


<?php if ($this->_tpl_vars['setup']['phone']): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端内容： <font color="#73C7F4">(<?php echo $this->_tpl_vars['setup']['cn_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="cn_mob_content" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $this->_tpl_vars['edit']['cn_mob_content']; ?>
</textarea>
<span class="help-block">留空即调用具体内容</span>
</div>
</div>
<script language="javascript">
extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="cn_mob_content"]';
</script>


<?php if ($this->_tpl_vars['tk'] == 1): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端内容： <font color="#9A6801">(<?php echo $this->_tpl_vars['setup']['tk_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="tk_mob_content" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $this->_tpl_vars['edit']['tk_mob_content']; ?>
</textarea>
<span class="help-block">留空即调用具体内容</span>
</div>
</div>
<script language="javascript">
extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="tk_mob_content"]';
</script>
<?php endif; ?>


<?php if ($this->_tpl_vars['en'] == 1): ?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端内容： <font color="#006666">(<?php echo $this->_tpl_vars['setup']['en_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="en_mob_content" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $this->_tpl_vars['edit']['en_mob_content']; ?>
</textarea>
<span class="help-block">留空即调用具体内容</span>
</div>
</div>
<script language="javascript">
extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="en_mob_content"]';
</script>
<?php endif; ?>
<?php endif; ?>



<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">SEO设置： <font color="#73C7F4">(<?php echo $this->_tpl_vars['setup']['cn_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
标题:<input name="cn_seo_title" type="text" class="form-control" id="cn_seo_title" size="50" value="<?php echo $this->_tpl_vars['edit']['cn_seo_title']; ?>
" /><Br />
关键字:<input name="cn_seo_keyword" type="text" class="form-control" id="cn_seo_keyword" size="50" value="<?php echo $this->_tpl_vars['edit']['cn_seo_keyword']; ?>
" /><Br />
描述:<input name="cn_seo_desc" type="text" class="form-control" id="cn_seo_desc" size="50" value="<?php echo $this->_tpl_vars['edit']['cn_seo_desc']; ?>
" />
<span class="help-block"></span>
</div>
</div>



<?php if ($this->_tpl_vars['tk'] == 1): ?>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">SEO设置： <font color="#9A6801">(<?php echo $this->_tpl_vars['setup']['tk_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
标题:<input name="tk_seo_title" type="text" class="form-control" id="tk_seo_title" size="50" value="<?php echo $this->_tpl_vars['edit']['tk_seo_title']; ?>
" /><Br />
关键字:<input name="tk_seo_keyword" type="text" class="form-control" id="tk_seo_keyword" size="50" value="<?php echo $this->_tpl_vars['edit']['tk_seo_keyword']; ?>
" /><Br />
描述:<input name="tk_seo_desc" type="text" class="form-control" id="tk_seo_desc" size="50" value="<?php echo $this->_tpl_vars['edit']['tk_seo_desc']; ?>
" />
<span class="help-block"></span>
</div>
</div>

<?php endif; ?>


<?php if ($this->_tpl_vars['en'] == 1): ?>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">SEO设置： <font color="#006666">(<?php echo $this->_tpl_vars['setup']['en_lang']; ?>
) </font></label>
<div class="col-sm-9 col-xs-12">
标题:<input name="en_seo_title" type="text" class="form-control" id="en_seo_title" size="50" value="<?php echo $this->_tpl_vars['edit']['en_seo_title']; ?>
" /><Br />
关键字:<input name="en_seo_keyword" type="text" class="form-control" id="en_seo_keyword" size="50" value="<?php echo $this->_tpl_vars['edit']['en_seo_keyword']; ?>
" /><Br />
描述:<input name="en_seo_desc" type="text" class="form-control" id="en_seo_desc" size="50" value="<?php echo $this->_tpl_vars['edit']['en_seo_desc']; ?>
" />
<span class="help-block"></span>
</div>
</div>
<?php endif; ?>


<?php if ($this->_tpl_vars['form_list']): ?>
<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">表单设置 <font color="#73C7F4">(<?php echo $this->_tpl_vars['setup']['cn_lang']; ?>
) </font></label>
<div class="col-sm-3">
<select name="cn_addform" class="form-control" id="cn_addform">
<option value="">请选择</option>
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
<option value="<?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fid']; ?>
" <?php if ($this->_tpl_vars['edit']['cn_addform'] == $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fid']): ?>selected<?php endif; ?>><?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fname']; ?>
</option>
<?php endfor; endif; ?>
</select>
</div>
</div>



<?php if ($this->_tpl_vars['tk'] == 1): ?>
<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">表单设置 <font color="#9A6801">(<?php echo $this->_tpl_vars['setup']['tk_lang']; ?>
) </font></label>
<div class="col-sm-3">
<select name="tk_addform" class="form-control" id="tk_addform">
<option value="">请选择</option>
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
<option value="<?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fid']; ?>
" <?php if ($this->_tpl_vars['edit']['tk_addform'] == $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fid']): ?>selected<?php endif; ?>><?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fname']; ?>
</option>
<?php endfor; endif; ?>
</select>
</div>
</div>
<?php endif; ?>


<?php if ($this->_tpl_vars['en'] == 1): ?>
<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">表单设置 <font color="#006666">(<?php echo $this->_tpl_vars['setup']['en_lang']; ?>
) </font></label>
<div class="col-sm-3">
<select name="en_addform" class="form-control" id="en_addform">
<option value="">请选择</option>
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
<option value="<?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fid']; ?>
" <?php if ($this->_tpl_vars['edit']['en_addform'] == $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fid']): ?>selected<?php endif; ?>><?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fname']; ?>
</option>
<?php endfor; endif; ?>
</select>
</div>
</div>
<?php endif; ?>
<?php endif; ?>





</div></div>
<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input type="reset" class="btn btn-danger" value="重置" /> 
</div>
</form>

<?php endif; ?>
<?php if ($this->_tpl_vars['act'] == 'view'): ?>
<?php endif; ?>

</div>

<script language="javascript">
function hidesome(){
$('.load_ajax').html('');
typeid=$("#type").val();
if(typeid=='info'){
$("#mod_pagesize,#mod_pagepage").hide();
}else{
$("#mod_pagesize,#mod_pagepage").show();
}
}
hidesome();
</script>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "skins/default/bottom.html", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
</BODY></HTML>