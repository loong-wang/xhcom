<?php /* Smarty version 2.6.16, created on 2017-06-17 16:15:39
         compiled from skins/default/main_right_main.html */ ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML><HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "skins/default/script.html", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
</HEAD>

<BODY>

<div class="col-xs-12 col-lg-10">
<div class="panel panel-info">
		<div class="panel-heading">欢迎使用巨腾信息网站管理系统</div>
		<div class="panel-body table-responsive">
		<table class="table table-hover">
			<tr>
				<th style="width:250px;">程序版本</th>
				<td>巨腾 JTWEB 4.0 网站专业定制版</td>
			</tr>
			<tr>
				<th>产品系列</th>
				<td>						您的产品是商业版, 没有官方授权, 不能用于其它用途
									</td>
			</tr>
			<tr>
				<th>联系电话</th>
				<td>020- 82568945 82568946</td>
			</tr>
			<tr>
				<th>公司网站</th>
				<td><a href="http://www.020jt.com" target="_blank"><font color="#CCCCCC">http://www.020jt.com</font></a></td>
			</tr>
			<tr>
				<th>公司地址</th>
				<td>广州市天河区东圃黄村大道2号润农商务中心2栋2210房</td>
			</tr>
		</table>
</div>
</div>

<div class="panel panel-info">
<div class="panel-heading">服务器参数</div>
<div class="panel-body table-responsive">
<table width="100%" cellpadding="3" cellspacing="0" class="table table-hover">
  <tr>
    <td>服务器域名/IP地址</td>
    <td colspan="3">
<?php echo @get_current_user(); ?> - <?php echo $_SERVER['SERVER_NAME']; ?>(<?php if('/'==DIRECTORY_SEPARATOR){echo $_SERVER['SERVER_ADDR'];}else{echo @gethostbyname($_SERVER['SERVER_NAME']);}  ?>)&nbsp;&nbsp;你的IP地址是：<?php echo @$_SERVER['REMOTE_ADDR']; ?></td>
  </tr>
  <tr>
    <td>服务器标识</td>
    <td colspan="3"><?php if($sysInfo['win_n'] != ''){echo $sysInfo['win_n'];}else{echo @php_uname();}; ?></td>
  </tr>
  <tr>
    <td width="13%">服务器操作系统</td>
    <td width="37%"><?php $os = explode(" ", php_uname()); echo $os[0]; ?> &nbsp;内核版本：<?php if('/'==DIRECTORY_SEPARATOR){echo $os[2];}else{echo $os[1];}  ?></td>
    <td width="13%">服务器解译引擎</td>
    <td width="37%"><?php echo $_SERVER['SERVER_SOFTWARE']; ?></td>
  </tr>
  <tr>
    <td>服务器语言</td>
    <td><?php echo getenv("HTTP_ACCEPT_LANGUAGE"); ?></td>
    <td>绝对路径</td>
    <td><?php echo $_SERVER['DOCUMENT_ROOT']?str_replace('\\','/',$_SERVER['DOCUMENT_ROOT']):str_replace('\\','/',dirname(__FILE__)); ?></td>
  </tr>
  <tr>
    <td>服务器端口</td>
    <td><?php echo $_SERVER['SERVER_PORT']; ?></td>
    <td>系统平均负载</td>
    <td><em><span id="loadAvg"><?php echo $load; ?></span></em></td>
  </tr>
</table>
</div>
</div>
</div>
</BODY></HTML>