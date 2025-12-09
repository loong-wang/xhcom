<?php /* Smarty version 2.6.16, created on 2017-06-17 16:15:39
         compiled from skins/default/main_menu.html */ ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2900.2876" name=GENERATOR>
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
<script language="javascript">diret=true;</script>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "skins/default/script.html", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
</HEAD>
<BODY>



<div class="container-fluid">
				<div class="row">
<div class="col-xs-12 col-sm-3 col-lg-2 big-menu">
<?php unset($this->_sections['loop']);
$this->_sections['loop']['name'] = 'loop';
$this->_sections['loop']['loop'] = is_array($_loop=$this->_tpl_vars['article_dir']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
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
<div class="panel panel-default">


						<div class="panel-heading">
							<h4 class="panel-title"><?php echo $this->_tpl_vars['article_dir'][$this->_sections['loop']['index']]['cn_title']; ?>
管理</h4>
<?php if ($this->_tpl_vars['article_dir'][$this->_sections['loop']['index']]['dlist']): ?>
<a class="panel-collapse collapsed" data-toggle="collapse" href="#frame-<?php echo $this->_sections['loop']['index']; ?>
"><i class="fa fa-chevron-circle-down" style="margin-top:10px;"></i></a>
<?php else: ?>
<a class="panel-collapse collapsed single" target="right_main" href="<?php echo $this->_tpl_vars['article_dir'][$this->_sections['loop']['index']]['myurl']; ?>
"><i class="fa fa-chevron-circle-down" style="margin-top:10px;"></i></a>
<?php endif; ?>

</div>
<ul class="list-group collapse in" id="frame-<?php echo $this->_sections['loop']['index']; ?>
">
<?php unset($this->_sections['loop2']);
$this->_sections['loop2']['name'] = 'loop2';
$this->_sections['loop2']['loop'] = is_array($_loop=$this->_tpl_vars['article_dir'][$this->_sections['loop']['index']]['dlist']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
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
<li onClick="window.top.right.right_main.location.href  = '<?php echo $this->_tpl_vars['article_dir'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['myurl']; ?>
';" style="cursor:pointer; overflow:hidden;"  class="list-group-item" kw="<?php echo $this->_tpl_vars['article_dir'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['cn_title']; ?>
管理">
<a class="pull-right" href="<?php echo $this->_tpl_vars['article_dir'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['myurl']; ?>
" target="right_main"><i class="fa fa-plus"></i></a><?php echo $this->_tpl_vars['article_dir'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['cn_title']; ?>
管理</li>
<?php endfor; endif; ?>
</ul>
</div>
<?php endfor; endif; ?>

</div></div></div>

<script language="javascript">
$(".list-group-item").click(function(){
$(".list-group-item").each(function(){
$(this).removeClass("active");
});
$(this).addClass("active");
});

$(".single").click(function(){
$(".list-group-item").each(function(){
$(this).removeClass("active");
});
});

</script>

<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "skins/default/bottom.html", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
								
								
			
								


</BODY>
</HTML>