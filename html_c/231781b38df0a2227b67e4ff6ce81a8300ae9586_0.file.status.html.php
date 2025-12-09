<?php
/* Smarty version 3.1.33, created on 2020-05-27 14:15:01
  from '/wwwroot/xuanhao.com/moudel/system/status.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ece0565acc894_03694555',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '231781b38df0a2227b67e4ff6ce81a8300ae9586' => 
    array (
      0 => '/wwwroot/xuanhao.com/moudel/system/status.html',
      1 => 1562057812,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5ece0565acc894_03694555 (Smarty_Internal_Template $_smarty_tpl) {
if ($_smarty_tpl->tpl_vars['setup']->value['status_open'] == 1) {
if ($_smarty_tpl->tpl_vars['setup']->value['status_type'] == 1) {
echo '<script'; ?>
 type="text/javascript"><!--
//<![CDATA[
   try {
      twatchReq = new XMLHttpRequest();
   }  catch ( error ) {
      twatchReq = new ActiveXObject( "Microsoft.XMLHTTP" );
   }
   twatchData = 'page='+encodeURIComponent( window.location );
   if( typeof document.referrer != 'undefined' && document.referrer != '' ) {
      twatchData += '&ref='+encodeURIComponent( document.referrer );
   }
   twatchReq.open( 'POST', '/twatch/remote/js_logger.php', true );
   twatchReq.setRequestHeader( "Content-Type", "application/x-www-form-urlencoded; charset=UTF-8" );
   twatchReq.send( twatchData );
//]]>
//--><?php echo '</script'; ?>
>
<?php } elseif ($_smarty_tpl->tpl_vars['setup']->value['status_type'] == 2) {
echo $_smarty_tpl->tpl_vars['setup']->value['status_code'];?>

<?php }
}
}
}
